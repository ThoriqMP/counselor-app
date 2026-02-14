<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\AssessmentTicket;
use App\Models\Instrument;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AssessmentController extends Controller
{
    // Admin: Question & Instrument Management (Resource)
    public function index()
    {
        return $this->notImplemented();
    }

    public function store(Request $request)
    {
        return $this->notImplemented();
    }

    public function update(Request $request, string $id)
    {
        return $this->notImplemented();
    }

    public function destroy(string $id)
    {
        return $this->notImplemented();
    }

    public function show(string $id)
    {
        return $this->notImplemented();
    }

    // User Methods
    public function userAssessments()
    {
        return $this->notImplemented();
    }

    public function submit(Request $request)
    {
        return $this->notImplemented();
    }

    // Counselor Methods
    public function registerUser(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'in:laki_laki,perempuan'],
            'alamat_domisili' => ['required', 'string', 'max:2000'],
            'nama_orang_tua' => ['nullable', 'string', 'max:255'],
            'instrument_id' => ['required', 'uuid', 'exists:instruments,id'],
        ]);

        $age = Carbon::parse($data['tanggal_lahir'])->age;
        if ($age < 17 && empty($data['nama_orang_tua'])) {
            throw ValidationException::withMessages([
                'nama_orang_tua' => 'Nama orang tua wajib diisi untuk usia di bawah 17 tahun.',
            ]);
        }

        $instrument = Instrument::query()
            ->where('id', $data['instrument_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $ticket = AssessmentTicket::create([
            'counselor_id' => Auth::id(),
            'instrument_id' => $instrument->id,
            'full_name' => $data['nama_lengkap'],
            'birth_date' => $data['tanggal_lahir'],
            'jenis_kelamin' => $data['jenis_kelamin'],
            'address' => $data['alamat_domisili'],
            'parent_name' => $data['nama_orang_tua'] ?? null,
            'status' => 'pending',
            'access_token' => (string) Str::uuid(),
            'access_code' => $this->generateAccessCode(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Tiket berhasil dibuat',
            'data' => [
                'ticket_id' => $ticket->id,
                'access_code' => $ticket->access_code,
                'access_url' => route('ticket.onboard', ['token' => $ticket->access_token], true),
            ],
        ], 201);
    }

    private function notImplemented(): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => 'Not implemented.',
            'data' => null,
        ], 501);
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
