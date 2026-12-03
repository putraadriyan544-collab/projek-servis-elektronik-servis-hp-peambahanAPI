<?php

namespace Tests\Feature\Admin;

use App\Enums\JenisMutasiStok;
use App\Enums\StatusKeputusan;
use App\Enums\StatusStokPart;
use App\Enums\TahapServis;
use App\Models\MutasiStok;
use App\Models\Servis;
use App\Models\ServisPart;
use App\Models\Sparepart;
use App\Models\TipeHp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SparepartStokTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_sparepart_with_tipe_hp_and_initial_stock_mutation(): void
    {
        $admin = User::factory()->admin()->create();
        $tipe = TipeHp::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.stok-sparepart.store'), [
                'nama' => 'LCD AMOLED A54',
                'harga_beli' => 650000,
                'harga_jual' => 850000,
                'stok' => 5,
                'stok_minimum' => 2,
                'tipe_hp_ids' => [$tipe->id],
            ])
            ->assertRedirect(route('admin.stok-sparepart.index'));

        $sparepart = Sparepart::where('nama', 'LCD AMOLED A54')->firstOrFail();
        $this->assertSame(5, $sparepart->stok);
        $this->assertTrue($sparepart->tipeHps->contains($tipe));

        $mutasi = MutasiStok::where('sparepart_id', $sparepart->id)->firstOrFail();
        $this->assertSame(JenisMutasiStok::Masuk, $mutasi->jenis);
        $this->assertSame(0, $mutasi->stok_sebelum);
        $this->assertSame(5, $mutasi->stok_sesudah);
        $this->assertSame($admin->id, $mutasi->user_id);
    }

    public function test_admin_can_mutate_stock_and_negative_stock_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $sparepart = Sparepart::factory()->create(['stok' => 4]);

        $this->actingAs($admin)
            ->post(route('admin.stok-sparepart.mutasi.store', $sparepart), [
                'jenis' => JenisMutasiStok::Masuk->value,
                'jumlah' => 3,
                'catatan' => 'Restok supplier',
            ])
            ->assertRedirect(route('admin.stok-sparepart.index'));

        $this->assertSame(7, $sparepart->fresh()->stok);

        $this->actingAs($admin)
            ->post(route('admin.stok-sparepart.mutasi.store', $sparepart), [
                'jenis' => JenisMutasiStok::Koreksi->value,
                'jumlah' => -10,
                'catatan' => 'Koreksi berlebih',
            ])
            ->assertSessionHasErrors('jumlah');

        $this->assertSame(7, $sparepart->fresh()->stok);
    }

    public function test_admin_can_soft_delete_sparepart(): void
    {
        $admin = User::factory()->admin()->create();
        $sparepart = Sparepart::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.stok-sparepart.destroy', $sparepart))
            ->assertRedirect(route('admin.stok-sparepart.index'));

        $this->assertSoftDeleted('spareparts', ['id' => $sparepart->id]);
    }

    public function test_double_submit_dengan_token_sama_hanya_membuat_satu_sparepart(): void
    {
        $admin = User::factory()->admin()->create();
        $tipeHp = TipeHp::factory()->create();
        $payload = [
            '_submit_token' => 'token-unik-12345',
            'nama' => 'Baterai Samsung Anti Duplikat',
            'harga_beli' => 200000,
            'harga_jual' => 350000,
            'stok' => 20,
            'stok_minimum' => 2,
            'tipe_hp_ids' => [$tipeHp->id],
        ];

        $this->actingAs($admin)
            ->post(route('admin.stok-sparepart.store'), $payload)
            ->assertRedirect(route('admin.stok-sparepart.index'));

        $this->actingAs($admin)
            ->post(route('admin.stok-sparepart.store'), $payload)
            ->assertRedirect(route('admin.stok-sparepart.index'));

        $this->assertSame(1, Sparepart::where('nama', 'Baterai Samsung Anti Duplikat')->count());
    }

    public function test_edit_harga_sparepart_tercatat_di_audit_log_dan_tidak_mengubah_struk_berjalan(): void
    {
        $admin = User::factory()->admin()->create();
        $sparepart = Sparepart::factory()->create([
            'nama' => 'LCD OLED Test',
            'harga_beli' => 200000,
            'harga_jual' => 300000,
            'stok' => 5,
        ]);

        // Servis berjalan sudah punya snapshot harga lama
        $servis = Servis::factory()->create([
            'tahap' => TahapServis::Persetujuan,
            'keputusan_admin' => StatusKeputusan::Menunggu,
            'keputusan_pelanggan' => StatusKeputusan::Menunggu,
        ]);

        $servisPart = ServisPart::query()->create([
            'servis_id' => $servis->id,
            'sparepart_id' => $sparepart->id,
            'nama_part_snapshot' => $sparepart->nama,
            'harga_beli_snapshot' => 200000,
            'harga_jual_snapshot' => 300000,
            'jumlah' => 1,
            'is_tambahan' => false,
            'status_persetujuan' => 'menunggu',
            'status_stok' => StatusStokPart::BelumDikeluarkan,
        ]);

        // Admin mengubah harga beli & harga jual sparepart
        $this->actingAs($admin)
            ->put(route('admin.stok-sparepart.update', $sparepart), [
                'harga_beli' => 250000,
                'harga_jual' => 375000,
                'catatan_harga' => 'Kenaikan harga supplier',
            ])
            ->assertRedirect(route('admin.stok-sparepart.index'));

        $sparepart->refresh();
        $this->assertSame(250000, $sparepart->harga_beli);
        $this->assertSame(375000, $sparepart->harga_jual);

        // Audit log perubahan harga tercatat
        $this->assertDatabaseHas('riwayat_harga_spareparts', [
            'sparepart_id' => $sparepart->id,
            'harga_beli_lama' => 200000,
            'harga_beli_baru' => 250000,
            'harga_jual_lama' => 300000,
            'harga_jual_baru' => 375000,
            'user_id' => $admin->id,
            'catatan' => 'Kenaikan harga supplier',
        ]);

        // Harga snapshot pada struk berjalan TIDAK ikut berubah
        $servisPart->refresh();
        $this->assertSame(200000, $servisPart->harga_beli_snapshot);
        $this->assertSame(300000, $servisPart->harga_jual_snapshot);
    }

    public function test_admin_dapat_menambah_dan_menghapus_tipe_hp_cocok_saat_edit_sparepart(): void
    {
        $admin = User::factory()->admin()->create();
        $tipeA = TipeHp::factory()->create(['nama' => 'Galaxy S20']);
        $tipeB = TipeHp::factory()->create(['nama' => 'Galaxy S21']);
        $sparepart = Sparepart::factory()->create([
            'nama' => 'Baterai S Series',
            'harga_beli' => 150000,
            'harga_jual' => 250000,
        ]);
        $sparepart->tipeHps()->attach([$tipeA->id]);

        $this->actingAs($admin)
            ->get(route('admin.stok-sparepart.index'))
            ->assertOk()
            ->assertSee('Tipe HP Cocok (Tambah / Hapus Centang)')
            ->assertSee('Simpan Perubahan');

        $this->actingAs($admin)
            ->put(route('admin.stok-sparepart.update', $sparepart), [
                'nama' => 'Baterai S Series',
                'harga_beli' => 150000,
                'harga_jual' => 250000,
                'tipe_hp_ids' => [$tipeB->id],
            ])
            ->assertRedirect(route('admin.stok-sparepart.index'));

        $this->assertDatabaseMissing('sparepart_tipe_hp', [
            'sparepart_id' => $sparepart->id,
            'tipe_hp_id' => $tipeA->id,
        ]);
        $this->assertDatabaseHas('sparepart_tipe_hp', [
            'sparepart_id' => $sparepart->id,
            'tipe_hp_id' => $tipeB->id,
        ]);
    }

    public function test_sparepart_nama_mutasi_catatan_dan_catatan_harga_menolak_simbol_dan_spasi_saja(): void
    {
        $admin = User::factory()->admin()->create();
        $tipe = TipeHp::factory()->create();
        $sparepart = Sparepart::factory()->create(['nama' => 'Baterai Ori']);

        foreach (['   ', 'LCD @A54', 'Baterai-Ori!'] as $invalidNama) {
            $this->actingAs($admin)
                ->post(route('admin.stok-sparepart.store'), [
                    'nama' => $invalidNama,
                    'harga_beli' => 100000,
                    'harga_jual' => 150000,
                    'stok' => 1,
                    'stok_minimum' => 1,
                    'tipe_hp_ids' => [$tipe->id],
                ])
                ->assertSessionHasErrors('nama');

            $this->actingAs($admin)
                ->put(route('admin.stok-sparepart.update', $sparepart), [
                    'nama' => $invalidNama,
                    'harga_beli' => 100000,
                    'harga_jual' => 150000,
                    'stok_minimum' => 1,
                ])
                ->assertSessionHasErrors('nama');
        }

        foreach (['   ', 'Restok #1', 'Koreksi-stok!'] as $invalidCatatan) {
            $this->actingAs($admin)
                ->post(route('admin.stok-sparepart.mutasi.store', $sparepart), [
                    'jenis' => JenisMutasiStok::Masuk->value,
                    'jumlah' => 2,
                    'catatan' => $invalidCatatan,
                ])
                ->assertSessionHasErrors('catatan');
        }

        $this->actingAs($admin)
            ->put(route('admin.stok-sparepart.update', $sparepart), [
                'nama' => 'Baterai Ori 2',
                'harga_beli' => 110000,
                'harga_jual' => 160000,
                'stok_minimum' => 1,
                'catatan_harga' => 'Naik harga @supplier!',
            ])
            ->assertSessionHasErrors('catatan_harga');
    }
}
