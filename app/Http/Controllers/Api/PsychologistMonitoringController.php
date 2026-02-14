<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\TicketMonitoringResource;
use App\Models\AssessmentTicket;
use Illuminate\Http\Request;

class PsychologistMonitoringController extends ApiController
{
    public function index(Request $request)
    {
        $tickets = AssessmentTicket::query()
            ->with([
                'instrument' => function ($q) {
                    $q->withCount('questions');
                },
                'counselor',
            ])
            ->withCount('answers')
            ->withCount('counselingPoints')
            ->withCount([
                'counselingPoints as counseling_points_completed_count' => function ($q) {
                    $q->where('is_completed', true);
                },
            ])
            ->whereIn('status', ['pending', 'in_progress', 'completed'])
            ->latest()
            ->paginate(12);

        $items = $tickets->getCollection()->map(fn ($t) => (new TicketMonitoringResource($t))->toArray($request))->all();

        return $this->ok([
            'items' => $items,
            'pagination' => [
                'current_page' => $tickets->currentPage(),
                'per_page' => $tickets->perPage(),
                'total' => $tickets->total(),
                'last_page' => $tickets->lastPage(),
            ],
        ], 'OK');
    }
}
