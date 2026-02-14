<?php

namespace App\Http\Controllers\Ticket;

use App\Http\Controllers\Controller;
use App\Models\AssessmentTicket;
use App\Models\QuestionOption;
use App\Models\TicketAnswer;
use App\Services\AssessmentService;
use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    protected $assessmentService;

    public function __construct(AssessmentService $assessmentService)
    {
        $this->assessmentService = $assessmentService;
    }

    public function onboard(string $token)
    {
        $ticket = $this->findTicket($token);
        if ($ticket->status === 'completed') {
            abort(403, 'Kode akses sudah hangus karena asesmen telah selesai.');
        }
        $instrument = $ticket->instrument;

        if (! $instrument) {
            abort(404);
        }

        $total = $instrument->questions()->count();
        $durationMinutes = max(10, (int) ceil($total * 1.2));

        return view('ticket.onboard', compact('ticket', 'instrument', 'total', 'durationMinutes'));
    }

    public function start(Request $request, string $token)
    {
        $ticket = $this->findTicket($token);
        if ($ticket->status === 'completed') {
            abort(403, 'Kode akses sudah hangus karena asesmen telah selesai.');
        }

        if (! $ticket->instrument) {
            abort(404);
        }

        $data = $request->validate([
            'access_code' => ['required', 'string', 'max:50'],
        ]);

        $kodeMasuk = strtoupper(trim($data['access_code']));
        $kodeTiket = strtoupper(trim((string) $ticket->access_code));
        if ($kodeMasuk !== $kodeTiket) {
            return back()->withErrors(['access_code' => 'Kode akses tidak sesuai.'])->withInput();
        }

        if ($ticket->status === 'pending' || $ticket->status === 'draft') {
            $ticket->status = 'in_progress';
        }
        if (! $ticket->started_at) {
            $ticket->started_at = now();
        }
        $ticket->save();

        $request->session()->put('ticket_started_'.$token, true);
        $total = $ticket->instrument->questions()->count();
        $durasiMenit = max(10, (int) ceil($total * 1.2));
        $batasWaktu = $ticket->started_at->copy()->addMinutes($durasiMenit)->timestamp;
        $request->session()->put('ticket_deadline_'.$token, $batasWaktu);

        return redirect()->route('ticket.step', ['token' => $token, 'step' => 1]);
    }

    public function step(Request $request, string $token, int $step)
    {
        $ticket = $this->findTicket($token);
        if ($ticket->status === 'completed') {
            abort(403, 'Kode akses sudah hangus karena asesmen telah selesai.');
        }
        $instrument = $ticket->instrument;

        if (! $instrument) {
            abort(404);
        }

        $total = $instrument->questions()->count();
        $step = max(1, min($step, max(1, $total)));

        $question = $instrument->questions()
            ->with(['choices' => function ($q) {
                $q->where('is_active', true)->orderBy('option_order');
            }])
            ->orderBy('instrument_questions.question_order')
            ->skip($step - 1)
            ->take(1)
            ->firstOrFail();

        $answer = $ticket->answers()->where('question_id', $question->id)->first();

        $deadline = (int) ($request->session()->get('ticket_deadline_'.$token) ?? 0);

        return view('ticket.step', compact('ticket', 'instrument', 'question', 'answer', 'step', 'total', 'token', 'deadline'));
    }

    public function saveAnswer(Request $request, string $token)
    {
        $ticket = $this->findTicket($token);
        if ($ticket->status === 'completed') {
            return response()->json(['message' => 'Kode akses sudah hangus karena asesmen telah selesai.'], 403);
        }
        $instrument = $ticket->instrument;
        if (! $instrument) {
            abort(404);
        }

        $data = $request->validate([
            'question_id' => ['required', 'uuid'],
            'question_option_id' => ['nullable', 'uuid'],
            'value_text' => ['nullable', 'string', 'max:5000'],
        ]);

        $question = $instrument->questions()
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

        $answer = TicketAnswer::updateOrCreate(
            ['ticket_id' => $ticket->id, 'question_id' => $question->id],
            [
                'question_option_id' => $optionId,
                'value_text' => $valueText,
                'numeric_score' => $numericScore,
            ]
        );

        return response()->json([
            'message' => 'Tersimpan',
            'answer_id' => $answer->id,
        ]);
    }

    public function finish(Request $request, string $token)
    {
        $ticket = $this->findTicket($token);
        if ($ticket->status === 'completed') {
            abort(403, 'Asesmen sudah selesai.');
        }
        $instrument = $ticket->instrument;
        if (! $instrument) {
            abort(404);
        }

        $questions = $instrument->questions()
            ->with(['choices' => function ($q) {
                $q->where('is_active', true);
            }])
            ->orderBy('instrument_questions.question_order')
            ->get();

        $answers = $ticket->answers()->get()->keyBy('question_id');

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

        $ticket->update([
            'status' => 'completed',
            'completed_at' => now(),
            'total_score' => $totalScore,
            'max_score' => $maxScore,
        ]);

        // Generate PDF & Summary
        try {
            $result = $this->assessmentService->generatePdf($ticket);
            $ticket->update([
                'pdf_path' => $result['path'],
                'summary_data' => $result['interpretasi']
            ]);
        } catch (\Exception $e) {
            // Log error but allow completion to proceed
            \Illuminate\Support\Facades\Log::error('PDF Generation Failed: ' . $e->getMessage());
        }

        $request->session()->forget('ticket_started_'.$token);
        $request->session()->forget('ticket_deadline_'.$token);
        $request->session()->put('ticket_selesai_'.$token, true);

        return redirect()->route('ticket.done', ['token' => $token]);
    }

    public function done(Request $request, string $token)
    {
        $ticket = $this->findTicket($token);
        $bolehLihat = (bool) $request->session()->get('ticket_selesai_'.$token);
        if ($ticket->status === 'completed' && ! $bolehLihat) {
            abort(403, 'Akses ditolak. Asesmen sudah selesai.');
        }

        return view('ticket.done', compact('ticket'));
    }

    private function findTicket(string $token): AssessmentTicket
    {
        return AssessmentTicket::query()
            ->with('instrument')
            ->where('access_token', $token)
            ->firstOrFail();
    }
}
