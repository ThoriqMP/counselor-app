<?php

namespace Database\Seeders;

use App\Models\AssessmentTicket;
use App\Models\Instrument;
use App\Models\Question;
use App\Models\TicketAnswer;
use App\Models\TicketCounselingPoint;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AssessmentSeeder extends Seeder
{
    public function run(): void
    {
        $counselor = User::where('role', 'counselor')->first();
        if (!$counselor) {
            return;
        }

        $instruments = Instrument::all();

        if ($instruments->isEmpty()) {
            return;
        }

        // Create 3 Pending Tickets
        foreach (range(1, 3) as $i) {
            AssessmentTicket::create([
                'access_code' => strtoupper(Str::random(6)),
                'access_token' => Str::random(32),
                'full_name' => 'Peserta Pending ' . $i,
                'birth_date' => Carbon::now()->subYears(rand(15, 20)),
                'jenis_kelamin' => rand(0, 1) ? 'L' : 'P',
                'address' => 'Jl. Contoh No. ' . rand(1, 100),
                'instrument_id' => $instruments->random()->id,
                'counselor_id' => $counselor->id,
                'status' => 'pending',
                'max_score' => 100, // Placeholder
            ]);
        }

        // Create 2 In Progress Tickets
        foreach (range(1, 2) as $i) {
            $ticket = AssessmentTicket::create([
                'access_code' => strtoupper(Str::random(6)),
                'access_token' => Str::random(32),
                'full_name' => 'Peserta Progress ' . $i,
                'birth_date' => Carbon::now()->subYears(rand(15, 20)),
                'jenis_kelamin' => rand(0, 1) ? 'L' : 'P',
                'address' => 'Jl. Contoh No. ' . rand(1, 100),
                'instrument_id' => $instruments->random()->id,
                'counselor_id' => $counselor->id,
                'status' => 'in_progress',
                'started_at' => Carbon::now()->subMinutes(rand(10, 30)),
                'max_score' => 100, // Placeholder
            ]);

            // Add some answers
            $questions = $ticket->instrument->questions()->take(3)->get();
            foreach ($questions as $q) {
                $option = $q->choices->random();
                TicketAnswer::create([
                    'ticket_id' => $ticket->id,
                    'question_id' => $q->id,
                    'question_option_id' => $option->id,
                    'numeric_score' => $option->score,
                ]);
            }
        }

        // Create 5 Completed Tickets
        foreach (range(1, 5) as $i) {
            $instrument = $instruments->random();
            $maxScore = 0;
            // Calculate max score approximate
            foreach ($instrument->questions as $q) {
                 $max = $q->choices->max('score');
                 $bobot = $q->bobot ?? 1;
                 $maxScore += ($max * $bobot); 
            }
            // Simplify max score for seeding if needed, but let's try to be close.
            // Actually, max_score in DB is integer, so let's just use sum of max options * 1 (ignoring weights for simplicity or assume weights handled in service)
            // Or better, let's just put a realistic number.

            $ticket = AssessmentTicket::create([
                'access_code' => strtoupper(Str::random(6)),
                'access_token' => Str::random(32),
                'full_name' => 'Peserta Selesai ' . $i,
                'birth_date' => Carbon::now()->subYears(rand(15, 20)),
                'jenis_kelamin' => rand(0, 1) ? 'L' : 'P',
                'address' => 'Jl. Contoh No. ' . rand(1, 100),
                'instrument_id' => $instrument->id,
                'counselor_id' => $counselor->id,
                'status' => 'completed',
                'started_at' => Carbon::now()->subDays(rand(1, 5)),
                'completed_at' => Carbon::now()->subDays(rand(1, 5))->addMinutes(30),
                'max_score' => 100, // Just dummy
                'total_score' => rand(40, 90), // Just dummy
                'pdf_path' => 'assessment-results/dummy.pdf', // Placeholder
                'summary_data' => [
                    'instrumen' => $instrument->name,
                    'kategori' => rand(0, 1) ? 'Tinggi' : 'Rendah',
                    'warna' => rand(0, 1) ? 'merah' : 'hijau',
                    'ringkasan' => 'Hasil dummy dari seeder.',
                    'persentase' => 0.75,
                ],
            ]);

            // Create Full Answers
            foreach ($instrument->questions as $q) {
                $option = $q->choices->random();
                TicketAnswer::create([
                    'ticket_id' => $ticket->id,
                    'question_id' => $q->id,
                    'question_option_id' => $option->id,
                    'numeric_score' => $option->score,
                ]);
            }

            // Create Counseling Points
            $points = [
                'Verifikasi Identitas',
                'Eksplorasi Masalah',
                'Diskusi Hasil Asesmen',
                'Rencana Tindak Lanjut',
            ];

            foreach ($points as $p) {
                TicketCounselingPoint::create([
                    'ticket_id' => $ticket->id,
                    'point_text' => $p,
                    'is_completed' => (bool)rand(0, 1),
                    'created_by' => $counselor->id,
                ]);
            }
        }
    }
}
