<?php

namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use App\Models\AssessmentRegistration;
use App\Models\Instrument;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $registrations = AssessmentRegistration::with(['instrument', 'user'])
            ->where('counselor_id', Auth::id())
            ->latest()->paginate(12);

        return view('counselor.registrations.index', compact('registrations'));
    }

    public function create()
    {
        $users = User::where('role', 'user')->where('is_active', true)->get();
        $instruments = Instrument::where('is_active', true)->get();

        return view('counselor.registrations.create', compact('users', 'instruments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'uuid', 'exists:users,id'],
            'instrument_id' => ['required', 'uuid', 'exists:instruments,id'],
        ]);
        AssessmentRegistration::create([
            'user_id' => $data['user_id'],
            'instrument_id' => $data['instrument_id'],
            'counselor_id' => Auth::id(),
            'status' => 'in_progress',
            'registration_date' => Carbon::now()->toDateString(),
        ]);

        return redirect()->route('counselor.registrations.index')->with('success', 'Pendaftaran berhasil');
    }
}
