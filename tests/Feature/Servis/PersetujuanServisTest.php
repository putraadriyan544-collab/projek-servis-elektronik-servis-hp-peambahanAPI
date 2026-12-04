<?php

namespace Tests\Feature\Servis;

use App\Enums\JenisMutasiStok;
use App\Enums\JenisPembayaran;
use App\Enums\KategoriServis;
use App\Enums\MetodePembayaran;
use App\Enums\StatusKeputusan;
use App\Enums\StatusPembayaran;
use App\Enums\StatusStokPart;
use App\Enums\TahapServis;
use App\Models\PengaturanQris;
use App\Models\RekeningBank;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PersetujuanServisTest extends TestCase
{
    use RefreshDatabase;

    public function test_servis_ringan_is_not_auto_approved_and_blocks_payment_before_admin_agrees(): void
    {
        $admin = User::factory()->admin()->create();
        $pelanggan = User::factory()->pelanggan()->create();
        $sparepart = Sparepart::factory()->create(['stok' => 5]);

        $servis = Servis::factory()->persetujuan()->create([
            'pelanggan_id' => $pelanggan->id,
            'kategori' => KategoriServis::Ringan,
            'wajib_dp' => true,
            'nominal_dp' => 150000,
        ]);
        $part = ServisPart::factory()->create(['servis_id' => $servis->id, 'sparepart_id' => $sparepart->id]);

        $this->assertSame(StatusKeputusan::Menunggu, $servis->keputusan_admin);
        $this->assertSame(StatusKeputusan::Menunggu, $servis->keputusan_pelanggan);

        $this->actingAs($pelanggan)
            ->get(route('pelanggan.servis.persetujuan', $servis))
            ->assertOk()
            ->assertSee('Menunggu keputusan Admin')
            ->assertDontSee('Setuju');

        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.dp', $servis), ['metode' => MetodePembayaran::Tunai->value])
            ->assertSessionHasErrors('servis');

        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.stok.keluarkan', [$servis, $part]))
            ->assertSessionHasErrors('stok');
    }

    public function test_admin_setuju_then_pelanggan_setuju_dp_stok_and_move_to_perbaikan(): void
    {
        $admin = User::factory()->admin()->create();
        $pelanggan = User::factory()->pelanggan()->create();
        $sparepart = Sparepart::factory()->create(['stok' => 3]);

        $servis = Servis::factory()->persetujuan()->create([
            'pelanggan_id' => $pelanggan->id,
            'wajib_dp' => true,
            'nominal_dp' => 250000,
        ]);
        $part = ServisPart::factory()->create([
            'servis_id' => $servis->id,
            'sparepart_id' => $sparepart->id,
            'jumlah' => 2,
        ]);

        // 1. Admin setuju
        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.keputusan', $servis), ['keputusan' => 'setuju'])
            ->assertRedirect(route('admin.servis.persetujuan', $servis));

        // 2. Pelanggan melihat peringatan sebelum DP dan menyetujui
        $this->actingAs($pelanggan)
            ->get(route('pelanggan.servis.persetujuan', $servis))
            ->assertOk()
            ->assertSee('Setelah Anda membayar DP');

        $this->actingAs($pelanggan)
            ->post(route('pelanggan.servis.persetujuan.store', $servis), ['keputusan' => 'setuju'])
            ->assertRedirect(route('pelanggan.servis.persetujuan', $servis));

        // 3. Belum bisa pindah perbaikan sebelum DP dan stok keluar
        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.mulai-perbaikan', $servis))
            ->assertSessionHasErrors('servis');

        // 4. Catat DP
        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.dp', $servis), ['metode' => MetodePembayaran::Qris->value])
            ->assertRedirect(route('admin.servis.persetujuan', $servis));

        $this->assertDatabaseHas('pembayarans', [
            'servis_id' => $servis->id,
            'jenis' => JenisPembayaran::Dp->value,
            'nominal' => 250000,
            'metode' => MetodePembayaran::Qris->value,
        ]);

        // 5. Keluarkan stok & kembalikan lalu keluarkan lagi
        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.stok.keluarkan', [$servis, $part]))
            ->assertRedirect();
        $this->assertSame(1, $sparepart->fresh()->stok);

        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.stok.kembalikan', [$servis, $part]))
            ->assertRedirect();
        $this->assertSame(3, $sparepart->fresh()->stok);
        $this->assertSame(StatusStokPart::Dikembalikan, $part->fresh()->status_stok);

        // Set ulang part ke BelumDikeluarkan tidak bisa via UI karena part baru; uji langsung stok keluar dengan part kedua
        $part2 = ServisPart::factory()->create([
            'servis_id' => $servis->id,
            'sparepart_id' => $sparepart->id,
            'jumlah' => 1,
        ]);
        $part->update(['status_persetujuan' => 'ditolak']);
        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.stok.keluarkan', [$servis, $part2]))
            ->assertRedirect();
        $this->assertSame(2, $sparepart->fresh()->stok);

        // 6. Pindah ke Proses Perbaikan
        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.mulai-perbaikan', $servis))
            ->assertRedirect(route('admin.servis.index'));

        $this->assertSame(TahapServis::Perbaikan, $servis->fresh()->tahap);
    }

    public function test_stock_shortage_stays_in_persetujuan_with_menunggu_sparepart(): void
    {
        $admin = User::factory()->admin()->create();
        $sparepart = Sparepart::factory()->create(['stok' => 0]);

        $servis = Servis::factory()->persetujuan()->create([
            'keputusan_admin' => StatusKeputusan::Setuju,
            'keputusan_pelanggan' => StatusKeputusan::Setuju,
        ]);
        $part = ServisPart::factory()->create([
            'servis_id' => $servis->id,
            'sparepart_id' => $sparepart->id,
            'jumlah' => 1,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.servis.persetujuan', $servis))
            ->assertOk()
            ->assertSee('Menunggu Sparepart');

        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.stok.keluarkan', [$servis, $part]))
            ->assertSessionHasErrors('stok');

        $this->assertSame(TahapServis::Persetujuan, $servis->fresh()->tahap);
    }

    public function test_admin_can_represent_pelanggan_and_label_is_always_shown(): void
    {
        $admin = User::factory()->admin()->create();
        $pelanggan = User::factory()->pelanggan()->create();

        $servis = Servis::factory()->persetujuan()->create([
            'pelanggan_id' => $pelanggan->id,
            'keputusan_admin' => StatusKeputusan::Setuju,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.wakili', $servis))
            ->assertRedirect(route('admin.servis.persetujuan', $servis));

        $this->assertTrue($servis->fresh()->diwakilkan_admin);
        $this->assertSame(StatusKeputusan::Setuju, $servis->fresh()->keputusan_pelanggan);

        $this->actingAs($pelanggan)
            ->get(route('pelanggan.servis.persetujuan', $servis))
            ->assertOk()
            ->assertSee('Diwakilkan Admin');
    }

    public function test_admin_cancel_after_dp_creates_separate_refund_and_returns_stock(): void
    {
        $admin = User::factory()->admin()->create();
        $sparepart = Sparepart::factory()->create(['stok' => 4]);

        $servis = Servis::factory()->persetujuan()->create([
            'keputusan_admin' => StatusKeputusan::Setuju,
            'keputusan_pelanggan' => StatusKeputusan::Setuju,
            'wajib_dp' => true,
            'nominal_dp' => 300000,
        ]);
        $part = ServisPart::factory()->create([
            'servis_id' => $servis->id,
            'sparepart_id' => $sparepart->id,
            'jumlah' => 1,
        ]);

        $this->actingAs($admin)->post(route('admin.servis.persetujuan.dp', $servis), ['metode' => MetodePembayaran::Tunai->value]);
        $this->actingAs($admin)->post(route('admin.servis.persetujuan.stok.keluarkan', [$servis, $part]));
        $this->assertSame(3, $sparepart->fresh()->stok);

        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.keputusan', $servis), [
                'keputusan' => 'tolak',
                'alasan_batal' => 'Unit bermasalah berat',
            ])
            ->assertRedirect(route('admin.servis.batal', $servis));

        $servis->refresh();
        $this->assertSame(TahapServis::Batal, $servis->tahap);
        $this->assertSame('admin', $servis->dibatalkan_oleh);
        $this->assertSame(4, $sparepart->fresh()->stok);
        $this->assertSame(StatusStokPart::Dikembalikan, $part->fresh()->status_stok);

        // Catatan uang masuk (DP) dan keluar (Refund) terpisah
        $this->assertDatabaseHas('pembayarans', [
            'servis_id' => $servis->id,
            'jenis' => JenisPembayaran::Dp->value,
            'nominal' => 300000,
        ]);
        $this->assertDatabaseHas('pembayarans', [
            'servis_id' => $servis->id,
            'jenis' => JenisPembayaran::Refund->value,
            'nominal' => 300000,
        ]);
        $this->assertDatabaseHas('mutasi_stoks', [
            'servis_id' => $servis->id,
            'jenis' => JenisMutasiStok::Kembali->value,
            'jumlah' => 1,
        ]);
    }

    public function test_pelanggan_cancel_with_and_without_biaya_diagnosa_and_blocked_after_dp(): void
    {
        $admin = User::factory()->admin()->create();
        $pelanggan = User::factory()->pelanggan()->create();

        // 1. Pelanggan batal dengan biaya diagnosa
        $servisBerbiaya = Servis::factory()->persetujuan()->create([
            'pelanggan_id' => $pelanggan->id,
            'keputusan_admin' => StatusKeputusan::Setuju,
            'ada_biaya_diagnosa' => true,
            'biaya_diagnosa' => 50000,
        ]);

        $this->actingAs($pelanggan)
            ->post(route('pelanggan.servis.persetujuan.store', $servisBerbiaya), ['keputusan' => 'tolak'])
            ->assertRedirect(route('pelanggan.servis.batal', $servisBerbiaya));

        $this->assertSame(TahapServis::Batal, $servisBerbiaya->fresh()->tahap);
        $this->assertSame(StatusPembayaran::BelumDibayar, $servisBerbiaya->fresh()->status_pembayaran);

        $this->actingAs($admin)
            ->post(route('admin.servis.batal.bayar-diagnosa', $servisBerbiaya), ['metode' => MetodePembayaran::Tunai->value])
            ->assertRedirect(route('admin.servis.batal', $servisBerbiaya));

        $this->assertSame(StatusPembayaran::Lunas, $servisBerbiaya->fresh()->status_pembayaran);
        $this->assertDatabaseHas('pembayarans', [
            'servis_id' => $servisBerbiaya->id,
            'jenis' => JenisPembayaran::BiayaDiagnosa->value,
            'nominal' => 50000,
        ]);

        // 2. Pelanggan batal tanpa biaya diagnosa -> otomatis Lunas
        $servisGratis = Servis::factory()->persetujuan()->create([
            'pelanggan_id' => $pelanggan->id,
            'keputusan_admin' => StatusKeputusan::Setuju,
            'ada_biaya_diagnosa' => false,
            'biaya_diagnosa' => 0,
        ]);

        $this->actingAs($pelanggan)
            ->post(route('pelanggan.servis.persetujuan.store', $servisGratis), ['keputusan' => 'tolak'])
            ->assertRedirect(route('pelanggan.servis.batal', $servisGratis));

        $this->assertSame(StatusPembayaran::Lunas, $servisGratis->fresh()->status_pembayaran);

        // 3. Pelanggan tidak bisa membatalkan setelah DP dibayar
        $servisSudahDp = Servis::factory()->persetujuan()->create([
            'pelanggan_id' => $pelanggan->id,
            'keputusan_admin' => StatusKeputusan::Setuju,
            'wajib_dp' => true,
            'nominal_dp' => 100000,
            'status_pembayaran' => StatusPembayaran::Dp,
        ]);

        $this->actingAs($pelanggan)
            ->post(route('pelanggan.servis.persetujuan.store', $servisSudahDp), ['keputusan' => 'tolak'])
            ->assertForbidden();
    }

    public function test_admin_alasan_batal_rejects_symbols(): void
    {
        $admin = User::factory()->admin()->create();
        $servis = Servis::factory()->persetujuan()->create();

        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.keputusan', $servis), [
                'keputusan' => 'tolak',
                'alasan_batal' => 'Unit rusak parah!',
            ])
            ->assertSessionHasErrors('alasan_batal');
    }

    public function test_admin_can_toggle_stok_repeatedly_before_mulai_perbaikan_and_locked_afterwards(): void
    {
        $admin = User::factory()->admin()->create();
        $sparepart = Sparepart::factory()->create(['stok' => 5]);
        $servis = Servis::factory()->persetujuan()->create([
            'keputusan_admin' => StatusKeputusan::Setuju,
            'keputusan_pelanggan' => StatusKeputusan::Setuju,
            'wajib_dp' => false,
        ]);
        $part = ServisPart::factory()->create([
            'servis_id' => $servis->id,
            'sparepart_id' => $sparepart->id,
            'jumlah' => 2,
            'status_stok' => StatusStokPart::BelumDikeluarkan,
        ]);

        // 1. Keluarkan stok pertama kali -> stok 5 - 2 = 3
        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.stok.keluarkan', [$servis, $part]))
            ->assertRedirect(route('admin.servis.persetujuan', $servis));
        $this->assertSame(3, $sparepart->fresh()->stok);
        $this->assertSame(StatusStokPart::SudahDikeluarkan, $part->fresh()->status_stok);

        // 2. Kembalikan stok -> stok 3 + 2 = 5, dan pindah ke perbaikan ditolak karena stok belum keluar
        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.stok.kembalikan', [$servis, $part]))
            ->assertRedirect(route('admin.servis.persetujuan', $servis));
        $this->assertSame(5, $sparepart->fresh()->stok);
        $this->assertSame(StatusStokPart::Dikembalikan, $part->fresh()->status_stok);

        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.mulai-perbaikan', $servis))
            ->assertSessionHasErrors('servis');
        $this->assertSame(TahapServis::Persetujuan, $servis->fresh()->tahap);

        // 3. Keluarkan stok lagi dari status Dikembalikan -> stok 5 - 2 = 3
        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.stok.keluarkan', [$servis, $part]))
            ->assertRedirect(route('admin.servis.persetujuan', $servis));
        $this->assertSame(3, $sparepart->fresh()->stok);
        $this->assertSame(StatusStokPart::SudahDikeluarkan, $part->fresh()->status_stok);

        // 4. Pindah ke Proses Perbaikan berhasil saat semua stok sudah keluar
        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.mulai-perbaikan', $servis))
            ->assertRedirect(route('admin.servis.index'));
        $this->assertSame(TahapServis::Perbaikan, $servis->fresh()->tahap);

        // 5. Setelah pindah ke Proses Perbaikan, pengembalian stok tahap persetujuan ditolak
        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.stok.kembalikan', [$servis, $part]))
            ->assertSessionHasErrors('stok');
        $this->assertSame(3, $sparepart->fresh()->stok);
    }

    public function test_pelanggan_batal_dengan_biaya_diagnosa_menampilkan_qris_sampai_lunas(): void
    {
        $admin = User::factory()->admin()->create();
        $pelanggan = User::factory()->pelanggan()->create();

        PengaturanQris::create([
            'nama_pemilik' => 'Hidayah Service QRIS',
            'qris_path' => 'qris/sample.png',
        ]);
        RekeningBank::create([
            'nama_bank' => 'BCA',
            'nomor_rekening' => '1234567890',
            'nama_pemilik' => 'Hidayah Service',
        ]);

        $servis = Servis::factory()->persetujuan()->create([
            'pelanggan_id' => $pelanggan->id,
            'keputusan_admin' => StatusKeputusan::Setuju,
            'ada_biaya_diagnosa' => true,
            'biaya_diagnosa' => 50000,
            'status_pembayaran' => StatusPembayaran::BelumDibayar,
        ]);

        $this->actingAs($pelanggan)
            ->post(route('pelanggan.servis.persetujuan.store', $servis), ['keputusan' => 'tolak'])
            ->assertRedirect(route('pelanggan.servis.batal', $servis));

        // Saat belum dibayar -> QRIS dan Rekening tampil
        $this->actingAs($pelanggan)
            ->get(route('pelanggan.servis.batal', $servis))
            ->assertOk()
            ->assertSee('Scan QRIS Toko')
            ->assertSee('Hidayah Service QRIS')
            ->assertSee('Transfer Rekening Bank');

        // Setelah admin mencatat pelunasan biaya diagnosa -> QRIS hilang
        $this->actingAs($admin)
            ->post(route('admin.servis.batal.bayar-diagnosa', $servis), ['metode' => MetodePembayaran::Qris->value]);

        $this->actingAs($pelanggan)
            ->get(route('pelanggan.servis.batal', $servis))
            ->assertOk()
            ->assertDontSee('Scan QRIS Toko');
    }

    public function test_pelanggan_persetujuan_wajib_dp_menampilkan_qris_sampai_status_dp(): void
    {
        $admin = User::factory()->admin()->create();
        $pelanggan = User::factory()->pelanggan()->create();

        PengaturanQris::create([
            'nama_pemilik' => 'Hidayah Service QRIS',
            'qris_path' => 'qris/sample.png',
        ]);

        $servis = Servis::factory()->persetujuan()->create([
            'pelanggan_id' => $pelanggan->id,
            'keputusan_admin' => StatusKeputusan::Setuju,
            'wajib_dp' => true,
            'nominal_dp' => 150000,
            'status_pembayaran' => StatusPembayaran::BelumDibayar,
        ]);

        // Sebelum DP dibayar -> QRIS tampil
        $this->actingAs($pelanggan)
            ->get(route('pelanggan.servis.persetujuan', $servis))
            ->assertOk()
            ->assertSee('Scan QRIS Toko')
            ->assertSee('Hidayah Service QRIS');

        // Setelah Admin mencatat pembayaran DP (status cukup sampai Dp) -> QRIS tidak tampil lagi
        $this->actingAs($admin)
            ->post(route('admin.servis.persetujuan.dp', $servis), ['metode' => MetodePembayaran::Qris->value]);

        $this->assertSame(StatusPembayaran::Dp, $servis->fresh()->status_pembayaran);

        $this->actingAs($pelanggan)
            ->get(route('pelanggan.servis.persetujuan', $servis))
            ->assertOk()
            ->assertDontSee('Scan QRIS Toko');
    }
}
