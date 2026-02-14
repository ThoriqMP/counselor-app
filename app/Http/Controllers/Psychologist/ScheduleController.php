<?php

namespace App\Http\Controllers\Psychologist;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::where('psychologist_id', Auth::id())->latest()->paginate(12);

        return view('psychologist.schedules.index', compact('schedules'));
    }

    public function create()
    {
        return view('psychologist.schedules.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'schedule_date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required'],
        ]);
        $date = Carbon::parse($data['schedule_date']);
        $day = strtolower($date->format('l'));
        if (! in_array($day, ['tuesday', 'wednesday', 'thursday'])) {
            return back()->with('error', 'Hari hanya Selasa, Rabu, Kamis');
        }
        if ($data['start_time'] < '09:00:00' || $data['end_time'] > '16:00:00') {
            return back()->with('error', 'Jam hanya 09:00 - 16:00');
        }
        Schedule::create([
            'psychologist_id' => Auth::id(),
            'schedule_date' => $date->toDateString(),
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
        ]);

        return redirect()->route('psychologist.schedules.index')->with('success', 'Jadwal dibuat');
    }
}
