<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CounselingBooking;
use App\Models\PsychologistAvailability;
use App\Models\AssessmentTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function operate(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|exists:assessment_tickets,id',
            'psychologist_id' => 'required|exists:users,id',
            'date' => 'required|date|after_or_equal:today',
            'time' => 'required|date_format:H:i:s',
            'reason' => 'required|string'
        ]);

        // Transaction for safety
        return DB::transaction(function () use ($request) {
            // 1. Validate Availability
            $date = Carbon::parse($request->date);
            $dayName = strtolower($date->format('D'));
            
            $availability = PsychologistAvailability::where('psychologist_id', $request->psychologist_id)
                ->where('day_of_week', $dayName)
                ->where('is_active', true)
                ->first();

            if (!$availability) {
                return response()->json(['message' => 'Psychologist not available on this day.'], 422);
            }

            // Check time range
            $reqTime = Carbon::parse($request->time);
            $startTime = Carbon::parse($availability->start_time);
            $endTime = Carbon::parse($availability->end_time);
            
            if ($reqTime->lt($startTime) || $reqTime->gte($endTime)) {
                 return response()->json(['message' => 'Invalid time slot.'], 422);
            }

            // 2. Check Double Booking
            $exists = CounselingBooking::where('psychologist_id', $request->psychologist_id)
                ->where('booking_date', $request->date)
                ->where('start_time', $request->time)
                ->whereIn('status', ['scheduled'])
                ->lockForUpdate()
                ->exists();

            if ($exists) {
                return response()->json(['message' => 'Slot already booked.'], 409);
            }

            // 3. Create Booking
            $booking = CounselingBooking::create([
                'ticket_id' => $request->ticket_id,
                'counselor_id' => Auth::id(),
                'psychologist_id' => $request->psychologist_id,
                'booking_date' => $request->date,
                'start_time' => $request->time,
                'end_time' => $reqTime->copy()->addMinutes($availability->slot_duration)->format('H:i:s'),
                'status' => 'scheduled',
                'reason' => $request->reason,
            ]);

            // Update Ticket Status
            AssessmentTicket::where('id', $request->ticket_id)->update(['status' => 'escalated']);

            return response()->json([
                'message' => 'Booking successful.',
                'data' => $booking
            ], 201);
        });
    }
}
