<?php

namespace Tests\Feature\Servis;

use App\Enums\JenisMutasiStok;
use App\Enums\StatusPembayaran;
use App\Enums\TahapServis;
use App\Models\LaporanKerusakan;
use App\Models\MutasiStok;
use App\Models\Pembayaran;
use App\Models\PengajuanPartTambahan;
use App\Models\QcRiwayat;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Models\Sparepart;
use App\Models\User;
use App\Services\KodeServiceGenerator;
use App\Services\ServisTransitionService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FondasiServisTest extends TestCase
{
    use RefreshDatabase;

    public function test_kode_service_generator_creates_unique_random_code_and_skips_soft_deleted(): void
    {
        $servis = Servis::factory()->create(['kode_service' => 'SRV-TEST1234']);
        $servis->delete();

        $generator = app(KodeServiceGenerator::class);
        $generated = $generator->generate();

        $this->assertStringStartsWith('SRV-', $generated);
        $this->assertSame(12, strlen($generated));
        $this->assertNotSame('SRV-TEST1234', $generated);
    }

    public function test_servis_relations_and_soft_delete_work_as_designed(): void
    {
        $admin = User::factory()->admin()->create();
        $sparepart = Sparepart::factory()->create(['stok' => 5]);
        $servis = Servis::factory()->diagnosa()->create(['admin_penerima_id' => $admin->id]);

        $pengajuan = PengajuanPartTambahan::factory()->create(['servis_id' => $servis->id]);
        ServisPart::factory()->create([
            'servis_id' => $servis->id,
            'pengajuan_part_tambahan_id' => $pengajuan->id,
            'sparepart_id' => $sparepart->id,
        ]);
        Pembayaran::factory()->create(['servis_id' => $servis->id, 'dicatat_oleh_id' => $admin->id]);
        LaporanKerusakan::factory()->create(['servis_id' => $servis->id, 'sparepart_id' => $sparepart->id]);
        QcRiwayat::factory()->create(['servis_id' => $servis->id]);
        MutasiStok::create([
            'sparepart_id' => $sparepart->id,
            'servis_id' => $servis->id,
            'jenis' => JenisMutasiStok::Keluar,
            'jumlah' => -1,
            'stok_sebelum' => 5,
            'stok_sesudah' => 4,
            'user_id' => $admin->id,
            'catatan' => 'Pengeluaran part servis',
            'created_at' => now(),
        ]);

        $this->assertCount(1, $servis->parts);
        $this->assertCount(1, $servis->pengajuanPartTambahans);
        $this->assertCount(1, $servis->pembayarans);
        $this->assertCount(1, $servis->laporanKerusakans);
        $this->assertCount(1, $servis->qcRiwayats);
        $this->assertCount(1, $servis->mutasiStoks);

        $servis->update([
            'alasan_hapus' => 'Salah input unit',
            'dihapus_oleh_id' => $admin->id,
        ]);
        $servis->delete();

        $this->assertSoftDeleted('servis', ['id' => $servis->id]);
    }

    public function test_transition_service_enforces_allowed_transitions_and_logs_history(): void
    {
        $teknisi = User::factory()->teknisi()->create();
        $servis = Servis::factory()->diagnosa()->create(['teknisi_id' => $teknisi->id]);
        $service = app(ServisTransitionService::class);

        $updated = $service->transition($servis, TahapServis::Persetujuan, $teknisi, 'Diagnosa selesai');
        $this->assertSame(TahapServis::Persetujuan, $updated->tahap);
        $this->assertDatabaseHas('servis_tahap_logs', [
            'servis_id' => $servis->id,
            'dari_tahap' => TahapServis::Diagnosa->value,
            'ke_tahap' => TahapServis::Persetujuan->value,
            'user_id' => $teknisi->id,
        ]);

        $this->expectException(DomainException::class);
        $service->transition($updated, TahapServis::Selesai, $teknisi);
    }

    public function test_servis_policy_enforces_role_ownership_and_stage_rules(): void
    {
        $admin = User::factory()->admin()->create();
        $teknisiPemilik = User::factory()->teknisi()->create();
        $teknisiLain = User::factory()->teknisi()->create();
        $pelangganPemilik = User::factory()->pelanggan()->create();
        $pelangganLain = User::factory()->pelanggan()->create();

        $servisDiagnosa = Servis::factory()->diagnosa()->create([
            'teknisi_id' => $teknisiPemilik->id,
            'pelanggan_id' => $pelangganPemilik->id,
        ]);

        $this->assertTrue($admin->can('view', $servisDiagnosa));
        $this->assertTrue($teknisiPemilik->can('view', $servisDiagnosa));
        $this->assertFalse($teknisiLain->can('view', $servisDiagnosa));
        $this->assertTrue($pelangganPemilik->can('view', $servisDiagnosa));
        $this->assertFalse($pelangganLain->can('view', $servisDiagnosa));

        $this->assertTrue($admin->can('softDeleteStruk', $servisDiagnosa));
        $this->assertFalse($teknisiPemilik->can('softDeleteStruk', $servisDiagnosa));
        $this->assertTrue($teknisiPemilik->can('diagnosa', $servisDiagnosa));
        $this->assertFalse($teknisiLain->can('diagnosa', $servisDiagnosa));

        $servisPersetujuanDp = Servis::factory()->persetujuan()->create([
            'pelanggan_id' => $pelangganPemilik->id,
            'status_pembayaran' => StatusPembayaran::Dp,
        ]);

        $this->assertFalse($admin->can('softDeleteStruk', $servisPersetujuanDp));
        $this->assertTrue($pelangganPemilik->can('keputusanPelanggan', $servisPersetujuanDp));
        $this->assertFalse($pelangganPemilik->can('batalPelanggan', $servisPersetujuanDp));
    }
}
