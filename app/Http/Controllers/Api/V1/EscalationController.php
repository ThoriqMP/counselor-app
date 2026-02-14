<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EscalationController extends Controller
{
    // Resource methods for Schedules
    public function index()
    {
        return response()->json(['message' => 'Not implemented yet']);
    }

    public function store(Request $request)
    {
        return response()->json(['message' => 'Not implemented yet']);
    }

    public function show(string $id)
    {
        return response()->json(['message' => 'Not implemented yet']);
    }

    public function update(Request $request, string $id)
    {
        return response()->json(['message' => 'Not implemented yet']);
    }

    public function destroy(string $id)
    {
        return response()->json(['message' => 'Not implemented yet']);
    }

    // Escalation specific
    // public function escalate(Request $request) { return response()->json(['message' => 'Not implemented yet']); } // Jika ada method lain
}
