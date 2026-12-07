<?php

namespace Tests\Feature;

use App\Models\Percobaan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SensorOpsionalTest extends TestCase
{
    use RefreshDatabase;

    public function test_pembacaan_tanpa_tds_dan_kekeruhan_disimpan_sebagai_null(): void
    {
        $this->postJson('/api/percobaan', ['ph' => 7.4, 'suhu' => 29.3])
            ->assertCreated()
            ->assertJsonPath('percobaan.tds', null)
            ->assertJsonPath('percobaan.kekeruhan', null);

        $this->assertNull(Percobaan::sole()->tds);
    }

    public function test_rata_rata_trial_tidak_mengubah_null_menjadi_nol(): void
    {
        $this->postJson('/api/trial/start', ['name' => 'Air Keran'])->assertSuccessful();
        $this->postJson('/api/percobaan', ['ph' => 7.0, 'suhu' => 28])->assertCreated();
        $this->postJson('/api/percobaan', ['ph' => 7.4, 'suhu' => 30])->assertCreated();
        $this->postJson('/api/trial/end')->assertSuccessful();

        $rata = $this->getJson('/api/trial/history')->assertOk()->json('trials.0.rata_rata');

        $this->assertSame([7.2, null, null], [$rata['ph'], $rata['tds'], $rata['kekeruhan']]);
    }

    public function test_ph_dan_suhu_tetap_wajib(): void
    {
        $this->postJson('/api/percobaan', ['tds' => 100])->assertJsonValidationErrors(['ph', 'suhu']);
    }
}
