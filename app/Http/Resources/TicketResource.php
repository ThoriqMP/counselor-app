<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $token = $this->access_token;
        $publicUrl = $token ? route('ticket.onboard', ['token' => $token], true) : null;

        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
            'birth_date' => optional($this->birth_date)->toDateString(),
            'jenis_kelamin' => $this->jenis_kelamin,
            'address' => $this->address,
            'parent_name' => $this->parent_name,
            'instrument' => $this->whenLoaded('instrument', function () {
                return [
                    'id' => $this->instrument?->id,
                    'name' => $this->instrument?->name,
                    'price' => $this->instrument?->price,
                ];
            }),
            'status' => $this->status,
            'access_code' => $this->access_code,
            'access_token' => $this->access_token,
            'access_url' => $publicUrl,
            'started_at' => optional($this->started_at)->toISOString(),
            'completed_at' => optional($this->completed_at)->toISOString(),
            'total_score' => $this->total_score,
            'max_score' => $this->max_score,
            'created_at' => optional($this->created_at)->toISOString(),
        ];
    }
}
