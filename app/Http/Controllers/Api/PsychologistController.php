<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PsychologistAvailability;
use App\Models\CounselingBooking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PsychologistController extends Controller
{
    public function availableDates($id)
    {
        // Validasi psychologist
        $psychologist = User::where('id', $id)->where('role', 'psychologist')->firstOrFail();

        // Ambil availability
        $availabilities = PsychologistAvailability::where('psychologist_id', $id)
            ->where('is_active', true)
            ->get()
            ->keyBy('day_of_week'); // tue, wed, thu

        if ($availabilities->isEmpty()) {
            return response()->json([]);
        }

        $dates = [];
        $today = Carbon::now();
        $endDate = Carbon::now()->addMonths(2);

        while ($today->lte($endDate)) {
            $dayName = strtolower($today->format('D')); // mon, tue, wed...
            
            if ($availabilities->has($dayName)) {
                // Check if full
                $avail = $availabilities[$dayName];
                $slots = $this->generateSlots($avail);
                $bookedCount = CounselingBooking::where('psychologist_id', $id)
                    ->where('booking_date', $today->toDateString())
                    ->whereIn('status', ['scheduled'])
                    ->count();

                if ($bookedCount < count($slots)) {
                    $dates[] = $today->toDateString();
                }
            }
            $today->addDay();
        }

        return response()->json($dates);
    }

    public function availableSlots(Request $request, $id)
    {
        $request->validate([
            'date' => 'required|date',
        ]);

        $date = Carbon::parse($request->date);
        $dayName = strtolower($date->format('D'));

        $availability = PsychologistAvailability::where('psychologist_id', $id)
            ->where('day_of_week', $dayName)
            ->where('is_active', true)
            ->first();

        if (!$availability) {
            return response()->json([
                'date' => $request->date,
                'slots' => []
            ]);
        }

        $allSlots = $this->generateSlots($availability);
        
        // Get bookings
        $bookedSlots = CounselingBooking::where('psychologist_id', $id)
            ->where('booking_date', $date->toDateString())
            ->whereIn('status', ['scheduled'])
            ->pluck('start_time')
            ->map(function($time) {
                return substr($time, 0, 5); // 10:00:00 -> 10:00
            })
            ->toArray();

        // Format response
        $responseSlots = [];
        foreach ($allSlots as $slot) {
            $startTime = substr($slot['start'], 0, 5);
            $isBooked = in_array($startTime, $bookedSlots);
            
            $responseSlots[] = [
                'time' => $slot['start'],
                'label' => $startTime . ' - ' . substr($slot['end'], 0, 5),
                'label_short' => $startTime,
                'is_booked' => $isBooked
            ];
        }

        return response()->json([
            'date' => $request->date,
            'slots' => $responseSlots
        ]);
    }

    private function generateSlots($availability)
    {
        $slots = [];
        $start = Carbon::parse($availability->start_time);
        $end = Carbon::parse($availability->end_time);
        $duration = $availability->slot_duration;

        while ($start->lt($end)) {
            $slotEnd = $start->copy()->addMinutes($duration);
            if ($slotEnd->gt($end)) break;

            $slots[] = [
                'start' => $start->format('H:i:00'),
                'end' => $slotEnd->format('H:i:00'),
            ];
            $start->addMinutes($duration);
        }
        return $slots;
    }
}
