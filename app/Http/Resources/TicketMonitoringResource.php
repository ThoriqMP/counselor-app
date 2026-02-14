<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketMonitoringResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $totalQuestions = (int) ($this->instrument?->questions_count ?? 0);
        $answered = (int) ($this->answers_count ?? 0);
        $progressPercent = $totalQuestions > 0 ? (int) floor(($answered / $totalQuestions) * 100) : 0;

        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'status' => $this->status,
            'progress' => [
                'answered' => $answered,
                'total' => $totalQuestions,
                'percent' => $progressPercent,
            ],
            'instrument' => $this->whenLoaded('instrument', function () {
                return [
                    'id' => $this->instrument?->id,
                    'name' => $this->instrument?->name,
                ];
            }),
            'counselor' => $this->whenLoaded('counselor', function () {
                return [
                    'id' => $this->counselor?->id,
                    'name' => $this->counselor?->name,
                    'domain_pekerjaan' => $this->counselor?->domain_pekerjaan,
                    'lokasi_kerja' => $this->counselor?->lokasi_kerja,
                ];
            }),
            'counseling_points' => [
                'total' => (int) ($this->counseling_points_count ?? 0),
                'completed' => (int) ($this->counseling_points_completed_count ?? 0),
            ],
            'total_score' => $this->total_score,
            'max_score' => $this->max_score,
            'created_at' => optional($this->created_at)->toISOString(),
        ];
    }
}
