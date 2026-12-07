<?php

namespace Tests\Feature;

use App\Models\Percobaan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DhtTest extends TestCase
{
    use RefreshDatabase;

    public function test_dht_disimpan_dan_dikirim_ke_dashboard(): void
    {
        $this->postJson('/api/percobaan', ['ph' => 7.4, 'suhu' => 29.3, 'suhu_ruang' => 27.0, 'kelembapan' => 64])
            ->assertCreated()
            ->assertJsonPath('percobaan.suhu_ruang', 27)
            ->assertJsonPath('percobaan.kelembapan', 64);

        $this->assertSame(27.0, Percobaan::sole()->suhu_ruang);
    }

    public function test_tanpa_dht_tetap_diterima_sebagai_null(): void
    {
        $this->postJson('/api/percobaan', ['ph' => 7.4, 'suhu' => 29.3])
            ->assertCreated()
            ->assertJsonPath('percobaan.suhu_ruang', null)
            ->assertJsonPath('percobaan.kelembapan', null);
    }

    public function test_kelembapan_di_luar_0_100_ditolak(): void
    {
        $this->postJson('/api/percobaan', ['ph' => 7.4, 'suhu' => 29.3, 'kelembapan' => 140])
            ->assertJsonValidationErrors(['kelembapan']);
    }
}
