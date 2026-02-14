<?php

namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use App\Models\AssessmentRegistration;
use App\Models\AssessmentTicket;
use App\Models\Escalation;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EscalationController extends Controller
{
    public function availableSlots(Request $request)
    {
        $data = $request->validate([
            'date' => ['required', 'date'],
        ]);

        $date = Carbon::parse($data['date'], 'Asia/Jakarta')->startOfDay();
        if (! $date->isTuesday() && ! $date->isThursday()) {
            return response()->json([
                'status' => false,
                'message' => 'Layanan hanya dibuka pada hari Selasa dan Kamis.',
                'data' => [
                    'date' => $date->toDateString(),
                    'slots' => [],
                ],
            ], 422);
        }

        $slots = [
            ['time' => '10:00:00', 'label' => '10:00 - 11:00', 'label_short' => '10:00'],
            ['time' => '11:00:00', 'label' => '11:00 - 12:00', 'label_short' => '11:00'],
            ['time' => '12:00:00', 'label' => '12:00 - 13:00', 'label_short' => '12:00'],
            ['time' => '13:00:00', 'label' => '13:00 - 14:00', 'label_short' => '13:00'],
            ['time' => '14:00:00', 'label' => '14:00 - 15:00', 'label_short' => '14:00'],
            ['time' => '15:00:00', 'label' => '15:00 - 16:00', 'label_short' => '15:00'],
        ];

        $bookedTimes = Escalation::query()
            ->whereDate('escalation_date', $date->toDateString())
            ->whereIn('escalation_time', collect($slots)->pluck('time')->all())
            ->whereNotIn('status', ['cancelled', 'rejected', 'completed'])
            ->pluck('escalation_time')
            ->map(fn ($t) => (string) $t)
            ->all();

        $bookedSet = array_fill_keys($bookedTimes, true);

        $slots = array_map(function ($slot) use ($bookedSet) {
            return array_merge($slot, [
                'is_booked' => isset($bookedSet[$slot['time']]),
            ]);
        }, $slots);

        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => [
                'date' => $date->toDateString(),
                'slots' => $slots,
            ],
        ]);
    }

    public function createTicket(AssessmentTicket $ticket)
    {
        if ($ticket->counselor_id !== Auth::id()) {
            abort(403);
        }

        $schedules = Schedule::query()
            ->where('is_booked', false)
            ->orderBy('schedule_date')
            ->orderBy('start_time')
            ->get()
            ->filter(function ($s) {
                $day = strtolower($s->schedule_date->format('l'));

                return in_array($day, ['tuesday', 'wednesday', 'thursday'], true)
                    && $s->start_time >= '09:00:00'
                    && $s->end_time <= '16:00:00';
            })
            ->values();

        return view('counselor.escalations.create-ticket', compact('ticket', 'schedules'));
    }

    public function storeTicket(Request $request, AssessmentTicket $ticket)
    {
        if ($ticket->counselor_id !== Auth::id()) {
            abort(403);
        }

        if ($ticket->status === 'escalated') {
            return back()->with('error', 'Tiket ini sudah pernah dioper ke psikolog.');
        }

        $data = $request->validate([
            'reason' => ['required', 'string', 'max:2000'],
            'escalation_date' => ['required', 'date', 'after_or_equal:today'],
            'escalation_time' => ['required', 'date_format:H:i:s'],
        ]);

        // Validasi Hari (Selasa/Kamis)
        $date = Carbon::parse($data['escalation_date'], 'Asia/Jakarta')->startOfDay();
        if (! $date->isTuesday() && ! $date->isThursday()) {
            return back()->with('error', 'Layanan hanya dibuka pada hari Selasa dan Kamis.');
        }

        // Validasi Jam (10:00 - 16:00, 1 sesi = 1 jam)
        $time = Carbon::createFromFormat('H:i:s', $data['escalation_time']);
        $startLimit = Carbon::createFromTime(10, 0, 0);
        $endLimit = Carbon::createFromTime(16, 0, 0);

        if ($time->lt($startLimit) || $time->gte($endLimit)) {
             return back()->with('error', 'Layanan hanya dibuka pukul 10:00 sampai 16:00.');
        }
        
        // Cek Slot Availability (Implicit Schedule)
        // Jika sudah ada 6 orang di jam 10-16 pada hari itu, full?
        // Wait, prompt says: "1 sesi konseling itu 1 jam".
        // "card tanggal diwarnain merah kalau semua jam dari jam 10.00-16.00 sudah terisi semua."
        // Ini berarti kita booking per slot jam (misal 10:00, 11:00, etc).
        // Kita harus cek apakah slot jam tersebut sudah ada di escalation lain.
        
        $isBooked = Escalation::where('escalation_date', $data['escalation_date'])
            ->where('escalation_time', $data['escalation_time'])
            ->whereNotIn('status', ['cancelled', 'rejected', 'completed'])
            ->exists();

        if ($isBooked) {
             return back()->with('error', 'Jadwal pada jam tersebut sudah terisi. Silakan pilih jam lain.');
        }

        Escalation::create([
            'registration_id' => null,
            'ticket_id' => $ticket->id,
            'reason' => $data['reason'],
            'escalation_date' => $data['escalation_date'],
            'escalation_time' => $data['escalation_time'],
            'status' => 'scheduled',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('counselor.checklist.index')->with('success', 'Tiket berhasil dioper ke psikolog.');
    }

    public function create($registrationId)
    {
        $registration = AssessmentRegistration::findOrFail($registrationId);
        $schedules = Schedule::where('is_booked', false)->whereIn('schedule_date', [
            now()->next('Tuesday')->toDateString(),
            now()->next('Wednesday')->toDateString(),
            now()->next('Thursday')->toDateString(),
        ])->get();

        return view('counselor.escalations.create', compact('registration', 'schedules'));
    }

    public function store(Request $request, $registrationId)
    {
        $registration = AssessmentRegistration::findOrFail($registrationId);
        $data = $request->validate([
            'reason' => ['required', 'string'],
            'schedule_id' => ['required', 'uuid', 'exists:schedules,id'],
        ]);
        $schedule = Schedule::findOrFail($data['schedule_id']);
        $day = strtolower($schedule->schedule_date->format('l'));
        $start = $schedule->start_time;
        $end = $schedule->end_time;
        if (! in_array($day, ['tuesday', 'wednesday', 'thursday'])) {
            return back()->with('error', 'Jadwal hanya tersedia hari Selasa sampai Kamis.');
        }
        if ($start < '09:00:00' || $end > '16:00:00') {
            return back()->with('error', 'Jam layanan hanya 09:00 - 16:00.');
        }
        $esc = Escalation::create([
            'registration_id' => $registration->id,
            'ticket_id' => null,
            'reason' => $data['reason'],
            'schedule_id' => $schedule->id,
            'status' => 'scheduled',
            'created_by' => Auth::id(),
        ]);
        $schedule->update(['is_booked' => true, 'booked_by' => Auth::id()]);
        $registration->update(['status' => 'escalated']);

        return redirect()->route('counselor.checklist.index')->with('success', 'Eskalasi dijadwalkan');
    }
}
