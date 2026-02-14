<?php

namespace App\Http\Controllers\Psychologist;

use App\Http\Controllers\Controller;
use App\Models\CounselingBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReferralController extends Controller
{
    public function index()
    {
        $bookings = CounselingBooking::with(['ticket', 'counselor', 'ticket.instrument'])
            ->where('psychologist_id', Auth::id())
            ->orderBy('booking_date', 'asc')
            ->orderBy('start_time', 'asc')
            ->paginate(10);

        return view('psychologist.referrals.index', compact('bookings'));
    }

    public function show(CounselingBooking $booking)
    {
        if ($booking->psychologist_id !== Auth::id()) {
            abort(403);
        }
        
        $booking->load(['ticket', 'counselor', 'ticket.answers.question', 'ticket.counselingPoints', 'ticket.instrument']);

        return view('psychologist.referrals.show', compact('booking'));
    }

    public function update(Request $request, CounselingBooking $booking)
    {
         if ($booking->psychologist_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:completed,cancelled,no_show',
        ]);

        $booking->update([
            'status' => $request->status,
        ]);
        
        if ($request->status === 'completed') {
             // Mark ticket as completed if session is done
             $booking->ticket->update(['status' => 'completed']);
        }

        return back()->with('success', 'Status konseling diperbarui.');
    }
}
