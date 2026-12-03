<?php

namespace Tests\Feature\Servis;

use App\Enums\TahapServis;
use App\Models\PengajuanPartTambahan;
use App\Models\Servis;
use App\Models\ServisTahapLog;
use App\Models\Sparepart;
use App\Models\User;
use App\Services\DiagnosaServisService;
use DomainException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DiagnosaServisTest extends TestCase
{
    use RefreshDatabase;

    public function test_teknisi_can_submit_multi_part_diagnosa_with_private_photos_and_without_reducing_stock(): void
    {
        Storage::fake('local');

        $teknisi = User::factory()->teknisi()->create();
        $pelanggan = User::factory()->pelanggan()->create();
        $admin = User::factory()->admin()->create();
        $partA = Sparepart::factory()->create(['harga_beli' => 400000, 'harga_jual' => 500000, 'stok' => 5]);
        $partB = Sparepart::factory()->create(['harga_beli' => 50000, 'harga_jual' => 70000, 'stok' => 3]);

        $servis = Servis::factory()->diagnosa()->create([
            'teknisi_id' => $teknisi->id,
            'pelanggan_id' => $pelanggan->id,
            'persentase_jasa_snapshot' => 35,
        ]);

        // Total part = 570.000; jasa 35% = 199.500; total = 769.500
        $response = $this->actingAs($teknisi)->post(route('teknisi.servis.diagnosa.store', $servis), [
            'parts' => [
                ['sparepart_id' => $partA->id, 'jumlah' => 1],
                ['sparepart_id' => $partB->id, 'jumlah' => 1],
            ],
            'deskripsi_diagnosa' => 'Perlu ganti LCD dan fleksibel.',
            'fotos' => [
                UploadedFile::fake()->image('diag1.jpg'),
                UploadedFile::fake()->image('diag2.jpg'),
            ],
            'wajib_dp' => 1,
            'nominal_dp' => 300000,
            'ada_biaya_diagnosa' => 1,
            'biaya_diagnosa' => 50000,
            'garansi_nilai' => 30,
            'garansi_satuan' => 'hari',
        ]);

        $response->assertRedirect(route('teknisi.dashboard'));

        $servis->refresh();
        $this->assertSame(TahapServis::Persetujuan, $servis->tahap);
        $this->assertTrue($servis->wajib_dp);
        $this->assertSame(300000, $servis->nominal_dp);
        $this->assertSame(50000, $servis->biaya_diagnosa);
        $this->assertCount(2, $servis->foto_diagnosa_paths);
        $this->assertCount(2, $servis->parts);

        // Diagnosa tidak mengurangi stok
        $this->assertSame(5, $partA->fresh()->stok);
        $this->assertSame(3, $partB->fresh()->stok);

        // Foto privat hanya untuk pihak berhak
        $teknisiLain = User::factory()->teknisi()->create();
        $this->actingAs($admin)->get(route('servis.foto-diagnosa', [$servis, 0]))->assertOk();
        $this->actingAs($teknisi)->get(route('servis.foto-diagnosa', [$servis, 0]))->assertOk();
        $this->actingAs($pelanggan)->get(route('servis.foto-diagnosa', [$servis, 0]))->assertOk();
        $this->actingAs($teknisiLain)->get(route('servis.foto-diagnosa', [$servis, 0]))->assertForbidden();
    }

    public function test_diagnosa_rejects_empty_parts_and_dp_exceeding_total(): void
    {
        $teknisi = User::factory()->teknisi()->create();
        $part = Sparepart::factory()->create(['harga_jual' => 100000]);
        $servis = Servis::factory()->diagnosa()->create([
            'teknisi_id' => $teknisi->id,
            'persentase_jasa_snapshot' => 35,
        ]);

        // Tanpa part ditolak
        $this->actingAs($teknisi)
            ->post(route('teknisi.servis.diagnosa.store', $servis), [
                'parts' => [],
                'deskripsi_diagnosa' => 'Cek',
                'wajib_dp' => 0,
                'ada_biaya_diagnosa' => 0,
                'garansi_nilai' => 7,
                'garansi_satuan' => 'hari',
            ])
            ->assertSessionHasErrors('parts');

        // Total tagihan = 100.000 + 35.000 = 135.000; DP 140.000 harus ditolak
        $this->actingAs($teknisi)
            ->post(route('teknisi.servis.diagnosa.store', $servis), [
                'parts' => [['sparepart_id' => $part->id, 'jumlah' => 1]],
                'deskripsi_diagnosa' => 'Cek',
                'wajib_dp' => 1,
                'nominal_dp' => 140000,
                'ada_biaya_diagnosa' => 0,
                'garansi_nilai' => 7,
                'garansi_satuan' => 'hari',
            ])
            ->assertSessionHasErrors('nominal_dp');
    }

    public function test_admin_can_soft_delete_struk_during_first_diagnosa_with_reason(): void
    {
        $admin = User::factory()->admin()->create();
        $pelanggan = User::factory()->pelanggan()->create();
        $servis = Servis::factory()->diagnosa()->create([
            'kode_service' => 'SRV-HAPUS123',
            'pelanggan_id' => $pelanggan->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.servis.hapus-struk', $servis), [
                'alasan_hapus' => 'Pelanggan membatalkan sebelum dicek.',
            ])
            ->assertRedirect(route('admin.servis.index'));

        $this->assertSoftDeleted('servis', [
            'id' => $servis->id,
            'alasan_hapus' => 'Pelanggan membatalkan sebelum dicek.',
            'dihapus_oleh_id' => $admin->id,
        ]);
        $this->assertDatabaseHas('users', ['id' => $pelanggan->id]);

        $this->get('/tracking?kode_service=SRV-HAPUS123')
            ->assertOk()
            ->assertSee('Kode service tidak ditemukan');
    }

    public function test_soft_delete_struk_is_rejected_for_non_admin_wrong_stage_or_part_tambahan(): void
    {
        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi()->create();

        $servisPertama = Servis::factory()->diagnosa()->create(['teknisi_id' => $teknisi->id]);
        $this->actingAs($teknisi)
            ->delete(route('admin.servis.hapus-struk', $servisPertama), ['alasan_hapus' => 'Coba hapus'])
            ->assertForbidden();

        $servisPersetujuan = Servis::factory()->persetujuan()->create();
        $this->actingAs($admin)
            ->delete(route('admin.servis.hapus-struk', $servisPersetujuan), ['alasan_hapus' => 'Sudah persetujuan'])
            ->assertForbidden();

        // Kembali ke diagnosa karena part tambahan: harus ditolak oleh Policy
        $servisPartTambahan = Servis::factory()->diagnosa()->create(['sedang_part_tambahan' => true]);
        PengajuanPartTambahan::factory()->create(['servis_id' => $servisPartTambahan->id]);
        ServisTahapLog::create([
            'servis_id' => $servisPartTambahan->id,
            'dari_tahap' => TahapServis::Diagnosa,
            'ke_tahap' => TahapServis::Persetujuan,
            'user_id' => $teknisi->id,
            'created_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.servis.hapus-struk', $servisPartTambahan), ['alasan_hapus' => 'Coba hapus part tambahan'])
            ->assertForbidden();

        // Alasan kosong ditolak validasi
        $this->actingAs($admin)
            ->delete(route('admin.servis.hapus-struk', $servisPertama), ['alasan_hapus' => ''])
            ->assertSessionHasErrors('alasan_hapus');
    }

    public function test_concurrent_confirm_and_soft_delete_is_safe(): void
    {
        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi()->create();
        $part = Sparepart::factory()->create(['harga_jual' => 200000]);
        $servis = Servis::factory()->diagnosa()->create(['teknisi_id' => $teknisi->id]);

        $service = app(DiagnosaServisService::class);
        $service->konfirmasiDiagnosa($servis, [
            'parts' => [['sparepart_id' => $part->id, 'jumlah' => 1]],
            'deskripsi_diagnosa' => 'Selesai diagnosa',
            'wajib_dp' => false,
            'ada_biaya_diagnosa' => false,
            'garansi_nilai' => 30,
            'garansi_satuan' => 'hari',
        ], $teknisi);

        $this->expectException(DomainException::class);
        $service->hapusStruk($servis, $admin, 'Terlambat hapus');
    }
}
