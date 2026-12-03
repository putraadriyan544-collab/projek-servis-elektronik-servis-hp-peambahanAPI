<?php

namespace Tests\Feature;

use App\Enums\TahapServis;
use App\Models\Servis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleServisListTest extends TestCase
{
    use RefreshDatabase;

    public function test_teknisi_sees_only_own_assigned_servis(): void
    {
        $teknisiA = User::factory()->teknisi()->create();
        $teknisiB = User::factory()->teknisi()->create();

        Servis::factory()->create(['kode_service' => 'SRV-TEKAAAAA', 'teknisi_id' => $teknisiA->id]);
        Servis::factory()->create(['kode_service' => 'SRV-TEKBBBBB', 'teknisi_id' => $teknisiB->id]);

        $this->actingAs($teknisiA)
            ->get(route('teknisi.dashboard'))
            ->assertOk()
            ->assertSee('SRV-TEKAAAAA')
            ->assertDontSee('SRV-TEKBBBBB');
    }

    public function test_pelanggan_sees_only_own_servis(): void
    {
        $pelangganA = User::factory()->pelanggan()->create();
        $pelangganB = User::factory()->pelanggan()->create();

        Servis::factory()->diagnosa()->create(['kode_service' => 'SRV-PELAAAAA', 'pelanggan_id' => $pelangganA->id]);
        Servis::factory()->selesai()->create(['kode_service' => 'SRV-PELBBBBB', 'pelanggan_id' => $pelangganB->id]);

        $this->actingAs($pelangganA)
            ->get(route('pelanggan.dashboard'))
            ->assertOk()
            ->assertSee('SRV-PELAAAAA')
            ->assertDontSee('SRV-PELBBBBB');
    }

    public function test_admin_servis_index_dapat_difilter_per_tab_kategori_tahap(): void
    {
        $admin = User::factory()->admin()->create();

        Servis::factory()->create(['kode_service' => 'SRV-TAB-DIAG', 'tahap' => TahapServis::Diagnosa]);
        Servis::factory()->create(['kode_service' => 'SRV-TAB-SELESAI', 'tahap' => TahapServis::Selesai]);

        // Semua tampil di tab Semua
        $this->actingAs($admin)
            ->get(route('admin.servis.index'))
            ->assertOk()
            ->assertSee('SRV-TAB-DIAG')
            ->assertSee('SRV-TAB-SELESAI');

        // Filter per tab tahap Diagnosa
        $this->actingAs($admin)
            ->get(route('admin.servis.index', ['tahap' => TahapServis::Diagnosa->value]))
            ->assertOk()
            ->assertSee('SRV-TAB-DIAG')
            ->assertDontSee('SRV-TAB-SELESAI');

        // Filter per tab tahap Selesai
        $this->actingAs($admin)
            ->get(route('admin.servis.index', ['tahap' => TahapServis::Selesai->value]))
            ->assertOk()
            ->assertSee('SRV-TAB-SELESAI')
            ->assertDontSee('SRV-TAB-DIAG');
    }

    public function test_teknisi_dashboard_dapat_difilter_per_tab_kategori_tahap(): void
    {
        $teknisiA = User::factory()->teknisi()->create();
        $teknisiB = User::factory()->teknisi()->create();

        Servis::factory()->create(['kode_service' => 'SRV-TEK-DIAG', 'teknisi_id' => $teknisiA->id, 'tahap' => TahapServis::Diagnosa]);
        Servis::factory()->create(['kode_service' => 'SRV-TEK-QC', 'teknisi_id' => $teknisiA->id, 'tahap' => TahapServis::Qc]);
        Servis::factory()->create(['kode_service' => 'SRV-TEK-LAIN', 'teknisi_id' => $teknisiB->id, 'tahap' => TahapServis::Diagnosa]);

        $this->actingAs($teknisiA)
            ->get(route('teknisi.dashboard', ['tahap' => TahapServis::Diagnosa->value]))
            ->assertOk()
            ->assertSee('SRV-TEK-DIAG')
            ->assertDontSee('SRV-TEK-QC')
            ->assertDontSee('SRV-TEK-LAIN');

        $this->actingAs($teknisiA)
            ->get(route('teknisi.dashboard', ['tahap' => TahapServis::Qc->value]))
            ->assertOk()
            ->assertSee('SRV-TEK-QC')
            ->assertDontSee('SRV-TEK-DIAG');
    }
}
