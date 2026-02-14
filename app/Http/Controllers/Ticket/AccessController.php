<?php

namespace App\Http\Controllers\Ticket;

use App\Http\Controllers\Controller;
use App\Models\AssessmentTicket;
use Illuminate\Http\Request;

class AccessController extends Controller
{
    public function enterCode()
    {
        return view('ticket.enter');
    }

    public function submitCode(Request $request)
    {
        $data = $request->validate([
            'access_code' => ['required', 'string', 'max:50'],
        ]);

        $code = strtoupper(trim($data['access_code']));

        $ticket = AssessmentTicket::query()
            ->where('access_code', $code)
            ->whereNotNull('access_token')
            ->first();

        if (! $ticket) {
            return back()->withErrors(['access_code' => 'Kode akses tidak ditemukan.'])->withInput();
        }

        if ($ticket->status === 'completed') {
            return back()->withErrors(['access_code' => 'Kode akses sudah hangus karena asesmen telah selesai.'])->withInput();
        }

        return redirect()->route('ticket.onboard', ['token' => $ticket->access_token]);
    }
}
