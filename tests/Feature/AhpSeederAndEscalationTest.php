<?php

namespace Tests\Feature;

use App\Models\AssessmentTicket;
use App\Models\Instrument;
use App\Models\Schedule;
use App\Models\User;
use Database\Seeders\InstrumentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AhpSeederAndEscalationTest extends TestCase
{
    use RefreshDatabase;

    public function test_instrument_seeder_menghasilkan_minimal_tiga_instrumen_dan_lima_soal_per_instrumen(): void
    {
        $this->seed(InstrumentSeeder::class);

        $instrumen = Instrument::withCount('questions')->get();
        $this->assertGreaterThanOrEqual(3, $instrumen->count());

        foreach ($instrumen as $i) {
            $this->assertGreaterThanOrEqual(5, (int) $i->questions_count);
        }
    }

    public function test_konselor_bisa_oper_tiket_ke_psikolog_dengan_jadwal_valid(): void
    {
        $konselor = User::factory()->create(['role' => 'counselor']);
        $psikolog = User::factory()->create(['role' => 'psychologist']);

        $instrumen = Instrument::create([
            'name' => 'Instrumen Uji',
            'description' => 'Desc',
            'price' => 100000,
            'is_active' => true,
        ]);

        $tiket = AssessmentTicket::create([
            'counselor_id' => $konselor->id,
            'instrument_id' => $instrumen->id,
            'full_name' => 'Uji',
            'birth_date' => now()->subYears(20)->toDateString(),
            'address' => 'Alamat',
            'status' => 'completed',
            'access_code' => 'MB-2026-AAAA',
            'access_token' => fake()->uuid(),
        ]);

        $tanggalSelasa = Carbon::now()->next('Tuesday')->toDateString();

        $jadwal = Schedule::create([
            'psychologist_id' => $psikolog->id,
            'schedule_date' => $tanggalSelasa,
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'is_booked' => false,
            'booked_by' => null,
        ]);

        $resp = $this->actingAs($konselor)->post(route('counselor.escalations.ticket.store', $tiket->id), [
            'reason' => 'Perlu intervensi lanjutan.',
            'schedule_id' => $jadwal->id,
        ]);

        $resp->assertRedirect(route('counselor.checklist.index'));

        $this->assertDatabaseHas('escalations', [
            'ticket_id' => $tiket->id,
            'schedule_id' => $jadwal->id,
            'status' => 'scheduled',
        ]);

        $tiket->refresh();
        $this->assertSame('completed', $tiket->status);

        $jadwal->refresh();
        $this->assertTrue((bool) $jadwal->is_booked);
        $this->assertSame($konselor->id, $jadwal->booked_by);
    }
}
