<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mindbridge.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'psychologist@mindbridge.com'],
            [
                'name' => 'Dr. Psychologist',
                'password' => Hash::make('password'),
                'role' => 'psychologist',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'counselor@mindbridge.com'],
            [
                'name' => 'Trainee Counselor',
                'password' => Hash::make('password'),
                'role' => 'counselor',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@mindbridge.com'],
            [
                'name' => 'Patient User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'is_active' => true,
            ]
        );

        $this->call(InstrumentSeeder::class);
        $this->call(PsychologistAvailabilitySeeder::class);
        $this->call(AssessmentSeeder::class);
        $this->call(EscalationSeeder::class);
    }
}
