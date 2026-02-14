<?php

namespace Database\Seeders;

use App\Models\AssessmentTicket;
use App\Models\Escalation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class EscalationSeeder extends Seeder
{
    public function run(): void
    {
        $counselor = User::where('role', 'counselor')->first();
        if (!$counselor) {
            return;
        }

        // Get some completed tickets to escalate
        $tickets = AssessmentTicket::where('status', 'completed')
            ->where('counselor_id', $counselor->id)
            ->take(2)
            ->get();

        foreach ($tickets as $index => $ticket) {
            // Determine date: next Tuesday or Thursday
            $date = Carbon::now()->next(rand(0, 1) ? 'Tuesday' : 'Thursday');
            
            Escalation::create([
                'ticket_id' => $ticket->id,
                'registration_id' => null, // Using ticket flow
                'reason' => 'Kasus membutuhkan penanganan lebih lanjut karena indikasi risiko tinggi.',
                'status' => $index === 0 ? 'scheduled' : 'completed', // One scheduled, one completed
                'escalation_date' => $date->toDateString(),
                'escalation_time' => '10:00:00', // Slot 10-11
                'created_by' => $counselor->id,
            ]);
        }
    }
}
