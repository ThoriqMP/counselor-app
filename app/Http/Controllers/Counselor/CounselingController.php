<?php

namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use App\Models\AssessmentTicket;
use App\Models\Escalation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\TicketCounselingPoint;
use App\Models\Schedule;

class CounselingController extends Controller
{
    public function downloadPdf(string $ticketId)
    {
        $ticket = AssessmentTicket::findOrFail($ticketId);

        // Authorization: Only Counselor (Owner) or Psychologist
        $user = Auth::user();
        if ($user->role === 'counselor' && $ticket->counselor_id !== $user->id) {
            abort(403);
        }
        if ($user->role !== 'counselor' && $user->role !== 'psychologist') {
            abort(403);
        }

        if (!$ticket->pdf_path || !Storage::disk('local')->exists($ticket->pdf_path)) {
            abort(404, 'File PDF belum tersedia.');
        }

        return Storage::disk('local')->download($ticket->pdf_path);
    }

    public function showReport(string $ticketId)
    {
        $ticket = AssessmentTicket::with('instrument')->findOrFail($ticketId);

        // Authorization: Only Counselor (Owner) or Psychologist
        $user = Auth::user();
        if ($user->role === 'counselor' && $ticket->counselor_id !== $user->id) {
            abort(403);
        }
        if ($user->role !== 'counselor' && $user->role !== 'psychologist') {
            abort(403);
        }

        return view('counselor.checklist.report', compact('ticket'));
    }

    public function index(Request $request)
    {
        $tickets = AssessmentTicket::query()
            ->with('instrument')
            ->with('escalation')
            ->withCount('counselingPoints')
            ->where('counselor_id', Auth::id())
            ->whereIn('status', ['completed', 'in_progress', 'pending'])
            ->latest()
            ->paginate(12);

        $psychologist = User::where('role', 'psychologist')->first();
        $psychologistId = $psychologist ? $psychologist->id : null;

        $allowedTimes = [
            '10:00:00',
            '11:00:00',
            '12:00:00',
            '13:00:00',
            '14:00:00',
            '15:00:00',
        ];

        $bookedSlots = Escalation::query()
            ->whereNotNull('escalation_date')
            ->whereNotNull('escalation_time')
            ->whereIn('escalation_time', $allowedTimes)
            ->whereNotIn('status', ['cancelled', 'rejected'])
            ->where('escalation_date', '>=', Carbon::now('Asia/Jakarta')->startOfDay())
            ->get()
            ->groupBy(function($item) {
                return $item->escalation_date->format('Y-m-d');
            });

        return view('counselor.checklist.index', compact('tickets', 'bookedSlots', 'psychologistId'));
    }

    public function show(string $ticketId)
    {
        $ticket = AssessmentTicket::with(['instrument', 'escalation'])->findOrFail($ticketId);
        if ($ticket->counselor_id !== Auth::id()) {
            abort(403);
        }

        $points = TicketCounselingPoint::where('ticket_id', $ticket->id)->get();

        $psychologist = User::where('role', 'psychologist')->first();
        $psychologistId = $psychologist ? $psychologist->id : null;

        // Ambil data keterisian jadwal untuk bulan ini dan depan
        // Kita tidak lagi pakai tabel Schedule manual, tapi cek Escalation yang ada
        // Rule: Selasa & Kamis, 10:00 - 16:00 (6 sesi/hari)
        
        $allowedTimes = [
            '10:00:00',
            '11:00:00',
            '12:00:00',
            '13:00:00',
            '14:00:00',
            '15:00:00',
        ];

        $bookedSlots = Escalation::query()
            ->whereNotNull('escalation_date')
            ->whereNotNull('escalation_time')
            ->whereIn('escalation_time', $allowedTimes)
            ->whereNotIn('status', ['cancelled', 'rejected']) // Hanya exclude yang dibatalkan
            ->where('escalation_date', '>=', Carbon::now('Asia/Jakarta')->startOfDay())
            ->get()
            ->groupBy(function($item) {
                return $item->escalation_date->format('Y-m-d');
            });

        return view('counselor.checklist.show', compact('ticket', 'points', 'bookedSlots', 'psychologistId'));
    }


    public function toggle(Request $request, TicketCounselingPoint $point)
    {
        $ticket = AssessmentTicket::findOrFail($point->ticket_id);
        if ($ticket->counselor_id !== Auth::id()) {
            abort(403);
        }

        $point->update(['is_completed' => ! $point->is_completed]);

        return back()->with('success', 'Checklist diperbarui');
    }

    private function jadwalTersedia()
    {
        return Schedule::query()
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
    }
}
