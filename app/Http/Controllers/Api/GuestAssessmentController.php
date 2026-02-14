<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\QuestionResource;
use App\Models\AssessmentTicket;
use App\Models\QuestionOption;
use App\Models\TicketAnswer;
use App\Services\AssessmentService;
use Illuminate\Http\Request;

class GuestAssessmentController extends ApiController
{
    public function start(Request $request, string $accessCode)
    {
        $code = strtoupper(trim($accessCode));

        $ticket = AssessmentTicket::query()
            ->with(['instrument' => function ($q) {
                $q->withCount('questions');
            }])
            ->where('access_code', $code)
            ->whereNotNull('access_token')
            ->firstOrFail();

        if ($ticket->status === 'completed') {
            return $this->fail('Kode akses sudah hangus karena asesmen telah selesai.', 403);
        }

        $instrument = $ticket->instrument;
        if (! $instrument) {
            return $this->fail('Instrumen belum dipilih untuk tiket ini.', 409);
        }

        $total = $instrument->questions_count ?? $instrument->questions()->count();
        $durationMinutes = max(10, (int) ceil($total * 1.2));

        $questions = $instrument->questions()
            ->with(['choices' => function ($q) {
                $q->where('is_active', true)->orderBy('option_order');
            }])
            ->orderBy('instrument_questions.question_order')
            ->get();

        if ($ticket->status === 'pending') {
            $ticket->update(['status' => 'in_progress', 'started_at' => now()]);
        }

        $questionItems = $questions->map(fn ($q) => (new QuestionResource($q))->toArray($request))->all();

        return $this->ok([
            'ticket' => [
                'access_code' => $ticket->access_code,
                'status' => $ticket->status,
                'full_name' => $ticket->full_name,
            ],
            'instrument' => [
                'id' => $instrument->id,
                'name' => $instrument->name,
                'description' => $instrument->description,
            ],
            'duration_minutes' => $durationMinutes,
            'instructions' => [
                'Jawablah dengan jujur sesuai kondisi Anda saat ini.',
                'Setiap jawaban akan tersimpan otomatis.',
                'Gunakan navigasi untuk berpindah soal.',
                'Jaga kerahasiaan kode akses dan tautan asesmen Anda.',
            ],
            'questions' => $questionItems,
        ], 'OK');
    }

    public function submit(Request $request, AssessmentService $layananAsesmen)
    {
        $data = $request->validate([
            'access_code' => ['required', 'string', 'max:50'],
            'answers' => ['required', 'array', 'min:1'],
            'answers.*.question_id' => ['required', 'uuid'],
            'answers.*.question_option_id' => ['nullable', 'uuid'],
            'answers.*.value_text' => ['nullable', 'string', 'max:5000'],
        ]);

        $code = strtoupper(trim($data['access_code']));

        $ticket = AssessmentTicket::query()
            ->with('instrument')
            ->where('access_code', $code)
            ->whereNotNull('access_token')
            ->firstOrFail();

        if (! $ticket->instrument) {
            return $this->fail('Instrumen belum dipilih untuk tiket ini.', 409);
        }

        if ($ticket->status === 'completed') {
            return $this->fail('Kode akses sudah hangus karena asesmen telah selesai.', 403);
        }

        $instrument = $ticket->instrument;

        $questionIds = $instrument->questions()->pluck('questions.id')->all();
        $questionIdSet = array_fill_keys($questionIds, true);

        foreach ($data['answers'] as $ans) {
            if (! isset($questionIdSet[$ans['question_id']])) {
                return $this->fail('Terdapat pertanyaan yang tidak valid untuk instrumen ini.', 422);
            }

            $question = $instrument->questions()
                ->where('questions.id', $ans['question_id'])
                ->firstOrFail();

            $optionId = $ans['question_option_id'] ?? null;
            $valueText = $ans['value_text'] ?? null;
            $numericScore = null;

            if ($question->type !== 'essay') {
                if ($optionId === null) {
                    return $this->fail('Opsi jawaban wajib dipilih.', 422);
                }

                $option = QuestionOption::query()
                    ->where('id', $optionId)
                    ->where('question_id', $question->id)
                    ->where('is_active', true)
                    ->firstOrFail();

                $valueText = $option->value ?? $option->label;
                $numericScore = $option->score;
            }

            TicketAnswer::updateOrCreate(
                ['ticket_id' => $ticket->id, 'question_id' => $question->id],
                [
                    'question_option_id' => $optionId,
                    'value_text' => $valueText,
                    'numeric_score' => $numericScore,
                ]
            );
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

        $ticket->load('instrument');
        $interpretasi = $layananAsesmen->buatInterpretasiTiket($ticket);

        return $this->ok([
            'ticket' => [
                'access_code' => $ticket->access_code,
                'status' => $ticket->status,
                'total_score' => $ticket->total_score,
                'max_score' => $ticket->max_score,
                'completed_at' => optional($ticket->completed_at)->toISOString(),
            ],
            'interpretasi' => $interpretasi,
        ], 'Jawaban berhasil disimpan');
    }

    public function result(string $accessCode, AssessmentService $layananAsesmen)
    {
        $code = strtoupper(trim($accessCode));

        $ticket = AssessmentTicket::query()
            ->with('instrument')
            ->where('access_code', $code)
            ->whereNotNull('access_token')
            ->firstOrFail();

        if ($ticket->status !== 'completed') {
            return $this->fail('Asesmen belum selesai.', 409);
        }

        $interpretasi = $layananAsesmen->buatInterpretasiTiket($ticket);

        return $this->ok([
            'ticket' => [
                'access_code' => $ticket->access_code,
                'status' => $ticket->status,
                'total_score' => $ticket->total_score,
                'max_score' => $ticket->max_score,
                'completed_at' => optional($ticket->completed_at)->toISOString(),
            ],
            'interpretasi' => $interpretasi,
        ], 'OK');
    }
}
