<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureTicketStarted
{
    public function handle(Request $request, Closure $next)
    {
        $token = (string) $request->route('token');
        if ($token !== '' && $request->session()->get('ticket_started_'.$token) === true) {
            return $next($request);
        }

        return redirect()->route('ticket.onboard', ['token' => $token]);
    }
}
