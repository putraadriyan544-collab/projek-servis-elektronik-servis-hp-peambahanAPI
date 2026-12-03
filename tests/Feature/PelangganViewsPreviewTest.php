<?php

namespace Tests\Feature;

use App\Models\Servis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PelangganViewsPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_pelanggan_can_view_all_pelanggan_pages(): void
    {
        $pelanggan = User::factory()->pelanggan()->create();
        $servis = Servis::factory()->diagnosa()->create(['pelanggan_id' => $pelanggan->id]);

        $routes = [
            '/pelanggan/dashboard',
            "/pelanggan/servis/{$servis->id}/diagnosa",
            "/pelanggan/servis/{$servis->id}/persetujuan",
            "/pelanggan/servis/{$servis->id}/perbaikan-qc",
            "/pelanggan/servis/{$servis->id}/penyerahan",
            "/pelanggan/servis/{$servis->id}/batal",
        ];

        foreach ($routes as $uri) {
            $this->actingAs($pelanggan)->get($uri)->assertOk();
        }
    }

    public function test_non_pelanggan_cannot_access_pelanggan_pages(): void
    {
        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi()->create();
        $servis = Servis::factory()->diagnosa()->create();

        $routes = [
            '/pelanggan/dashboard',
            "/pelanggan/servis/{$servis->id}/diagnosa",
            "/pelanggan/servis/{$servis->id}/persetujuan",
            "/pelanggan/servis/{$servis->id}/perbaikan-qc",
            "/pelanggan/servis/{$servis->id}/penyerahan",
            "/pelanggan/servis/{$servis->id}/batal",
        ];

        foreach ($routes as $uri) {
            $this->actingAs($admin)->get($uri)->assertForbidden();
            $this->actingAs($teknisi)->get($uri)->assertForbidden();
        }
    }
}
