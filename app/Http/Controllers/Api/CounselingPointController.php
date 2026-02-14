<?php

namespace App\Http\Controllers\Api;

use App\Models\AssessmentTicket;
use App\Models\TicketCounselingPoint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CounselingPointController extends ApiController
{
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'is_completed' => ['required', 'boolean'],
        ]);

        $point = TicketCounselingPoint::findOrFail($id);
        $ticket = AssessmentTicket::findOrFail($point->ticket_id);

        $user = Auth::user();
        if ($user->role === 'counselor' && $ticket->counselor_id !== $user->id) {
            return $this->fail('Unauthorized.', 403);
        }

        $point->update(['is_completed' => (bool) $data['is_completed']]);

        return $this->ok([
            'id' => $point->id,
            'ticket_id' => $point->ticket_id,
            'is_completed' => $point->is_completed,
        ], 'Checklist diperbarui');
    }
}
