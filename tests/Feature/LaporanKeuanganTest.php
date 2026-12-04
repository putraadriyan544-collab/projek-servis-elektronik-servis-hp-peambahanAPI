<?php

namespace Tests\Feature;

use App\Enums\LabelKerusakan;
use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\StatusStokPart;
use App\Enums\TahapServis;
use App\Models\LaporanKerusakan;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanKeuanganTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dan_teknisi_melihat_laporan_sesuai_hak_akses(): void
    {
        $admin = User::factory()->admin()->create();
        $teknisiA = User::factory()->teknisi()->create(['name' => 'Teknisi Satu', 'sisa_potongan' => 15000]);
        $teknisiB = User::factory()->teknisi()->create(['name' => 'Teknisi Dua']);
        $pelanggan = User::factory()->pelanggan()->create();
        $sparepartA = Sparepart::factory()->create(['nama' => 'Flexibel A', 'harga_beli' => 40000, 'harga_jual' => 80000]);
        $sparepartB = Sparepart::factory()->create(['nama' => 'Flexibel B', 'harga_beli' => 50000, 'harga_jual' => 90000]);

        $servisA = Servis::factory()->create([
            'kode_service' => 'SRV-LAP-A',
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisiA->id,
            'tahap' => TahapServis::Selesai,
            'status_pembayaran' => StatusPembayaran::Lunas,
            'total_part_jual' => 80000,
            'total_part_modal' => 40000,
            'biaya_jasa' => 28000,
            'total_tagihan' => 108000,
            'komisi_teknisi_bruto' => 21000,
            'tanggungan_kerusakan_teknisi' => 0,
            'potongan_sisa_lama' => 0,
            'komisi_teknisi_diterima' => 21000,
            'sisa_potongan_baru' => 0,
            'tanggungan_kerusakan_layanan' => 0,
            'hasil_layanan' => 47000,
            'keuangan_dibekukan_at' => now(),
        ]);

        $servisB = Servis::factory()->create([
            'kode_service' => 'SRV-LAP-B',
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisiB->id,
            'tahap' => TahapServis::Selesai,
            'status_pembayaran' => StatusPembayaran::Lunas,
            'komisi_teknisi_bruto' => 30000,
            'komisi_teknisi_diterima' => 30000,
            'hasil_layanan' => 10000,
            'keuangan_dibekukan_at' => now(),
        ]);

        Servis::factory()->create([
            'kode_service' => 'SRV-BTL-01',
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisiA->id,
            'tahap' => TahapServis::Batal,
            'dibatalkan_oleh' => 'pelanggan',
            'alasan_batal' => 'Harga terlalu mahal',
            'ada_biaya_diagnosa' => true,
            'biaya_diagnosa' => 50000,
            'status_pembayaran' => StatusPembayaran::Lunas,
            'komisi_teknisi_bruto' => 37500,
            'komisi_teknisi_diterima' => 37500,
            'hasil_layanan' => 12500,
            'keuangan_dibekukan_at' => now(),
        ]);

        LaporanKerusakan::query()->create([
            'servis_id' => $servisA->id,
            'sparepart_id' => $sparepartA->id,
            'teknisi_id' => $teknisiA->id,
            'jumlah' => 1,
            'harga_beli_snapshot' => 40000,
            'total_kerugian_modal' => 40000,
            'kronologi' => 'Sobek A',
            'foto_path' => 'servis/kerusakan/a.jpg',
            'label' => LabelKerusakan::KK,
            'persen_teknisi_snapshot' => 0,
            'persen_layanan_snapshot' => 100,
            'nominal_teknisi' => 0,
            'nominal_layanan' => 40000,
            'status_penggantian' => StatusStokPart::SudahDikeluarkan,
        ]);

        LaporanKerusakan::query()->create([
            'servis_id' => $servisB->id,
            'sparepart_id' => $sparepartB->id,
            'teknisi_id' => $teknisiB->id,
            'jumlah' => 1,
            'harga_beli_snapshot' => 50000,
            'total_kerugian_modal' => 50000,
            'kronologi' => 'Sobek B',
            'foto_path' => 'servis/kerusakan/b.jpg',
            'label' => LabelKerusakan::KR,
            'persen_teknisi_snapshot' => 20,
            'persen_layanan_snapshot' => 80,
            'nominal_teknisi' => 10000,
            'nominal_layanan' => 40000,
            'status_penggantian' => StatusStokPart::SudahDikeluarkan,
        ]);

        // Admin melihat semua
        $this->actingAs($admin)
            ->get(route('admin.laporan.index'))
            ->assertOk()
            ->assertSee('SRV-LAP-A')
            ->assertSee('SRV-LAP-B')
            ->assertSee('SRV-BTL-01')
            ->assertSee('Flexibel A')
            ->assertSee('Flexibel B');

        // Teknisi A hanya melihat data dan kerusakan miliknya sendiri
        $this->actingAs($teknisiA)
            ->get(route('teknisi.laporan.index'))
            ->assertOk()
            ->assertSee('SRV-LAP-A')
            ->assertSee('SRV-BTL-01')
            ->assertSee('Flexibel A')
            ->assertDontSee('SRV-LAP-B')
            ->assertDontSee('Flexibel B');
    }

    public function test_backfill_komisi_menangani_servis_selesai_lama_dan_pelunasan_diagnosa(): void
    {
        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi()->create(['sisa_potongan' => 0]);
        $pelanggan = User::factory()->pelanggan()->create();
        $sparepart = Sparepart::factory()->create(['harga_beli' => 100000, 'harga_jual' => 200000]);

        // Servis selesai sebelum Tahap 12 (keuangan_dibekukan_at mungkin sudah terisi, komisi masih null)
        $servisLama = Servis::factory()->create([
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisi->id,
            'tahap' => TahapServis::Selesai,
            'status_pembayaran' => StatusPembayaran::Lunas,
            'persentase_jasa_snapshot' => 35,
            'komisi_teknisi_snapshot' => 75,
            'komisi_layanan_snapshot' => 25,
            'keuangan_dibekukan_at' => now()->subDay(),
        ]);

        ServisPart::query()->create([
            'servis_id' => $servisLama->id,
            'sparepart_id' => $sparepart->id,
            'nama_part_snapshot' => $sparepart->nama,
            'harga_beli_snapshot' => 100000,
            'harga_jual_snapshot' => 200000,
            'jumlah' => 1,
            'is_tambahan' => false,
            'status_persetujuan' => 'disetujui',
            'status_stok' => StatusStokPart::SudahDikeluarkan,
        ]);

        $this->artisan('servis:backfill-komisi')->assertExitCode(0);

        $servisLama->refresh();
        $this->assertSame(70000, $servisLama->biaya_jasa);
        $this->assertSame(52500, $servisLama->komisi_teknisi_diterima);
        $this->assertSame(117500, $servisLama->hasil_layanan);

        // Pelunasan biaya diagnosa pada batal pelanggan langsung mencatat pembagian komisi
        $servisBatal = Servis::factory()->create([
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisi->id,
            'tahap' => TahapServis::Batal,
            'dibatalkan_oleh' => 'pelanggan',
            'ada_biaya_diagnosa' => true,
            'biaya_diagnosa' => 40000,
            'status_pembayaran' => StatusPembayaran::BelumDibayar,
            'komisi_teknisi_snapshot' => 75,
            'komisi_layanan_snapshot' => 25,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.servis.batal.bayar-diagnosa', $servisBatal), [
                'metode' => MetodePembayaran::Tunai->value,
            ])
            ->assertRedirect();

        $servisBatal->refresh();
        $this->assertSame(StatusPembayaran::Lunas, $servisBatal->status_pembayaran);
        $this->assertSame(30000, $servisBatal->komisi_teknisi_diterima);
        $this->assertSame(10000, $servisBatal->hasil_layanan);
        $this->assertNotNull($servisBatal->keuangan_dibekukan_at);
    }

    public function test_admin_dapat_cetak_laporan_pendapatan_servis_selesai_dibekukan_sesuai_rentang_waktu(): void
    {
        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi()->create(['name' => 'Teknisi Cetak']);
        $pelanggan = User::factory()->pelanggan()->create(['name' => 'Pelanggan Cetak']);

        // 1. Servis selesai & dibekukan dalam rentang waktu -> HARUS TAMPIL
        $servisMasuk = Servis::factory()->selesai()->create([
            'kode_service' => 'SRV-CETAK-01',
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisi->id,
            'hasil_layanan' => 175000,
            'komisi_teknisi_diterima' => 90000,
            'tanggungan_kerusakan_teknisi' => 15000,
            'tanggungan_kerusakan_layanan' => 25000,
            'keuangan_dibekukan_at' => '2026-12-03 14:30:00',
        ]);

        $partPerbaikan = Sparepart::factory()->create(['nama' => 'LCD OLED Cetak']);
        $partRusak = Sparepart::factory()->create(['nama' => 'Fleksibel Cetak']);

        ServisPart::factory()->create([
            'servis_id' => $servisMasuk->id,
            'sparepart_id' => $partPerbaikan->id,
            'nama_part_snapshot' => 'LCD OLED Cetak',
            'jumlah' => 1,
            'status_persetujuan' => 'disetujui',
            'status_stok' => StatusStokPart::SudahDikeluarkan,
        ]);

        LaporanKerusakan::query()->create([
            'servis_id' => $servisMasuk->id,
            'sparepart_id' => $partRusak->id,
            'teknisi_id' => $teknisi->id,
            'jumlah' => 1,
            'harga_beli_snapshot' => 40000,
            'total_kerugian_modal' => 40000,
            'kronologi' => 'Sobek saat pasang',
            'foto_path' => 'servis/kerusakan/cetak.jpg',
            'label' => LabelKerusakan::KR,
            'persen_teknisi_snapshot' => 20,
            'persen_layanan_snapshot' => 80,
            'nominal_teknisi' => 8000,
            'nominal_layanan' => 32000,
            'status_penggantian' => StatusStokPart::SudahDikeluarkan,
        ]);

        // 2. Servis selesai & dibekukan di luar rentang waktu -> TIDAK TAMPIL
        Servis::factory()->selesai()->create([
            'kode_service' => 'SRV-CETAK-LUAR',
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisi->id,
            'hasil_layanan' => 500000,
            'keuangan_dibekukan_at' => '2026-11-20 10:00:00',
        ]);

        // 3. Servis batal dibekukan (misal biaya diagnosa lunas) -> TAMPIL agar sesuai Hasil Layanan Bersih
        Servis::factory()->create([
            'kode_service' => 'SRV-CETAK-BATAL',
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisi->id,
            'tahap' => TahapServis::Batal,
            'dibatalkan_oleh' => 'pelanggan',
            'ada_biaya_diagnosa' => true,
            'biaya_diagnosa' => 20000,
            'status_pembayaran' => StatusPembayaran::Lunas,
            'hasil_layanan' => 20000,
            'keuangan_dibekukan_at' => '2026-12-03 16:00:00',
        ]);

        // Non-admin ditolak
        $this->actingAs($teknisi)
            ->get(route('admin.laporan.cetak'))
            ->assertForbidden();

        // Admin cetak dengan rentang tanggal
        $waktu = $servisMasuk->keuangan_dibekukan_at->copy()->locale('id');
        $this->actingAs($admin)
            ->get(route('admin.laporan.cetak', ['dari' => '2026-12-01', 'sampai' => '2026-12-04']))
            ->assertOk()
            ->assertSee('SRV-CETAK-01')
            ->assertSee('LCD OLED Cetak (1x)')
            ->assertSee('Fleksibel Cetak (1x)')
            ->assertSee('[KR]')
            ->assertSee($waktu->translatedFormat('l'))
            ->assertSee($waktu->translatedFormat('d F Y'))
            ->assertSee('14:30 WIB')
            ->assertSee('175.000')
            ->assertSee('195.000')
            ->assertSee('90.000')
            ->assertSee('15.000')
            ->assertSee('25.000')
            ->assertSee('SRV-CETAK-BATAL')
            ->assertSee('Batal oleh pelanggan (Biaya diagnosa lunas)')
            ->assertDontSee('SRV-CETAK-LUAR');
    }
}
