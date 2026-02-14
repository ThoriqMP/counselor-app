<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\PsychologistAvailability;
use Illuminate\Support\Facades\Hash;

class PsychologistAvailabilitySeeder extends Seeder
{
    public function run()
    {
        $psychologist = User::where('role', 'psychologist')->first();
        
        if (!$psychologist) {
            $psychologist = User::create([
                'name' => 'Dr. Psikolog Utama',
                'email' => 'psychologist@example.com',
                'password' => Hash::make('password'),
                'role' => 'psychologist',
                'is_active' => true,
            ]);
        }

        // Clear existing
        PsychologistAvailability::where('psychologist_id', $psychologist->id)->delete();

        $days = ['tue', 'wed', 'thu'];
        foreach ($days as $day) {
            PsychologistAvailability::create([
                'psychologist_id' => $psychologist->id,
                'day_of_week' => $day,
                'start_time' => '10:00:00',
                'end_time' => '16:00:00',
                'slot_duration' => 60,
                'is_active' => true,
            ]);
        }
    }
}
