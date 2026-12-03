<?php

namespace Tests\Feature;

use App\Enums\KategoriServis;
use App\Models\Platform;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ApiCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_request_returns_json_401(): void
    {
        $this->getJson('/api/platforms')
            ->assertUnauthorized();
    }

    public function test_login_me_and_logout_flow(): void
    {
        $user = User::factory()->create([
            'email' => 'api@test.local',
            'password' => Hash::make('secret123'),
            'is_active' => true,
        ]);

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'api@test.local',
            'password' => 'secret123',
        ]);

        $loginResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => ['token', 'token_type', 'user'],
            ]);

        $token = $loginResponse->json('data.token');

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('data.id', $user->id);

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJsonPath('success', true);
    }

    public function test_platform_merk_tipe_hp_sparepart_and_servis_crud(): void
    {
        foreach (['admin', 'teknisi', 'pelanggan'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        }

        $admin = User::factory()->create(['is_active' => true]);
        $admin->assignRole('admin');
        $pelanggan = User::factory()->create(['is_active' => true]);
        $pelanggan->assignRole('pelanggan');
        $teknisi = User::factory()->create(['is_active' => true]);
        $teknisi->assignRole('teknisi');
        $token = $admin->createToken('test')->plainTextToken;

        // Platform CRUD
        $platformRes = $this->withToken($token)
            ->postJson('/api/platforms', ['nama' => 'Android'])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama', 'Android');

        $platformId = $platformRes->json('data.id');

        $this->withToken($token)
            ->getJson('/api/platforms')
            ->assertOk()
            ->assertJsonPath('meta.total', 1);

        $this->withToken($token)
            ->putJson("/api/platforms/{$platformId}", ['nama' => 'Android OS'])
            ->assertOk()
            ->assertJsonPath('data.nama', 'Android OS');

        // Merk & TipeHp
        $merkId = $this->withToken($token)
            ->postJson('/api/merks', [
                'platform_id' => $platformId,
                'nama' => 'Samsung',
                'is_active' => true,
            ])
            ->assertCreated()
            ->json('data.id');

        $tipeHpId = $this->withToken($token)
            ->postJson('/api/tipe-hps', [
                'merk_id' => $merkId,
                'nama' => 'Galaxy A54',
            ])
            ->assertCreated()
            ->json('data.id');

        // Sparepart with pivot sync
        $sparepartId = $this->withToken($token)
            ->postJson('/api/spareparts', [
                'nama' => 'LCD Galaxy A54',
                'harga_beli' => 450000,
                'harga_jual' => 650000,
                'stok' => 5,
                'stok_minimum' => 2,
                'tipe_hp_ids' => [$tipeHpId],
            ])
            ->assertCreated()
            ->assertJsonPath('data.tipe_hps.0.id', $tipeHpId)
            ->json('data.id');

        // Servis CRUD (auto-generates kode_service and percentage snapshots)
        $servisRes = $this->withToken($token)
            ->postJson('/api/servis', [
                'pelanggan_id' => $pelanggan->id,
                'teknisi_id' => $teknisi->id,
                'tipe_hp_id' => $tipeHpId,
                'kategori' => KategoriServis::Ringan->value,
                'keluhan' => 'Layar retak',
                'kondisi_awal' => 'Masih menyala',
                'estimasi_diagnosa_at' => '2026-12-04',
                'estimasi_perbaikan_at' => '2026-12-05',
            ])
            ->assertCreated()
            ->assertJsonPath('success', true);

        $servisId = $servisRes->json('data.id');

        $this->withToken($token)
            ->getJson("/api/servis/{$servisId}")
            ->assertOk()
            ->assertJsonPath('data.id', $servisId);

        // ServisPart auto-fills snapshot from Sparepart
        $this->withToken($token)
            ->postJson('/api/servis-parts', [
                'servis_id' => $servisId,
                'sparepart_id' => $sparepartId,
                'jumlah' => 1,
            ])
            ->assertCreated()
            ->assertJsonPath('data.nama_part_snapshot', 'LCD Galaxy A54');

        // Delete sparepart (soft delete) & standalone platform
        $standalonePlatformId = Platform::create(['nama' => 'iOS'])->id;
        $this->withToken($token)
            ->deleteJson("/api/platforms/{$standalonePlatformId}")
            ->assertOk()
            ->assertJsonPath('success', true);

        // Deleting referenced platform returns 409 Conflict instead of 500
        $this->withToken($token)
            ->deleteJson("/api/platforms/{$platformId}")
            ->assertStatus(409)
            ->assertJsonPath('success', false);
    }
}
