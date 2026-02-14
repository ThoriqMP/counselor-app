<?php

namespace App\Http\Controllers\Psychologist;

use App\Http\Controllers\Controller;
use App\Models\AssessmentTicket;
use App\Models\TicketCounselingPoint;
use App\Services\AssessmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssessmentController extends Controller
{
    public function index(Request $request)
    {
        $tickets = AssessmentTicket::query()
            ->with(['instrument', 'counselor', 'counselingPoints', 'escalation'])
            ->where('status', 'completed')
            ->latest()
            ->paginate(12);

        return view('psychologist.assessments.index', compact('tickets'));
    }

    public function show(AssessmentTicket $ticket, AssessmentService $layananAsesmen)
    {
        $ticket->load([
            'instrument',
            'counselor',
            'answers.question',
            'answers.option',
            'counselingPoints' => function ($q) {
                $q->orderByRaw("CASE priority WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END")
                    ->latest();
            },
        ]);

        $interpretasi = $layananAsesmen->buatInterpretasiTiket($ticket);

        return view('psychologist.assessments.show', compact('ticket', 'interpretasi'));
    }

    public function storePoint(Request $request, AssessmentTicket $ticket)
    {
        $data = $request->validate([
            'point_text' => ['required', 'string', 'max:2000'],
            'priority' => ['nullable', 'in:low,medium,high'],
        ]);

        TicketCounselingPoint::create([
            'ticket_id' => $ticket->id,
            'point_text' => $data['point_text'],
            'priority' => $data['priority'] ?? 'medium',
            'created_by' => Auth::id(),
            'is_completed' => false,
        ]);

        return back()->with('success', 'Poin konseling ditambahkan');
    }
}
