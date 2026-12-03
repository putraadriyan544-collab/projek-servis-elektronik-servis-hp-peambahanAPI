<?php

namespace Tests\Feature;

use App\Enums\TahapServis;
use App\Models\Servis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackingCepatTest extends TestCase
{
    use RefreshDatabase;

    public function test_tracking_shows_only_kode_service_and_tahap_for_valid_code(): void
    {
        $pelanggan = User::factory()->pelanggan()->create(['name' => 'Rahasia Pelanggan']);
        $teknisi = User::factory()->teknisi()->create(['name' => 'Rahasia Teknisi']);

        $servis = Servis::factory()->perbaikan()->create([
            'kode_service' => 'SRV-ABCD1234',
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisi->id,
            'keluhan' => 'Keluhan Rahasia',
        ]);

        $this->get('/tracking?kode_service=srv-abcd1234')
            ->assertOk()
            ->assertSee($servis->kode_service)
            ->assertSee(TahapServis::Perbaikan->label())
            ->assertDontSee('Rahasia Pelanggan')
            ->assertDontSee('Rahasia Teknisi')
            ->assertDontSee('Keluhan Rahasia');
    }

    public function test_tracking_shows_not_found_for_unknown_or_soft_deleted_servis(): void
    {
        $servis = Servis::factory()->diagnosa()->create(['kode_service' => 'SRV-DEL99999']);
        $servis->delete();

        $this->get('/tracking?kode_service=SRV-TIDAKADA')
            ->assertOk()
            ->assertSee('Kode service tidak ditemukan');

        $this->get('/tracking?kode_service=SRV-DEL99999')
            ->assertOk()
            ->assertSee('Kode service tidak ditemukan');
    }

    public function test_tracking_search_is_throttled_after_30_attempts(): void
    {
        for ($i = 0; $i < 30; $i++) {
            $this->get('/tracking?kode_service=SRV-00000000')->assertOk();
        }

        $this->get('/tracking?kode_service=SRV-00000000')->assertStatus(429);
    }
}
