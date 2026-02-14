<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\TicketResource;
use App\Models\AssessmentTicket;
use App\Models\Instrument;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TicketController extends ApiController
{
    public function generate(Request $request)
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

        $ticket->load('instrument');

        return $this->ok(new TicketResource($ticket), 'Tiket berhasil dibuat', 201);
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
