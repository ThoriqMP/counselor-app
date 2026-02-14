<?php

namespace Tests\Feature\Api;

use App\Models\AssessmentTicket;
use App\Models\Instrument;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\TicketCounselingPoint;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TicketAssessmentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_counselor_can_generate_ticket_and_guest_can_submit_assessment(): void
    {
        $counselor = User::factory()->create(['role' => 'counselor']);

        $instrument = Instrument::create([
            'name' => 'Test Instrument',
            'description' => 'Desc',
            'price' => 100000,
            'is_active' => true,
        ]);

        $q1 = Question::create([
            'content' => 'Q1',
            'type' => 'multiple_choice',
            'options' => null,
            'is_active' => true,
        ]);
        $instrument->questions()->attach($q1->id, ['question_order' => 1]);

        $opt1 = QuestionOption::create([
            'question_id' => $q1->id,
            'label' => 'A',
            'value' => 'a',
            'score' => 1,
            'option_order' => 1,
            'is_active' => true,
        ]);

        Sanctum::actingAs($counselor);

        $resp = $this->postJson('/api/tickets/generate', [
            'nama_lengkap' => 'Budi',
            'tanggal_lahir' => now()->subYears(20)->toDateString(),
            'jenis_kelamin' => 'laki_laki',
            'alamat_domisili' => 'Jakarta',
            'instrument_id' => $instrument->id,
        ]);

        $resp->assertStatus(201)
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.full_name', 'Budi')
            ->assertJsonStructure(['data' => ['access_code', 'access_token']]);

        $accessCode = $resp->json('data.access_code');

        $start = $this->getJson('/api/assessment/start/'.$accessCode);
        $start->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.ticket.access_code', $accessCode)
            ->assertJsonCount(1, 'data.questions');

        $submit = $this->postJson('/api/assessment/submit', [
            'access_code' => $accessCode,
            'answers' => [
                [
                    'question_id' => $q1->id,
                    'question_option_id' => $opt1->id,
                ],
            ],
        ]);

        $submit->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.ticket.status', 'completed')
            ->assertJsonStructure(['data' => ['interpretasi' => ['kategori', 'warna', 'persentase']]]);

        $startUlang = $this->getJson('/api/assessment/start/'.$accessCode);
        $startUlang->assertStatus(403)->assertJsonPath('status', false);
    }

    public function test_psychologist_monitoring_and_counselor_update_point(): void
    {
        $counselor = User::factory()->create(['role' => 'counselor']);
        $psychologist = User::factory()->create(['role' => 'psychologist']);

        $instrument = Instrument::create([
            'name' => 'Test Instrument',
            'description' => 'Desc',
            'price' => 100000,
            'is_active' => true,
        ]);

        $ticket = AssessmentTicket::create([
            'counselor_id' => $counselor->id,
            'instrument_id' => $instrument->id,
            'full_name' => 'Siti',
            'birth_date' => now()->subYears(22)->toDateString(),
            'address' => 'Bandung',
            'status' => 'in_progress',
            'access_code' => 'MB-2026-TEST',
            'access_token' => fake()->uuid(),
        ]);

        $point = TicketCounselingPoint::create([
            'ticket_id' => $ticket->id,
            'point_text' => 'Poin 1',
            'priority' => 'medium',
            'created_by' => $psychologist->id,
            'is_completed' => false,
        ]);

        Sanctum::actingAs($psychologist);
        $monitor = $this->getJson('/api/psychologist/monitoring');
        $monitor->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonStructure(['data' => ['items', 'pagination']]);

        Sanctum::actingAs($counselor);
        $update = $this->patchJson('/api/counseling-points/'.$point->id, [
            'is_completed' => true,
        ]);
        $update->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('data.is_completed', true);
    }

    public function test_monthly_payroll_report_endpoint(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Sanctum::actingAs($admin);

        $resp = $this->getJson('/api/payroll/monthly-report');
        $resp->assertOk()->assertJsonPath('status', true);
    }
}
