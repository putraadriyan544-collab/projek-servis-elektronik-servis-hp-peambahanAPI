<?php

namespace Tests\Feature\Servis;

use App\Enums\JenisMutasiStok;
use App\Enums\JenisPembayaran;
use App\Enums\LabelKerusakan;
use App\Enums\MetodePembayaran;
use App\Enums\StatusKeputusan;
use App\Enums\StatusPembayaran;
use App\Enums\StatusStokPart;
use App\Enums\TahapServis;
use App\Models\LaporanKerusakan;
use App\Models\PengaturanPersentase;
use App\Models\PengajuanPartTambahan;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PerbaikanKerusakanTest extends TestCase
{
    use RefreshDatabase;

    private function seedPengaturan(): void
    {
        PengaturanPersentase::query()->create([
            'komisi_teknisi_persen' => 40,
            'komisi_layanan_persen' => 60,
            'kr_teknisi_persen' => 100,
            'kr_layanan_persen' => 0,
            'kb_teknisi_persen' => 50,
            'kb_layanan_persen' => 50,
            'kk_teknisi_persen' => 0,
            'kk_layanan_persen' => 100,
        ]);
    }

    private function createPerbaikanServis(
        User $teknisi,
        User $pelanggan,
        Sparepart $partAwal,
        int $dp = 0
    ): Servis {
        $servis = Servis::factory()->create([
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisi->id,
            'tahap' => TahapServis::Perbaikan,
            'keputusan_admin' => StatusKeputusan::Setuju,
            'keputusan_pelanggan' => StatusKeputusan::Setuju,
            'wajib_dp' => $dp > 0,
            'nominal_dp' => $dp,
            'status_pembayaran' => $dp > 0 ? StatusPembayaran::Dp : StatusPembayaran::BelumDibayar,
        ]);

        ServisPart::query()->create([
            'servis_id' => $servis->id,
            'sparepart_id' => $partAwal->id,
            'nama_part_snapshot' => $partAwal->nama,
            'harga_beli_snapshot' => $partAwal->harga_beli,
            'harga_jual_snapshot' => $partAwal->harga_jual,
            'jumlah' => 1,
            'is_tambahan' => false,
            'status_persetujuan' => 'disetujui',
            'status_stok' => StatusStokPart::SudahDikeluarkan,
        ]);

        if ($dp > 0) {
            $admin = User::factory()->admin()->create();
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

    public function test_teknisi_membuat_laporan_kerusakan_dan_privasi_terjaga(): void
    {
        Storage::fake('local');
        $this->seedPengaturan();

        $teknisi = User::factory()->teknisi()->create();
        $teknisiLain = User::factory()->teknisi()->create();
        $pelanggan = User::factory()->pelanggan()->create();
        $sparepart = Sparepart::factory()->create([
            'nama' => 'IC Power',
            'stok' => 5,
            'harga_beli' => 123456,
            'harga_jual' => 250000,
        ]);

        $servis = $this->createPerbaikanServis($teknisi, $pelanggan, $sparepart);

        $this->actingAs($teknisi)
            ->post(route('teknisi.servis.perbaikan.kerusakan.store', $servis), [
                'sparepart_id' => $sparepart->id,
                'jumlah' => 2,
                'kronologi' => 'IC Power konslet saat pemasangan.',
                'foto' => UploadedFile::fake()->image('rusak.jpg'),
            ])
            ->assertRedirect(route('teknisi.servis.perbaikan', $servis));

        $laporan = LaporanKerusakan::query()->firstOrFail();
        $this->assertSame(123456, $laporan->harga_beli_snapshot);
        $this->assertSame(246912, $laporan->total_kerugian_modal);
        $this->assertSame(StatusStokPart::BelumDikeluarkan, $laporan->status_penggantian);
        Storage::disk('local')->assertExists($laporan->foto_path);

        // Teknisi pembuat dapat mengakses foto kerusakan dan melihat harga beli di halamannya
        $this->actingAs($teknisi)->get(route('servis.foto-kerusakan', [$servis, $laporan]))->assertOk();
        $this->actingAs($teknisi)->get(route('teknisi.servis.perbaikan', $servis))
            ->assertOk()
            ->assertSee('123.456');

        // Teknisi lain ditolak akses foto kerusakan
        $this->actingAs($teknisiLain)->get(route('servis.foto-kerusakan', [$servis, $laporan]))->assertForbidden();

        // Pelanggan tidak bisa mengakses foto kerusakan dan tidak melihat laporan kerusakan / harga beli
        $this->actingAs($pelanggan)->get(route('servis.foto-kerusakan', [$servis, $laporan]))->assertForbidden();
        $this->actingAs($pelanggan)->get(route('pelanggan.servis.perbaikan-qc', $servis))
            ->assertOk()
            ->assertDontSee('123.456')
            ->assertDontSee('IC Power konslet saat pemasangan.');
    }

    public function test_admin_keluarkan_stok_pengganti_sebelum_label_dan_syarat_masuk_qc(): void
    {
        Storage::fake('local');
        $this->seedPengaturan();

        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi()->create();
        $pelanggan = User::factory()->pelanggan()->create();
        $sparepart = Sparepart::factory()->create([
            'stok' => 4,
            'harga_beli' => 100001,
            'harga_jual' => 200000,
        ]);

        $servis = $this->createPerbaikanServis($teknisi, $pelanggan, $sparepart);

        $this->actingAs($teknisi)
            ->post(route('teknisi.servis.perbaikan.kerusakan.store', $servis), [
                'sparepart_id' => $sparepart->id,
                'jumlah' => 1,
                'kronologi' => 'Flexibel robek.',
                'foto' => UploadedFile::fake()->image('flex.jpg'),
            ]);

        $laporan = LaporanKerusakan::query()->firstOrFail();

        // Admin BOLEH mengeluarkan stok pengganti sebelum diberi label
        $this->actingAs($admin)
            ->post(route('admin.servis.kerusakan.stok-pengganti', [$servis, $laporan]))
            ->assertRedirect(route('admin.servis.perbaikan-qc', $servis));

        $laporan->refresh();
        $sparepart->refresh();
        $this->assertSame(StatusStokPart::SudahDikeluarkan, $laporan->status_penggantian);
        $this->assertSame(3, $sparepart->stok);

        // Setelah stok dikeluarkan, admin TIDAK bisa menambah/mengganti label
        $this->actingAs($admin)
            ->post(route('admin.servis.kerusakan.label', [$servis, $laporan]), [
                'label' => LabelKerusakan::KB->value,
            ])
            ->assertSessionHasErrors('label');
        $this->assertNull($laporan->fresh()->label);

        // Admin mengembalikan status stok ke Belum Dikeluarkan (toggle)
        $this->actingAs($admin)
            ->post(route('admin.servis.kerusakan.stok-pengganti', [$servis, $laporan]))
            ->assertRedirect(route('admin.servis.perbaikan-qc', $servis));

        $laporan->refresh();
        $sparepart->refresh();
        $this->assertSame(StatusStokPart::BelumDikeluarkan, $laporan->status_penggantian);
        $this->assertSame(4, $sparepart->stok);

        // Sebelum stok dikeluarkan: admin bisa tambah, ganti, lalu hapus label
        $this->actingAs($admin)
            ->post(route('admin.servis.kerusakan.label', [$servis, $laporan]), [
                'label' => LabelKerusakan::KR->value,
            ])
            ->assertRedirect(route('admin.servis.perbaikan-qc', $servis));
        $this->assertSame(LabelKerusakan::KR, $laporan->fresh()->label);

        $this->actingAs($admin)
            ->post(route('admin.servis.kerusakan.label', [$servis, $laporan]), [
                'label' => LabelKerusakan::KK->value,
            ])
            ->assertRedirect(route('admin.servis.perbaikan-qc', $servis));
        $this->assertSame(LabelKerusakan::KK, $laporan->fresh()->label);

        $this->actingAs($admin)
            ->delete(route('admin.servis.kerusakan.label.destroy', [$servis, $laporan]))
            ->assertRedirect(route('admin.servis.perbaikan-qc', $servis));
        $laporan->refresh();
        $this->assertNull($laporan->label);
        $this->assertSame(0, $laporan->nominal_teknisi);
        $this->assertSame(0, $laporan->nominal_layanan);

        // Admin memberi label KB sebelum mengeluarkan stok
        $this->actingAs($admin)
            ->post(route('admin.servis.kerusakan.label', [$servis, $laporan]), [
                'label' => LabelKerusakan::KB->value,
            ])
            ->assertRedirect(route('admin.servis.perbaikan-qc', $servis));

        $laporan->refresh();
        $this->assertSame(LabelKerusakan::KB, $laporan->label);
        $this->assertSame(50001, $laporan->nominal_teknisi);
        $this->assertSame(50000, $laporan->nominal_layanan);

        // Admin mengeluarkan stok kembali
        $this->actingAs($admin)
            ->post(route('admin.servis.kerusakan.stok-pengganti', [$servis, $laporan]))
            ->assertRedirect(route('admin.servis.perbaikan-qc', $servis));
        $this->assertSame(StatusStokPart::SudahDikeluarkan, $laporan->fresh()->status_penggantian);
        $this->assertSame(3, $sparepart->fresh()->stok);

        // Setelah stok dikeluarkan, ganti maupun hapus label ditolak
        $this->actingAs($admin)
            ->post(route('admin.servis.kerusakan.label', [$servis, $laporan]), [
                'label' => LabelKerusakan::KR->value,
            ])
            ->assertSessionHasErrors('label');
        $this->actingAs($admin)
            ->delete(route('admin.servis.kerusakan.label.destroy', [$servis, $laporan]))
            ->assertSessionHasErrors('label');
        $this->assertSame(LabelKerusakan::KB, $laporan->fresh()->label);

        // Sekarang semua berlabel & stok pengganti sudah keluar -> boleh masuk QC
        $this->actingAs($teknisi)
            ->post(route('teknisi.servis.perbaikan.kirim-qc', $servis))
            ->assertRedirect(route('teknisi.servis.perbaikan', $servis));

        $this->assertSame(TahapServis::Qc, $servis->fresh()->tahap);
    }

    public function test_siklus_part_tambahan_disetujui_tanpa_hapus_persetujuan_awal_dan_blokir_hapus_struk(): void
    {
        $this->seedPengaturan();

        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi()->create();
        $pelanggan = User::factory()->pelanggan()->create();
        $partAwal = Sparepart::factory()->create(['nama' => 'LCD', 'stok' => 5, 'harga_jual' => 300000]);
        $partTambahan = Sparepart::factory()->create(['nama' => 'Baterai', 'stok' => 5, 'harga_jual' => 150000]);

        $servis = $this->createPerbaikanServis($teknisi, $pelanggan, $partAwal, dp: 100000);

        // Setup pengajuan part tambahan (fitur pengajuan oleh teknisi telah dihapus)
        PengajuanPartTambahan::create([
            'servis_id' => $servis->id,
            'teknisi_id' => $teknisi->id,
            'alasan' => 'Baterai ikut kembung saat pembongkaran.',
            'keputusan_admin' => StatusKeputusan::Menunggu,
            'keputusan_pelanggan' => StatusKeputusan::Menunggu,
            'diwakilkan_admin' => false,
            'status' => 'diagnosa',
        ]);
        $servis->update([
            'tahap' => TahapServis::Diagnosa,
            'sedang_part_tambahan' => true,
        ]);

        $servis->refresh();
        $this->assertSame(TahapServis::Diagnosa, $servis->tahap);
        $this->assertTrue($servis->sedang_part_tambahan);

        // Hapus Struk tetap DITOLAK di server saat siklus part tambahan
        $this->actingAs($admin)
            ->delete(route('admin.servis.hapus-struk', $servis), ['alasan_hapus' => 'Minta batal'])
            ->assertForbidden();

        // Teknisi isi diagnosa part tambahan
        $this->actingAs($teknisi)
            ->post(route('teknisi.servis.diagnosa.store', $servis), [
                'parts' => [
                    ['sparepart_id' => $partTambahan->id, 'jumlah' => 1],
                ],
                'deskripsi_diagnosa' => 'Perlu ganti baterai tambahan.',
            ])
            ->assertRedirect(route('teknisi.dashboard'));

        $servis->refresh();
        $this->assertSame(TahapServis::Persetujuan, $servis->tahap);
        // Persetujuan awal tetap utuh
        $this->assertSame(StatusKeputusan::Setuju, $servis->keputusan_admin);
        $this->assertSame(StatusKeputusan::Setuju, $servis->keputusan_pelanggan);
        $this->assertSame(2, $servis->parts()->count());

        $pengajuan = PengajuanPartTambahan::query()->firstOrFail();

        // Admin setuju part tambahan
        $this->actingAs($admin)
            ->post(route('admin.servis.part-tambahan.keputusan', [$servis, $pengajuan]), [
                'keputusan' => 'setuju',
            ])
            ->assertRedirect(route('admin.servis.part-tambahan', $servis));

        // Pelanggan melihat tampilan part tambahan di halaman persetujuan dan menyetujui
        $this->actingAs($pelanggan)
            ->get(route('pelanggan.servis.persetujuan', $servis))
            ->assertOk()
            ->assertSee('Pengajuan Part Tambahan')
            ->assertSee('Baterai');

        $this->actingAs($pelanggan)
            ->post(route('pelanggan.servis.part-tambahan.keputusan', [$servis, $pengajuan]), [
                'keputusan' => 'setuju',
            ])
            ->assertRedirect(route('pelanggan.servis.persetujuan', $servis));

        $partBaru = $servis->parts()->where('is_tambahan', true)->firstOrFail();

        // Admin keluarkan stok part tambahan & lanjut perbaikan
        $this->actingAs($admin)
            ->post(route('admin.servis.part-tambahan.stok.keluarkan', [$servis, $partBaru]))
            ->assertRedirect(route('admin.servis.part-tambahan', $servis));

        $this->actingAs($admin)
            ->post(route('admin.servis.part-tambahan.lanjut', [$servis, $pengajuan]))
            ->assertRedirect(route('admin.servis.perbaikan-qc', $servis));

        $servis->refresh();
        $this->assertSame(TahapServis::Perbaikan, $servis->tahap);
        $this->assertFalse($servis->sedang_part_tambahan);
        $this->assertSame(4, $partTambahan->fresh()->stok);
    }

    public function test_pembatalan_khusus_part_tambahan_refund_dp_kembalikan_stok_dan_catat_kerugian(): void
    {
        Storage::fake('local');
        $this->seedPengaturan();

        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi()->create(['sisa_potongan' => 0]);
        $pelanggan = User::factory()->pelanggan()->create();
        $partAwal = Sparepart::factory()->create(['nama' => 'LCD', 'stok' => 5, 'harga_beli' => 100000, 'harga_jual' => 300000]);
        $partTambahan = Sparepart::factory()->create(['nama' => 'IC Charge', 'stok' => 3, 'harga_jual' => 120000]);

        $servis = $this->createPerbaikanServis($teknisi, $pelanggan, $partAwal, dp: 100000);

        // Buat 1 laporan kerusakan lalu beri label KR (100% beban teknisi = 100000) & keluarkan stok pengganti
        $this->actingAs($teknisi)
            ->post(route('teknisi.servis.perbaikan.kerusakan.store', $servis), [
                'sparepart_id' => $partAwal->id,
                'jumlah' => 1,
                'kronologi' => 'LCD pecah saat pemasangan.',
                'foto' => UploadedFile::fake()->image('pecah.jpg'),
            ]);
        $laporan = LaporanKerusakan::query()->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.servis.kerusakan.label', [$servis, $laporan]), [
                'label' => LabelKerusakan::KR->value,
            ]);
        $this->actingAs($admin)
            ->post(route('admin.servis.kerusakan.stok-pengganti', [$servis, $laporan]));

        // Setup pengajuan part tambahan & isi diagnosa
        PengajuanPartTambahan::create([
            'servis_id' => $servis->id,
            'teknisi_id' => $teknisi->id,
            'alasan' => 'IC Charge ikut mati.',
            'keputusan_admin' => StatusKeputusan::Menunggu,
            'keputusan_pelanggan' => StatusKeputusan::Menunggu,
            'diwakilkan_admin' => false,
            'status' => 'diagnosa',
        ]);
        $servis->update([
            'tahap' => TahapServis::Diagnosa,
            'sedang_part_tambahan' => true,
        ]);
        $this->actingAs($teknisi)
            ->post(route('teknisi.servis.diagnosa.store', $servis), [
                'parts' => [
                    ['sparepart_id' => $partTambahan->id, 'jumlah' => 1],
                ],
                'deskripsi_diagnosa' => 'Butuh IC Charge.',
            ]);

        $pengajuan = PengajuanPartTambahan::query()->firstOrFail();

        // Admin setuju, tapi Pelanggan menolak part tambahan
        $this->actingAs($admin)
            ->post(route('admin.servis.part-tambahan.keputusan', [$servis, $pengajuan]), [
                'keputusan' => 'setuju',
            ]);
        $this->actingAs($pelanggan)
            ->post(route('pelanggan.servis.part-tambahan.keputusan', [$servis, $pengajuan]), [
                'keputusan' => 'tolak',
            ]);

        $stokSebelumBatal = $partAwal->fresh()->stok;

        // Admin melakukan Pembatalan Khusus
        $this->actingAs($admin)
            ->post(route('admin.servis.part-tambahan.batal-khusus', [$servis, $pengajuan]), [
                'alasan_batal' => 'Unit tidak bisa diperbaiki tanpa IC Charge.',
            ])
            ->assertRedirect(route('admin.servis.batal', $servis));

        $servis->refresh();
        $this->assertSame(TahapServis::Batal, $servis->tahap);
        $this->assertFalse($servis->sedang_part_tambahan);
        $this->assertSame(StatusPembayaran::Lunas, $servis->status_pembayaran);

        // DP di-refund penuh
        $this->assertDatabaseHas('pembayarans', [
            'servis_id' => $servis->id,
            'jenis' => JenisPembayaran::Refund->value,
            'nominal' => 100000,
        ]);

        // Part awal yang sudah dikeluarkan dikembalikan ke stok
        $this->assertSame($stokSebelumBatal + 1, $partAwal->fresh()->stok);
        $this->assertDatabaseHas('mutasi_stoks', [
            'sparepart_id' => $partAwal->id,
            'servis_id' => $servis->id,
            'jenis' => JenisMutasiStok::Kembali->value,
            'jumlah' => 1,
        ]);

        // Kerugian barang rusak (KR snapshot 20% = 20000) masuk ke sisa_potongan teknisi
        $this->assertSame(20000, $teknisi->fresh()->sisa_potongan);
    }

    public function test_teknisi_dapat_hapus_laporan_belum_berlabel_dan_terkunci_setelah_dilabeli(): void
    {
        Storage::fake('local');
        $this->seedPengaturan();

        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi()->create();
        $teknisiLain = User::factory()->teknisi()->create();
        $pelanggan = User::factory()->pelanggan()->create();
        $sparepart = Sparepart::factory()->create(['stok' => 5]);

        $servis = $this->createPerbaikanServis($teknisi, $pelanggan, $sparepart);

        // 1. Buat laporan kerusakan pertama -> belum berlabel -> tombol Hapus tampil & bisa dihapus
        $this->actingAs($teknisi)
            ->post(route('teknisi.servis.perbaikan.kerusakan.store', $servis), [
                'sparepart_id' => $sparepart->id,
                'jumlah' => 1,
                'kronologi' => 'Fleksibel sobek saat dicoba.',
                'foto' => UploadedFile::fake()->image('rusak1.jpg'),
            ])
            ->assertRedirect(route('teknisi.servis.perbaikan', $servis));

        $laporan1 = LaporanKerusakan::query()->firstOrFail();
        Storage::disk('local')->assertExists($laporan1->foto_path);

        $this->actingAs($teknisi)
            ->get(route('teknisi.servis.perbaikan', $servis))
            ->assertOk()
            ->assertSee('Hapus');

        // Teknisi lain tidak boleh menghapus
        $this->actingAs($teknisiLain)
            ->delete(route('teknisi.servis.perbaikan.kerusakan.destroy', [$servis, $laporan1]))
            ->assertForbidden();

        // Teknisi tugas menghapus laporan belum berlabel -> berhasil & foto ikut terhapus
        $fotoPath1 = $laporan1->foto_path;
        $this->actingAs($teknisi)
            ->delete(route('teknisi.servis.perbaikan.kerusakan.destroy', [$servis, $laporan1]))
            ->assertRedirect(route('teknisi.servis.perbaikan', $servis));

        $this->assertDatabaseMissing('laporan_kerusakans', ['id' => $laporan1->id]);
        Storage::disk('local')->assertMissing($fotoPath1);

        // 2. Buat laporan kedua lalu Admin memberi label -> laporan terkunci
        $this->actingAs($teknisi)
            ->post(route('teknisi.servis.perbaikan.kerusakan.store', $servis), [
                'sparepart_id' => $sparepart->id,
                'jumlah' => 1,
                'kronologi' => 'Konektor patah.',
                'foto' => UploadedFile::fake()->image('rusak2.jpg'),
            ]);

        $laporan2 = LaporanKerusakan::query()->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.servis.kerusakan.label', [$servis, $laporan2]), [
                'label' => LabelKerusakan::KR->value,
            ]);

        $this->actingAs($teknisi)
            ->get(route('teknisi.servis.perbaikan', $servis))
            ->assertOk()
            ->assertSee('Terkunci');

        $this->actingAs($teknisi)
            ->delete(route('teknisi.servis.perbaikan.kerusakan.destroy', [$servis, $laporan2]))
            ->assertSessionHasErrors('kerusakan');

        $this->assertDatabaseHas('laporan_kerusakans', ['id' => $laporan2->id]);
    }
}
