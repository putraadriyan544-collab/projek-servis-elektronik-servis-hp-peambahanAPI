<?php

namespace Tests\Feature\Admin;

use App\Models\Merk;
use App\Models\Platform;
use App\Models\Servis;
use App\Models\Sparepart;
use App\Models\TipeHp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriHpTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_merk_toggle_status_and_create_tipe_hp(): void
    {
        $admin = User::factory()->admin()->create();
        $platform = Platform::create(['nama' => 'Android']);

        $this->actingAs($admin)
            ->post(route('admin.merks.store'), [
                'platform_id' => $platform->id,
                'nama' => 'Samsung',
            ])
            ->assertRedirect();

        $merk = Merk::where('nama', 'Samsung')->firstOrFail();
        $this->assertTrue($merk->is_active);

        $this->actingAs($admin)
            ->patch(route('admin.merks.toggle-status', $merk))
            ->assertRedirect();

        $this->assertFalse($merk->fresh()->is_active);

        $this->actingAs($admin)
            ->put(route('admin.merks.update', $merk), [
                'nama' => 'Samsung Indonesia',
            ])
            ->assertRedirect();

        $this->assertSame('Samsung Indonesia', $merk->fresh()->nama);

        $this->actingAs($admin)
            ->post(route('admin.tipe-hps.store'), [
                'merk_id' => $merk->id,
                'nama' => 'Galaxy A54 5G',
            ])
            ->assertRedirect();

        $tipe = TipeHp::where('nama', 'Galaxy A54 5G')->firstOrFail();
        $this->assertSame($merk->id, $tipe->merk_id);
    }

    public function test_duplicate_merk_or_tipe_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $platform = Platform::create(['nama' => 'Android']);
        $merk = Merk::create(['platform_id' => $platform->id, 'nama' => 'Xiaomi']);
        TipeHp::create(['merk_id' => $merk->id, 'nama' => 'Redmi Note 12']);

        $this->actingAs($admin)
            ->post(route('admin.merks.store'), [
                'platform_id' => $platform->id,
                'nama' => 'Xiaomi',
            ])
            ->assertSessionHasErrors('nama');

        $this->actingAs($admin)
            ->post(route('admin.tipe-hps.store'), [
                'merk_id' => $merk->id,
                'nama' => 'Redmi Note 12',
            ])
            ->assertSessionHasErrors('nama');
    }

    public function test_non_admin_cannot_modify_kategori_hp(): void
    {
        $pelanggan = User::factory()->pelanggan()->create();
        $merk = Merk::factory()->create();

        $this->actingAs($pelanggan)
            ->patch(route('admin.merks.toggle-status', $merk))
            ->assertForbidden();
    }

    public function test_admin_can_update_and_safely_delete_tipe_hp(): void
    {
        $admin = User::factory()->admin()->create();
        $platform = Platform::create(['nama' => 'Android']);
        $merk = Merk::create(['platform_id' => $platform->id, 'nama' => 'Samsung']);
        $tipeBebas = TipeHp::create(['merk_id' => $merk->id, 'nama' => 'Galaxy S20']);
        $tipeDipakai = TipeHp::create(['merk_id' => $merk->id, 'nama' => 'Galaxy S21']);

        // Edit nama tipe HP
        $this->actingAs($admin)
            ->put(route('admin.tipe-hps.update', $tipeBebas), [
                'nama' => 'Galaxy S20 FE',
            ])
            ->assertRedirect();
        $this->assertSame('Galaxy S20 FE', $tipeBebas->fresh()->nama);

        // Hapus tipe HP yang belum dipakai di servis (walau tertaut ke sparepart) berhasil
        $sparepart = Sparepart::factory()->create();
        $sparepart->tipeHps()->attach($tipeBebas->id);

        $this->actingAs($admin)
            ->delete(route('admin.tipe-hps.destroy', $tipeBebas))
            ->assertRedirect();
        $this->assertDatabaseMissing('tipe_hps', ['id' => $tipeBebas->id]);
        $this->assertDatabaseMissing('sparepart_tipe_hp', ['tipe_hp_id' => $tipeBebas->id]);

        // Hapus tipe HP yang sudah dipakai di servis (termasuk soft delete) ditolak
        $servis = Servis::factory()->create(['tipe_hp_id' => $tipeDipakai->id]);
        $servis->delete();

        $this->actingAs($admin)
            ->delete(route('admin.tipe-hps.destroy', $tipeDipakai))
            ->assertSessionHasErrors('tipe_hp');
        $this->assertDatabaseHas('tipe_hps', ['id' => $tipeDipakai->id]);
    }

    public function test_merk_and_tipe_hp_validation_rules_are_enforced_for_android_and_ios(): void
    {
        $admin = User::factory()->admin()->create();
        $android = Platform::create(['nama' => 'Android']);
        $ios = Platform::create(['nama' => 'iOS']);
        $merkAndroid = Merk::create(['platform_id' => $android->id, 'nama' => 'Samsung']);
        $merkIos = Merk::create(['platform_id' => $ios->id, 'nama' => 'Apple']);
        $tipeIos = TipeHp::create(['merk_id' => $merkIos->id, 'nama' => 'iPhone 15']);

        // Merk tidak boleh hanya spasi, angka, atau simbol (create & update)
        foreach (['   ', 'Samsung 123', 'Samsung!', 'Apple@'] as $invalidMerk) {
            $this->actingAs($admin)
                ->post(route('admin.merks.store'), [
                    'platform_id' => $android->id,
                    'nama' => $invalidMerk,
                ])
                ->assertSessionHasErrors('nama');

            $this->actingAs($admin)
                ->put(route('admin.merks.update', $merkIos), [
                    'nama' => $invalidMerk,
                ])
                ->assertSessionHasErrors('nama');
        }

        // Tipe HP tidak boleh hanya spasi atau mengandung simbol (create & update)
        foreach (['   ', 'Galaxy S24!', 'iPhone 15 Pro/Max', 'Redmi-Note 13'] as $invalidTipe) {
            $this->actingAs($admin)
                ->post(route('admin.tipe-hps.store'), [
                    'merk_id' => $merkAndroid->id,
                    'nama' => $invalidTipe,
                ])
                ->assertSessionHasErrors('nama');

            $this->actingAs($admin)
                ->put(route('admin.tipe-hps.update', $tipeIos), [
                    'nama' => $invalidTipe,
                ])
                ->assertSessionHasErrors('nama');
        }

        // Tipe HP dengan angka diperbolehkan
        $this->actingAs($admin)
            ->post(route('admin.tipe-hps.store'), [
                'merk_id' => $merkIos->id,
                'nama' => 'iPhone 16 Pro Max',
            ])
            ->assertRedirect();
        $this->assertDatabaseHas('tipe_hps', ['merk_id' => $merkIos->id, 'nama' => 'iPhone 16 Pro Max']);
    }
}
