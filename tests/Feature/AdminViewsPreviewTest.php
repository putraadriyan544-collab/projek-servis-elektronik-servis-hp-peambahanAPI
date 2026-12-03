<?php

namespace Tests\Feature;

use App\Models\Servis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminViewsPreviewTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<int, string>
     */
    private function adminRoutes(): array
    {
        $servis = Servis::factory()->create();

        return [
            '/admin/dashboard',
            '/admin/servis',
            '/admin/servis/penerimaan',
            "/admin/servis/{$servis->id}/struk-awal",
            "/admin/servis/{$servis->id}/diagnosa",
            "/admin/servis/{$servis->id}/persetujuan",
            "/admin/servis/{$servis->id}/part-tambahan",
            "/admin/servis/{$servis->id}/perbaikan-qc",
            "/admin/servis/{$servis->id}/penyerahan",
            "/admin/servis/{$servis->id}/batal",
            '/admin/akun',
            '/admin/kategori-hp',
            '/admin/stok-sparepart',
            '/admin/laporan',
            '/admin/pengaturan-persentase',
        ];
    }

    public function test_admin_can_view_all_admin_pages(): void
    {
        $admin = User::factory()->admin()->create();

        foreach ($this->adminRoutes() as $uri) {
            $this->actingAs($admin)->get($uri)->assertOk();
        }
    }

    public function test_non_admin_cannot_access_admin_pages(): void
    {
        $teknisi = User::factory()->teknisi()->create();
        $pelanggan = User::factory()->pelanggan()->create();

        foreach ($this->adminRoutes() as $uri) {
            $this->actingAs($teknisi)->get($uri)->assertForbidden();
            $this->actingAs($pelanggan)->get($uri)->assertForbidden();
        }
    }
}
