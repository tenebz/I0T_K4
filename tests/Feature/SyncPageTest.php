<?php

namespace Tests\Feature;

use App\Models\Perangkat;
use App\Models\Trial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SyncPageTest extends TestCase
{
    use RefreshDatabase;

    private array $reading = ['ph' => 7.1, 'tds' => 120, 'kekeruhan' => 1.2, 'suhu' => 26.5];

    public function test_device_is_offline_until_it_sends_data(): void
    {
        config(['kualitas_air.batas_offline_menit' => 1]);

        $this->getJson(route('api.status'))->assertOk()->assertJsonPath('perangkat.online', false);

        $this->postJson(route('api.percobaan.store'), $this->reading)->assertCreated();
        $this->getJson(route('api.status'))->assertJsonPath('perangkat.online', true);

        $this->travel(2)->minutes();
        $this->getJson(route('api.status'))->assertJsonPath('perangkat.online', false);
    }

    public function test_unnamed_readings_become_a_completed_trial(): void
    {
        $this->postJson(route('api.percobaan.store'), $this->reading);
        $this->postJson(route('api.percobaan.store'), $this->reading);
        $ids = $this->getJson(route('api.percobaan.tanpa-nama'))->assertJsonCount(2, 'percobaan')->json('percobaan.*.id');

        $response = $this->postJson(route('api.trial.define'), ['name' => 'Air Mineral', 'ids' => $ids]);

        $response->assertCreated();
        $response->assertJsonPath('trial.name', 'Air Mineral');
        $response->assertJsonPath('trial.jumlah_percobaan', 2);
        $response->assertJsonPath('trial.is_active', false);
        $response->assertJsonCount(0, 'percobaan');
        $this->assertSame([1, 2], Trial::sole()->percobaan->pluck('nomor')->all());
    }

    public function test_only_selected_readings_are_named_and_named_ones_stay_put(): void
    {
        $this->postJson(route('api.percobaan.store'), $this->reading);
        $this->postJson(route('api.percobaan.store'), $this->reading);
        $ids = $this->getJson(route('api.percobaan.tanpa-nama'))->json('percobaan.*.id');

        $this->postJson(route('api.trial.define'), ['name' => 'A', 'ids' => [$ids[0]]])->assertCreated()->assertJsonCount(1, 'percobaan');
        $this->postJson(route('api.trial.define'), ['name' => 'B', 'ids' => [$ids[0]]])->assertStatus(409);

        $this->assertDatabaseCount('trials', 1);
        $this->assertSame(1, Perangkat::utama()->percobaan()->whereNull('trial_id')->count());
    }

    public function test_a_name_and_readings_are_required(): void
    {
        $this->postJson(route('api.trial.define'), ['name' => '', 'ids' => []])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'ids']);
    }
}
