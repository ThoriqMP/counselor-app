<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AssessmentTicket;
use App\Models\TicketCounselingPoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CounselingController extends Controller
{
    public function storePoint(Request $request)
    {
        $data = $request->validate([
            'ticket_id' => ['required', 'uuid', 'exists:assessment_tickets,id'],
            'point_text' => ['required', 'string', 'max:2000'],
            'priority' => ['nullable', 'in:low,medium,high'],
        ]);

        $ticket = AssessmentTicket::findOrFail($data['ticket_id']);

        $point = TicketCounselingPoint::create([
            'ticket_id' => $ticket->id,
            'point_text' => $data['point_text'],
            'priority' => $data['priority'] ?? 'medium',
            'created_by' => Auth::id(),
            'is_completed' => false,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Poin konseling ditambahkan',
            'data' => [
                'id' => $point->id,
                'ticket_id' => $point->ticket_id,
            ],
        ], 201);
    }

    public function checklist(string $registration_id)
    {
        $ticket = AssessmentTicket::withCount([
            'counselingPoints',
            'counselingPoints as counseling_points_completed_count' => function ($q) {
                $q->where('is_completed', true);
            },
        ])->findOrFail($registration_id);

        $user = Auth::user();
        if ($user->role === 'counselor' && $ticket->counselor_id !== $user->id) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized.',
                'data' => null,
            ], 403);
        }

        $points = TicketCounselingPoint::where('ticket_id', $ticket->id)->latest()->get();

        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => [
                'ticket' => [
                    'id' => $ticket->id,
                    'full_name' => $ticket->full_name,
                    'status' => $ticket->status,
                ],
                'summary' => [
                    'total' => (int) $ticket->counseling_points_count,
                    'completed' => (int) $ticket->counseling_points_completed_count,
                ],
                'points' => $points->map(fn ($p) => [
                    'id' => $p->id,
                    'text' => $p->point_text,
                    'priority' => $p->priority,
                    'is_completed' => $p->is_completed,
                    'created_at' => optional($p->created_at)->toISOString(),
                ]),
            ],
        ]);
    }

    public function checkPoint(Request $request, string $point_id)
    {
        $data = $request->validate([
            'is_completed' => ['required', 'boolean'],
        ]);

        $point = TicketCounselingPoint::findOrFail($point_id);
        $ticket = AssessmentTicket::findOrFail($point->ticket_id);

        if ($ticket->counselor_id !== Auth::id()) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized.',
                'data' => null,
            ], 403);
        }

        $point->update(['is_completed' => (bool) $data['is_completed']]);

        return response()->json([
            'status' => true,
            'message' => 'Checklist diperbarui',
            'data' => [
                'id' => $point->id,
                'is_completed' => $point->is_completed,
            ],
        ]);
    }
}
