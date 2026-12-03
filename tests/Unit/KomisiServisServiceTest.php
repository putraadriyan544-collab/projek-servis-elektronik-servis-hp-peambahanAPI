<?php

namespace Tests\Unit;

use App\Enums\LabelKerusakan;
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
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class KomisiServisServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_angka_contoh_servis_selesai_di_dokumen_alur_bisnis(): void
    {
        $teknisi = User::factory()->teknisi()->create(['sisa_potongan' => 0]);
        $pelanggan = User::factory()->pelanggan()->create();

        $lcd = Sparepart::factory()->create(['nama' => 'LCD', 'harga_beli' => 250000, 'harga_jual' => 300000]);
        $tombol = Sparepart::factory()->create(['nama' => 'Tombol Power', 'harga_beli' => 110000, 'harga_jual' => 120000]);
        $kamera = Sparepart::factory()->create(['nama' => 'Kamera', 'harga_beli' => 140000, 'harga_jual' => 150000]);

        $servis = Servis::factory()->create([
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisi->id,
            'tahap' => TahapServis::Selesai,
            'status_pembayaran' => StatusPembayaran::Lunas,
            'persentase_jasa_snapshot' => 35,
            'komisi_teknisi_snapshot' => 75,
            'komisi_layanan_snapshot' => 25,
        ]);

        foreach ([$lcd, $tombol, $kamera] as $part) {
            ServisPart::query()->create([
                'servis_id' => $servis->id,
                'sparepart_id' => $part->id,
                'nama_part_snapshot' => $part->nama,
                'harga_beli_snapshot' => $part->harga_beli,
                'harga_jual_snapshot' => $part->harga_jual,
                'jumlah' => 1,
                'is_tambahan' => false,
                'status_persetujuan' => 'disetujui',
                'status_stok' => StatusStokPart::SudahDikeluarkan,
            ]);
        }

        // Kerusakan: LCD KB (50%/50%), Tombol KR (20%/80%), Kamera KK (0%/100%)
        LaporanKerusakan::query()->create([
            'servis_id' => $servis->id,
            'sparepart_id' => $lcd->id,
            'teknisi_id' => $teknisi->id,
            'jumlah' => 1,
            'harga_beli_snapshot' => 250000,
            'total_kerugian_modal' => 250000,
            'kronologi' => 'LCD retak',
            'foto_path' => 'servis/kerusakan/lcd.jpg',
            'label' => LabelKerusakan::KB,
            'persen_teknisi_snapshot' => 50,
            'persen_layanan_snapshot' => 50,
            'nominal_teknisi' => 125000,
            'nominal_layanan' => 125000,
            'status_penggantian' => StatusStokPart::SudahDikeluarkan,
        ]);

        LaporanKerusakan::query()->create([
            'servis_id' => $servis->id,
            'sparepart_id' => $tombol->id,
            'teknisi_id' => $teknisi->id,
            'jumlah' => 1,
            'harga_beli_snapshot' => 110000,
            'total_kerugian_modal' => 110000,
            'kronologi' => 'Tombol putus',
            'foto_path' => 'servis/kerusakan/tombol.jpg',
            'label' => LabelKerusakan::KR,
            'persen_teknisi_snapshot' => 20,
            'persen_layanan_snapshot' => 80,
            'nominal_teknisi' => 22000,
            'nominal_layanan' => 88000,
            'status_penggantian' => StatusStokPart::SudahDikeluarkan,
        ]);

        LaporanKerusakan::query()->create([
            'servis_id' => $servis->id,
            'sparepart_id' => $kamera->id,
            'teknisi_id' => $teknisi->id,
            'jumlah' => 1,
            'harga_beli_snapshot' => 140000,
            'total_kerugian_modal' => 140000,
            'kronologi' => 'Kamera cacat pabrik',
            'foto_path' => 'servis/kerusakan/kamera.jpg',
            'label' => LabelKerusakan::KK,
            'persen_teknisi_snapshot' => 0,
            'persen_layanan_snapshot' => 100,
            'nominal_teknisi' => 0,
            'nominal_layanan' => 140000,
            'status_penggantian' => StatusStokPart::SudahDikeluarkan,
        ]);

        $service = app(KomisiServisService::class);

        DB::transaction(function () use ($service, $servis): void {
            $service->hitungDanBekukan($servis);
            $servis->save();
        });

        $servis->refresh();
        $this->assertSame(570000, $servis->total_part_jual);
        $this->assertSame(500000, $servis->total_part_modal);
        $this->assertSame(199500, $servis->biaya_jasa);
        $this->assertSame(769500, $servis->total_tagihan);
        $this->assertSame(149625, $servis->komisi_teknisi_bruto);
        $this->assertSame(147000, $servis->tanggungan_kerusakan_teknisi);
        $this->assertSame(2625, $servis->komisi_teknisi_diterima);
        $this->assertSame(353000, $servis->tanggungan_kerusakan_layanan);
        $this->assertSame(-233125, $servis->hasil_layanan);
        $this->assertSame(0, $teknisi->fresh()->sisa_potongan);
        $this->assertNotNull($servis->keuangan_dibekukan_at);

        // Idempoten: pemanggilan ulang tidak mengubah apapun
        DB::transaction(function () use ($service, $servis): void {
            $service->hitungDanBekukan($servis);
            $servis->save();
        });
        $this->assertSame(2625, $servis->fresh()->komisi_teknisi_diterima);
    }

    public function test_simulasi_berurutan_sisa_potongan_teknisi_di_dokumen_alur_bisnis(): void
    {
        $teknisi = User::factory()->teknisi()->create(['sisa_potongan' => 0]);
        $pelanggan = User::factory()->pelanggan()->create();
        $sparepart = Sparepart::factory()->create();
        $service = app(KomisiServisService::class);

        // Servis 1: Komisi 100.000, kerusakan 147.000 -> diterima 0, sisa baru 47.000
        $s1 = Servis::factory()->create([
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisi->id,
            'tahap' => TahapServis::Selesai,
            'total_part_jual' => 0,
            'total_part_modal' => 0,
            'biaya_jasa' => 100000,
            'total_tagihan' => 100000,
            'komisi_teknisi_snapshot' => 100,
            'komisi_layanan_snapshot' => 0,
        ]);
        LaporanKerusakan::query()->create([
            'servis_id' => $s1->id,
            'sparepart_id' => $sparepart->id,
            'teknisi_id' => $teknisi->id,
            'jumlah' => 1,
            'harga_beli_snapshot' => 147000,
            'total_kerugian_modal' => 147000,
            'kronologi' => 'Rusak 1',
            'foto_path' => 'servis/kerusakan/1.jpg',
            'label' => LabelKerusakan::KR,
            'persen_teknisi_snapshot' => 100,
            'persen_layanan_snapshot' => 0,
            'nominal_teknisi' => 147000,
            'nominal_layanan' => 0,
            'status_penggantian' => StatusStokPart::SudahDikeluarkan,
        ]);

        DB::transaction(function () use ($service, $s1): void {
            $service->hitungDanBekukan($s1);
            $s1->save();
        });

        $this->assertSame(0, $s1->potongan_sisa_lama);
        $this->assertSame(0, $s1->komisi_teknisi_diterima);
        $this->assertSame(47000, $s1->sisa_potongan_baru);
        $this->assertSame(47000, $teknisi->fresh()->sisa_potongan);

        // Servis 2: Sisa lama 47.000, komisi 30.000, kerusakan 0 -> diterima 0, sisa baru 17.000
        $s2 = Servis::factory()->create([
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisi->id,
            'tahap' => TahapServis::Selesai,
            'total_part_jual' => 0,
            'total_part_modal' => 0,
            'biaya_jasa' => 30000,
            'total_tagihan' => 30000,
            'komisi_teknisi_snapshot' => 100,
            'komisi_layanan_snapshot' => 0,
        ]);

        DB::transaction(function () use ($service, $s2): void {
            $service->hitungDanBekukan($s2);
            $s2->save();
        });

        $this->assertSame(30000, $s2->potongan_sisa_lama);
        $this->assertSame(0, $s2->komisi_teknisi_diterima);
        $this->assertSame(17000, $s2->sisa_potongan_baru);
        $this->assertSame(17000, $teknisi->fresh()->sisa_potongan);

        // Servis 3: Sisa lama 17.000, komisi 150.000, kerusakan 0 -> diterima 133.000, sisa baru 0
        $s3 = Servis::factory()->create([
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisi->id,
            'tahap' => TahapServis::Selesai,
            'total_part_jual' => 0,
            'total_part_modal' => 0,
            'biaya_jasa' => 150000,
            'total_tagihan' => 150000,
            'komisi_teknisi_snapshot' => 100,
            'komisi_layanan_snapshot' => 0,
        ]);

        DB::transaction(function () use ($service, $s3): void {
            $service->hitungDanBekukan($s3);
            $s3->save();
        });

        $this->assertSame(17000, $s3->potongan_sisa_lama);
        $this->assertSame(133000, $s3->komisi_teknisi_diterima);
        $this->assertSame(0, $s3->sisa_potongan_baru);
        $this->assertSame(0, $teknisi->fresh()->sisa_potongan);
    }

    public function test_pembagian_biaya_diagnosa_tidak_dipotong_sisa_potongan(): void
    {
        $teknisi = User::factory()->teknisi()->create(['sisa_potongan' => 100000]);
        $pelanggan = User::factory()->pelanggan()->create();

        $servis = Servis::factory()->create([
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisi->id,
            'tahap' => TahapServis::Batal,
            'dibatalkan_oleh' => 'pelanggan',
            'ada_biaya_diagnosa' => true,
            'biaya_diagnosa' => 50000,
            'komisi_teknisi_snapshot' => 75,
            'komisi_layanan_snapshot' => 25,
        ]);

        $service = app(KomisiServisService::class);
        $service->hitungDanBekukanBiayaDiagnosa($servis);
        $servis->save();

        $this->assertSame(37500, $servis->komisi_teknisi_bruto);
        $this->assertSame(37500, $servis->komisi_teknisi_diterima);
        $this->assertSame(12500, $servis->hasil_layanan);
        $this->assertSame(100000, $teknisi->fresh()->sisa_potongan);
    }
}
