<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use App\Models\AssessmentRegistration;
use App\Models\QuestionOption;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class AssessmentController extends Controller
{
    public function index(Request $request)
    {
        $registrations = AssessmentRegistration::query()
            ->with(['instrument', 'counselor'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('user.assessments.index', compact('registrations'));
    }

    public function show(AssessmentRegistration $registration)
    {
        $this->ensureOwner($registration);

        $registration->load(['instrument', 'answers.question', 'answers.option']);

        if ($registration->status !== 'completed') {
            return redirect()->route('user.assessments.start', $registration->id);
        }

        return view('user.assessments.show', compact('registration'));
    }

    public function start(AssessmentRegistration $registration)
    {
        $this->ensureOwner($registration);

        if ($registration->status === 'pending') {
            $registration->update(['status' => 'in_progress']);
        }

        $total = $registration->instrument->questions()->count();
        if ($total === 0) {
            return redirect()->route('user.assessments.index')->with('error', 'Instrumen belum memiliki soal');
        }

        $answered = $registration->answers()->pluck('question_id')->all();
        $orderedIds = $registration->instrument->questions()
            ->orderBy('instrument_questions.question_order')
            ->pluck('questions.id')
            ->all();

        $nextStep = 1;
        foreach ($orderedIds as $idx => $qid) {
            if (! in_array($qid, $answered, true)) {
                $nextStep = $idx + 1;
                break;
            }
        }

        return redirect()->route('user.assessments.step', ['registration' => $registration->id, 'step' => $nextStep]);
    }

    public function step(AssessmentRegistration $registration, int $step)
    {
        $this->ensureOwner($registration);

        if (! in_array($registration->status, ['in_progress', 'pending'], true)) {
            return redirect()->route('user.assessments.show', $registration->id);
        }

        $total = $registration->instrument->questions()->count();
        $step = max(1, min($step, max(1, $total)));

        $question = $registration->instrument->questions()
            ->with(['choices' => function ($q) {
                $q->where('is_active', true)->orderBy('option_order');
            }])
            ->orderBy('instrument_questions.question_order')
            ->skip($step - 1)
            ->take(1)
            ->firstOrFail();

        $answer = $registration->answers()->where('question_id', $question->id)->first();

        return view('user.assessments.step', [
            'registration' => $registration->load('instrument'),
            'question' => $question,
            'answer' => $answer,
            'step' => $step,
            'total' => $total,
        ]);
    }

    public function saveAnswer(Request $request, AssessmentRegistration $registration)
    {
        $this->ensureOwner($registration);

        $data = $request->validate([
            'question_id' => ['required', 'uuid'],
            'question_option_id' => ['nullable', 'uuid'],
            'value_text' => ['nullable', 'string', 'max:5000'],
        ]);

        $question = $registration->instrument->questions()
            ->where('questions.id', $data['question_id'])
            ->firstOrFail();

        $optionId = $data['question_option_id'] ?? null;
        $valueText = $data['value_text'] ?? null;
        $numericScore = null;

        if ($question->type !== 'essay') {
            if ($optionId === null) {
                return response()->json(['message' => 'Opsi jawaban wajib dipilih'], 422);
            }

            $option = QuestionOption::where('id', $optionId)
                ->where('question_id', $question->id)
                ->where('is_active', true)
                ->firstOrFail();

            $valueText = $option->value ?? $option->label;
            $numericScore = $option->score;
        }

        $answer = Answer::updateOrCreate(
            ['registration_id' => $registration->id, 'question_id' => $question->id],
            [
                'question_option_id' => $optionId,
                'value_text' => $valueText,
                'numeric_score' => $numericScore,
            ]
        );

        return response()->json([
            'message' => 'Tersimpan',
            'answer_id' => $answer->id,
            'numeric_score' => $answer->numeric_score,
        ]);
    }

    public function finish(Request $request, AssessmentRegistration $registration)
    {
        $this->ensureOwner($registration);

        $questions = $registration->instrument->questions()
            ->with(['choices' => function ($q) {
                $q->where('is_active', true);
            }])
            ->orderBy('instrument_questions.question_order')
            ->get();

        $answers = $registration->answers()->get()->keyBy('question_id');

        $totalScore = 0;
        $maxScore = 0;

        foreach ($questions as $q) {
            if ($q->type === 'essay') {
                continue;
            }

            $maxForQuestion = $q->choices->max('score');
            if (is_numeric($maxForQuestion)) {
                $maxScore += (int) $maxForQuestion;
            }

            $ans = $answers->get($q->id);
            if ($ans && is_numeric($ans->numeric_score)) {
                $totalScore += (int) $ans->numeric_score;
            }
        }

        $registration->update([
            'status' => 'completed',
            'completion_date' => Carbon::now()->toDateString(),
            'total_score' => $totalScore,
            'max_score' => $maxScore,
        ]);

        return redirect()->route('user.assessments.show', $registration->id)->with('success', 'Asesmen selesai');
    }

    private function ensureOwner(AssessmentRegistration $registration): void
    {
        if ($registration->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
