<?php

namespace Tests\Feature;

use App\Models\Servis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeknisiViewsPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_teknisi_can_view_all_teknisi_pages(): void
    {
        $teknisi = User::factory()->teknisi()->create();
        $servis = Servis::factory()->diagnosa()->create(['teknisi_id' => $teknisi->id]);

        $routes = [
            '/teknisi/dashboard',
            "/teknisi/servis/{$servis->id}/diagnosa",
            "/teknisi/servis/{$servis->id}/persetujuan",
            "/teknisi/servis/{$servis->id}/perbaikan",
            "/teknisi/servis/{$servis->id}/qc-penyerahan",
            '/teknisi/laporan',
        ];

        foreach ($routes as $uri) {
            $this->actingAs($teknisi)->get($uri)->assertOk();
        }
    }

    public function test_non_teknisi_cannot_access_teknisi_pages(): void
    {
        $admin = User::factory()->admin()->create();
        $pelanggan = User::factory()->pelanggan()->create();
        $servis = Servis::factory()->diagnosa()->create();

        $routes = [
            '/teknisi/dashboard',
            "/teknisi/servis/{$servis->id}/diagnosa",
            "/teknisi/servis/{$servis->id}/persetujuan",
            "/teknisi/servis/{$servis->id}/perbaikan",
            "/teknisi/servis/{$servis->id}/qc-penyerahan",
            '/teknisi/laporan',
        ];

        foreach ($routes as $uri) {
            $this->actingAs($admin)->get($uri)->assertForbidden();
            $this->actingAs($pelanggan)->get($uri)->assertForbidden();
        }
    }
}
