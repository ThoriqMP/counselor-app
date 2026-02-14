<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use App\Models\QuestionOption;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $q = Question::query();
        if ($request->filled('type')) {
            $q->where('type', $request->type);
        }
        if ($request->filled('search')) {
            $q->where('content', 'like', '%'.$request->search.'%');
        }
        $questions = $q->latest()->paginate(12);

        return view('admin.questions.index', compact('questions'));
    }

    public function create()
    {
        return view('admin.questions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'content' => ['required', 'string'],
            'type' => ['required', 'in:likert,multiple_choice,essay'],
            'options' => ['nullable', 'string'],
        ]);

        $optionsPayload = $this->decodeOptionsPayload($data['options'] ?? null);

        $question = Question::create([
            'content' => $data['content'],
            'type' => $data['type'],
            'options' => $optionsPayload,
        ]);

        $this->syncQuestionOptions($question, $optionsPayload);

        return redirect()->route('admin.questions.index')->with('success', 'Soal ditambahkan');
    }

    public function edit(Question $question)
    {
        return view('admin.questions.edit', compact('question'));
    }

    public function update(Request $request, Question $question)
    {
        $data = $request->validate([
            'content' => ['required', 'string'],
            'type' => ['required', 'in:likert,multiple_choice,essay'],
            'options' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $optionsPayload = $this->decodeOptionsPayload($data['options'] ?? null);

        $question->update([
            'content' => $data['content'],
            'type' => $data['type'],
            'options' => $optionsPayload,
            'is_active' => $data['is_active'] ?? $question->is_active,
        ]);

        $this->syncQuestionOptions($question, $optionsPayload);

        return redirect()->route('admin.questions.index')->with('success', 'Soal diperbarui');
    }

    public function destroy(Question $question)
    {
        $question->delete();

        return back()->with('success', 'Soal dihapus');
    }

    private function decodeOptionsPayload(?string $optionsText): ?array
    {
        if ($optionsText === null) {
            return null;
        }
        $trimmed = trim($optionsText);
        if ($trimmed === '') {
            return null;
        }

        $decoded = json_decode($trimmed, true);
        if (! is_array($decoded)) {
            throw ValidationException::withMessages(['options' => 'Format JSON opsi tidak valid']);
        }

        return $decoded;
    }

    private function syncQuestionOptions(Question $question, ?array $optionsPayload): void
    {
        QuestionOption::where('question_id', $question->id)->delete();

        if ($question->type === 'essay') {
            return;
        }

        $options = $this->normalizeOptionList($optionsPayload);
        if (count($options) === 0) {
            return;
        }

        $order = 1;
        foreach ($options as $opt) {
            QuestionOption::create([
                'question_id' => $question->id,
                'label' => $opt['label'],
                'value' => $opt['value'] ?? null,
                'score' => isset($opt['score']) ? (int) $opt['score'] : null,
                'option_order' => $order++,
                'is_active' => true,
            ]);
        }
    }

    private function normalizeOptionList(?array $optionsPayload): array
    {
        if (! $optionsPayload) {
            return [];
        }

        if (isset($optionsPayload['scale']) && is_string($optionsPayload['scale'])) {
            if (preg_match('/^\s*(\d+)\s*-\s*(\d+)\s*$/', $optionsPayload['scale'], $m)) {
                $start = (int) $m[1];
                $end = (int) $m[2];
                if ($start > 0 && $end >= $start) {
                    $out = [];
                    for ($i = $start; $i <= $end; $i++) {
                        $out[] = ['label' => (string) $i, 'value' => (string) $i, 'score' => $i];
                    }

                    return $out;
                }
            }
        }

        $rawList = $optionsPayload;
        if (isset($optionsPayload['options']) && is_array($optionsPayload['options'])) {
            $rawList = $optionsPayload['options'];
        }

        if (! is_array($rawList)) {
            return [];
        }

        $out = [];
        foreach ($rawList as $item) {
            if (is_string($item) || is_numeric($item)) {
                $val = (string) $item;
                $out[] = ['label' => $val, 'value' => $val, 'score' => is_numeric($item) ? (int) $item : null];

                continue;
            }

            if (! is_array($item)) {
                continue;
            }

            $label = $item['label'] ?? $item['text'] ?? $item['value'] ?? null;
            if (! is_string($label) || trim($label) === '') {
                continue;
            }

            $value = $item['value'] ?? null;
            if (is_numeric($value)) {
                $value = (string) $value;
            }

            $score = $item['score'] ?? null;
            $out[] = [
                'label' => $label,
                'value' => is_string($value) ? $value : null,
                'score' => is_numeric($score) ? (int) $score : null,
            ];
        }

        return $out;
    }
}
