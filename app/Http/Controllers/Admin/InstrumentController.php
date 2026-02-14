<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instrument;
use App\Models\Question;
use Illuminate\Http\Request;

class InstrumentController extends Controller
{
    public function index(Request $request)
    {
        $q = Instrument::query();
        if ($request->filled('search')) {
            $q->where('name', 'like', '%'.$request->search.'%');
        }
        $instruments = $q->latest()->paginate(12);

        return view('admin.instruments.index', compact('instruments'));
    }

    public function create()
    {
        $questions = Question::where('is_active', true)->get();

        return view('admin.instruments.create', compact('questions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'question_ids' => ['nullable', 'array'],
            'question_ids.*' => ['uuid'],
        ]);
        $instrument = Instrument::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'is_active' => true,
        ]);
        if (! empty($data['question_ids'])) {
            $order = 1;
            $attach = [];
            foreach ($data['question_ids'] as $qid) {
                $attach[$qid] = ['question_order' => $order++];
            }
            $instrument->questions()->attach($attach);
        }

        return redirect()->route('admin.instruments.index')->with('success', 'Instrumen dibuat');
    }

    public function edit(Instrument $instrument)
    {
        $questions = Question::where('is_active', true)->get();
        $selected = $instrument->questions()->pluck('questions.id')->toArray();

        return view('admin.instruments.edit', compact('instrument', 'questions', 'selected'));
    }

    public function update(Request $request, Instrument $instrument)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'question_ids' => ['nullable', 'array'],
            'question_ids.*' => ['uuid'],
        ]);
        $instrument->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'is_active' => $data['is_active'] ?? $instrument->is_active,
        ]);
        $order = 1;
        $sync = [];
        foreach (($data['question_ids'] ?? []) as $qid) {
            $sync[$qid] = ['question_order' => $order++];
        }
        $instrument->questions()->sync($sync);

        return redirect()->route('admin.instruments.index')->with('success', 'Instrumen diperbarui');
    }

    public function destroy(Instrument $instrument)
    {
        $instrument->delete();

        return back()->with('success', 'Instrumen dihapus');
    }

    public function preview(Instrument $instrument)
    {
        $questions = $instrument->questions()
            ->where('questions.is_active', true)
            ->with(['choices' => function ($q) {
                $q->where('is_active', true)->orderBy('option_order');
            }])
            ->orderBy('instrument_questions.question_order')
            ->get();

        return view('admin.instruments.preview', compact('instrument', 'questions'));
    }
}
