<?php

namespace Tests\Feature\Servis;

use App\Enums\HasilQc;
use App\Enums\JenisPembayaran;
use App\Enums\LabelKerusakan;
use App\Enums\MetodePembayaran;
use App\Enums\StatusKeputusan;
use App\Enums\StatusPembayaran;
use App\Enums\StatusStokPart;
use App\Enums\TahapServis;
use App\Models\LaporanKerusakan;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Models\Sparepart;
use App\Models\User;
use App\Services\KomisiServisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QcPenyerahanTest extends TestCase
{
    use RefreshDatabase;

    private function createQcServis(
        User $teknisi,
        User $pelanggan,
        User $admin,
        int $hargaJual = 300001,
        int $persenJasa = 35,
        int $dp = 100000,
    ): Servis {
        $sparepart = Sparepart::factory()->create([
            'nama' => 'LCD OLED',
            'harga_beli' => 150000,
            'harga_jual' => $hargaJual,
            'stok' => 5,
        ]);

        $servis = Servis::factory()->create([
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisi->id,
            'admin_penerima_id' => $admin->id,
            'tahap' => TahapServis::Qc,
            'keputusan_admin' => StatusKeputusan::Setuju,
            'keputusan_pelanggan' => StatusKeputusan::Setuju,
            'persentase_jasa_snapshot' => $persenJasa,
            'wajib_dp' => $dp > 0,
            'nominal_dp' => $dp,
            'status_pembayaran' => $dp > 0 ? StatusPembayaran::Dp : StatusPembayaran::BelumDibayar,
            'garansi_nilai' => 30,
            'garansi_satuan' => 'hari',
        ]);

        ServisPart::query()->create([
            'servis_id' => $servis->id,
            'sparepart_id' => $sparepart->id,
            'nama_part_snapshot' => $sparepart->nama,
            'harga_beli_snapshot' => $sparepart->harga_beli,
            'harga_jual_snapshot' => $sparepart->harga_jual,
            'jumlah' => 1,
            'is_tambahan' => false,
            'status_persetujuan' => 'disetujui',
            'status_stok' => StatusStokPart::SudahDikeluarkan,
        ]);

        if ($dp > 0) {
            $servis->pembayarans()->create([
                'jenis' => JenisPembayaran::Dp,
                'nominal' => $dp,
                'metode' => MetodePembayaran::Tunai,
                'dicatat_oleh_id' => $admin->id,
                'dibayar_at' => now(),
            ]);
        }

        return $servis;
    }

    public function test_qc_hanya_teknisi_sama_gagal_wajib_catatan_dan_kembali_ke_perbaikan(): void
    {
        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi()->create();
        $teknisiLain = User::factory()->teknisi()->create();
        $pelanggan = User::factory()->pelanggan()->create();

        $servis = $this->createQcServis($teknisi, $pelanggan, $admin);

        // Teknisi lain ditolak 403
        $this->actingAs($teknisiLain)
            ->post(route('teknisi.servis.qc.store', $servis), [
                'hasil' => 'lolos',
            ])
            ->assertForbidden();

        // Gagal tanpa catatan ditolak validasi
        $this->actingAs($teknisi)
            ->post(route('teknisi.servis.qc.store', $servis), [
                'hasil' => 'gagal',
                'catatan' => '',
            ])
            ->assertSessionHasErrors('catatan');

        // Gagal dengan catatan -> kembali ke Perbaikan + tercatat di qc_riwayats
        $this->actingAs($teknisi)
            ->post(route('teknisi.servis.qc.store', $servis), [
                'hasil' => 'gagal',
                'catatan' => 'Touchscreen masih kurang responsif di sudut kanan.',
            ])
            ->assertRedirect(route('teknisi.servis.perbaikan', $servis));

        $this->assertSame(TahapServis::Perbaikan, $servis->fresh()->tahap);
        $this->assertDatabaseHas('qc_riwayats', [
            'servis_id' => $servis->id,
            'teknisi_id' => $teknisi->id,
            'hasil' => HasilQc::Gagal->value,
            'catatan' => 'Touchscreen masih kurang responsif di sudut kanan.',
        ]);
    }

    public function test_lolos_qc_penyerahan_pelunasan_selesai_garansi_dan_penguncian(): void
    {
        // Pastikan titik integrasi KomisiServisService dipanggil saat Selesai
        $this->spy(KomisiServisService::class, function ($mock) {
            $mock->shouldReceive('hitungDanBekukan')
                ->once()
                ->andReturnUsing(function (Servis $s): void {
                    $s->keuangan_dibekukan_at = now();
                });
        });

        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi()->create();
        $pelanggan = User::factory()->pelanggan()->create();

        // 300.001 * 35% = 105.000,35 -> pembulatan 0.5 ke atas = 105.000
        // 300.000 * 35% = 105.000; pakai 100.001 * 35% = 35.000,35; coba 100.010 * 35% = 35.003,5 -> 35.004!
        $servis = $this->createQcServis(
            $teknisi,
            $pelanggan,
            $admin,
            hargaJual: 100010,
            persenJasa: 35,
            dp: 50000,
        );

        // Tambahkan 1 laporan kerusakan agar bisa cek penguncian label setelah Selesai
        $laporan = LaporanKerusakan::query()->create([
            'servis_id' => $servis->id,
            'sparepart_id' => $servis->parts()->first()->sparepart_id,
            'teknisi_id' => $teknisi->id,
            'jumlah' => 1,
            'harga_beli_snapshot' => 50000,
            'total_kerugian_modal' => 50000,
            'kronologi' => 'Test kerusakan',
            'foto_path' => 'servis/kerusakan/dummy.jpg',
            'label' => LabelKerusakan::KR,
            'persen_teknisi_snapshot' => 20,
            'persen_layanan_snapshot' => 80,
            'nominal_teknisi' => 10000,
            'nominal_layanan' => 40000,
            'status_penggantian' => StatusStokPart::SudahDikeluarkan,
        ]);

        // Lolos QC -> masuk Penyerahan Unit
        $this->actingAs($teknisi)
            ->post(route('teknisi.servis.qc.store', $servis), [
                'hasil' => 'lolos',
                'catatan' => 'Semua fungsi normal.',
            ])
            ->assertRedirect(route('teknisi.servis.qc-penyerahan', $servis));

        $servis->refresh();
        $this->assertSame(TahapServis::Penyerahan, $servis->tahap);
        $this->assertSame(100010, $servis->total_part_jual);
        $this->assertSame(35004, $servis->biaya_jasa);
        $this->assertSame(135014, $servis->total_tagihan);

        // Teknisi tidak bisa mengubah tahap lagi saat Penyerahan
        $this->actingAs($teknisi)
            ->post(route('teknisi.servis.qc.store', $servis), ['hasil' => 'gagal', 'catatan' => 'Coba ubah'])
            ->assertForbidden();

        // Admin tidak bisa cetak struk selesai sebelum tahap Selesai & Lunas
        $this->actingAs($admin)
            ->get(route('admin.servis.struk-selesai', $servis))
            ->assertForbidden();

        // Admin tidak bisa Selesai sebelum Lunas
        $this->actingAs($admin)
            ->post(route('admin.servis.penyerahan.selesai', $servis))
            ->assertSessionHasErrors('selesai');
        $this->assertSame(TahapServis::Penyerahan, $servis->fresh()->tahap);

        // Pelanggan melihat sisa bayar = 135.014 - 50.000 = 85.014
        $this->actingAs($pelanggan)
            ->get(route('pelanggan.servis.penyerahan', $servis))
            ->assertOk()
            ->assertSee('135.014')
            ->assertSee('85.014');

        // Pelunasan dengan nominal salah ditolak
        $this->actingAs($admin)
            ->post(route('admin.servis.penyerahan.pelunasan', $servis), [
                'nominal' => 50000,
                'metode' => MetodePembayaran::Qris->value,
            ])
            ->assertSessionHasErrors('pelunasan');

        // Pelunasan sesuai sisa bayar (85.014) -> Lunas
        $this->actingAs($admin)
            ->post(route('admin.servis.penyerahan.pelunasan', $servis), [
                'nominal' => 85014,
                'metode' => MetodePembayaran::Qris->value,
            ])
            ->assertRedirect(route('admin.servis.penyerahan', $servis));

        $servis->refresh();
        $this->assertSame(StatusPembayaran::Lunas, $servis->status_pembayaran);
        $this->assertDatabaseHas('pembayarans', [
            'servis_id' => $servis->id,
            'jenis' => JenisPembayaran::Pelunasan->value,
            'nominal' => 85014,
            'metode' => MetodePembayaran::Qris->value,
        ]);

        // Selesaikan Servis -> tahap Selesai, garansi_mulai_at & keuangan_dibekukan_at terisi
        $this->actingAs($admin)
            ->post(route('admin.servis.penyerahan.selesai', $servis))
            ->assertRedirect(route('admin.servis.penyerahan', $servis));

        $servis->refresh();
        $this->assertSame(TahapServis::Selesai, $servis->tahap);
        $this->assertNotNull($servis->garansi_mulai_at);
        $this->assertNotNull($servis->keuangan_dibekukan_at);

        // Setelah Selesai & Lunas, Admin dapat mengakses tombol & halaman cetak struk selesai
        $this->actingAs($admin)
            ->get(route('admin.servis.penyerahan', $servis))
            ->assertOk()
            ->assertSee('Cetak Struk Lunas');

        $this->actingAs($admin)
            ->get(route('admin.servis.index'))
            ->assertOk()
            ->assertSee('Cetak Struk');

        $this->actingAs($admin)
            ->get(route('admin.servis.struk-selesai', $servis))
            ->assertOk()
            ->assertSee('STRUK PEMBAYARAN')
            ->assertSee($servis->kode_service)
            ->assertSee('135.014')
            ->assertSee('LUNAS')
            ->assertSee('Masa Garansi');

        // Non-admin ditolak mengakses struk selesai admin
        $this->actingAs($pelanggan)
            ->get(route('admin.servis.struk-selesai', $servis))
            ->assertForbidden();
        $this->actingAs($teknisi)
            ->get(route('admin.servis.struk-selesai', $servis))
            ->assertForbidden();

        // Setelah Selesai, label kerusakan terkunci (tidak bisa diubah Admin)
        $this->actingAs($admin)
            ->post(route('admin.servis.kerusakan.label', [$servis, $laporan]), [
                'label' => LabelKerusakan::KB->value,
            ]);
        $this->assertSame(LabelKerusakan::KR, $laporan->fresh()->label);
    }
}
