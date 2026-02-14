<?php

namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use App\Models\AssessmentTicket;
use App\Models\Instrument;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $tickets = AssessmentTicket::query()
            ->with('instrument')
            ->where('counselor_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('counselor.tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('counselor.tickets.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'in:laki_laki,perempuan'],
            'address' => ['required', 'string', 'max:2000'],
            'parent_name' => ['nullable', 'string', 'max:255'],
        ]);

        $age = Carbon::parse($data['birth_date'])->age;
        if ($age < 17 && empty($data['parent_name'])) {
            throw ValidationException::withMessages([
                'parent_name' => 'Nama orang tua wajib diisi untuk usia di bawah 17 tahun.',
            ]);
        }

        $ticket = AssessmentTicket::create([
            'counselor_id' => Auth::id(),
            'instrument_id' => null,
            'full_name' => $data['full_name'],
            'birth_date' => $data['birth_date'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'address' => $data['address'],
            'parent_name' => $data['parent_name'] ?? null,
            'status' => 'draft',
        ]);

        return redirect()->route('counselor.tickets.instrument', $ticket->id);
    }

    public function instrument(AssessmentTicket $ticket)
    {
        $this->ensureOwner($ticket);

        $instruments = Instrument::query()
            ->where('is_active', true)
            ->latest()
            ->get();

        return view('counselor.tickets.instrument', compact('ticket', 'instruments'));
    }

    public function finalize(Request $request, AssessmentTicket $ticket)
    {
        $this->ensureOwner($ticket);

        $data = $request->validate([
            'instrument_id' => ['required', 'uuid', 'exists:instruments,id'],
        ]);

        if ($ticket->status !== 'draft') {
            return redirect()->route('counselor.tickets.show', $ticket->id);
        }

        $instrument = Instrument::query()
            ->where('id', $data['instrument_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $ticket->instrument_id = $instrument->id;
        $ticket->status = 'pending';
        $ticket->access_token = $ticket->access_token ?: (string) Str::uuid();
        $ticket->access_code = $ticket->access_code ?: $this->generateAccessCode();
        $ticket->save();

        return redirect()->route('counselor.tickets.show', $ticket->id)->with('success', 'Tiket berhasil dibuat');
    }

    public function show(AssessmentTicket $ticket)
    {
        $this->ensureOwner($ticket);

        $ticket->load('instrument');

        return view('counselor.tickets.show', compact('ticket'));
    }

    private function ensureOwner(AssessmentTicket $ticket): void
    {
        if ($ticket->counselor_id !== Auth::id()) {
            abort(403);
        }
    }

    private function generateAccessCode(): string
    {
        $year = now()->format('Y');
        for ($i = 0; $i < 10; $i++) {
            $code = 'MB-'.$year.'-'.Str::upper(Str::random(4));
            if (! AssessmentTicket::where('access_code', $code)->exists()) {
                return $code;
            }
        }

        return 'MB-'.$year.'-'.Str::upper(Str::random(8));
    }
}
