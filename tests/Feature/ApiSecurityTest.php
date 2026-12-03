<?php

namespace Tests\Feature;

use App\Enums\KategoriServis;
use App\Models\LaporanKerusakan;
use App\Models\Merk;
use App\Models\Platform;
use App\Models\Servis;
use App\Models\Sparepart;
use App\Models\TipeHp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ApiSecurityTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $teknisiA;

    private User $teknisiB;

    private User $pelangganA;

    private User $pelangganB;

    private TipeHp $tipeHp;

    private Sparepart $sparepart;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['admin', 'teknisi', 'pelanggan'] as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }

        $this->admin = User::factory()->create(['is_active' => true]);
        $this->admin->assignRole('admin');

        $this->teknisiA = User::factory()->create(['is_active' => true]);
        $this->teknisiA->assignRole('teknisi');

        $this->teknisiB = User::factory()->create(['is_active' => true]);
        $this->teknisiB->assignRole('teknisi');

        $this->pelangganA = User::factory()->create(['is_active' => true]);
        $this->pelangganA->assignRole('pelanggan');

        $this->pelangganB = User::factory()->create(['is_active' => true]);
        $this->pelangganB->assignRole('pelanggan');

        $platform = Platform::create(['nama' => 'Android']);
        $merk = Merk::create(['platform_id' => $platform->id, 'nama' => 'Samsung', 'is_active' => true]);
        $this->tipeHp = TipeHp::create(['merk_id' => $merk->id, 'nama' => 'Galaxy A54']);
        $this->sparepart = Sparepart::create([
            'nama' => 'LCD A54',
            'harga_beli' => 400000,
            'harga_jual' => 600000,
            'stok' => 5,
            'stok_minimum' => 1,
        ]);
    }

    private function createServis(User $pelanggan, User $teknisi, string $kode): Servis
    {
        return Servis::create([
            'kode_service' => $kode,
            'pelanggan_id' => $pelanggan->id,
            'teknisi_id' => $teknisi->id,
            'admin_penerima_id' => $this->admin->id,
            'tipe_hp_id' => $this->tipeHp->id,
            'kategori' => KategoriServis::Ringan,
            'keluhan' => 'Layar pecah',
            'kondisi_awal' => 'Menyala',
            'estimasi_diagnosa_at' => '2026-12-04',
            'estimasi_perbaikan_at' => '2026-12-05',
            'tahap' => 'diagnosa',
            'persentase_jasa_snapshot' => 35,
            'komisi_teknisi_snapshot' => 75,
            'komisi_layanan_snapshot' => 25,
            'kr_teknisi_snapshot' => 20,
            'kr_layanan_snapshot' => 80,
            'kb_teknisi_snapshot' => 50,
            'kb_layanan_snapshot' => 50,
            'kk_teknisi_snapshot' => 0,
            'kk_layanan_snapshot' => 100,
        ]);
    }

    public function test_non_admin_cannot_access_admin_only_api_endpoints(): void
    {
        $pelangganToken = $this->pelangganA->createToken('p')->plainTextToken;
        $teknisiToken = $this->teknisiA->createToken('t')->plainTextToken;

        foreach ([$pelangganToken, $teknisiToken] as $token) {
            $this->withToken($token)->getJson('/api/users')->assertForbidden();
            $this->withToken($token)->postJson('/api/users', [
                'name' => 'Fake Admin',
                'email' => 'fake@test.local',
                'password' => 'password123',
                'role' => 'admin',
            ])->assertForbidden();
            $this->withToken($token)->getJson('/api/platforms')->assertForbidden();
            $this->withToken($token)->getJson('/api/pengaturan-persentases')->assertForbidden();
        }
    }

    public function test_idor_protection_on_servis_and_laporan_kerusakan(): void
    {
        $servisA = $this->createServis($this->pelangganA, $this->teknisiA, 'SRV-SEC-001');
        $servisB = $this->createServis($this->pelangganB, $this->teknisiB, 'SRV-SEC-002');

        $laporan = LaporanKerusakan::create([
            'servis_id' => $servisA->id,
            'sparepart_id' => $this->sparepart->id,
            'teknisi_id' => $this->teknisiA->id,
            'jumlah' => 1,
            'harga_beli_snapshot' => 400000,
            'total_kerugian_modal' => 400000,
            'kronologi' => 'Retak',
            'foto_path' => 'kerusakan/test.jpg',
        ]);

        $tokenPelangganA = $this->pelangganA->createToken('pa')->plainTextToken;
        $tokenTeknisiA = $this->teknisiA->createToken('ta')->plainTextToken;

        // Pelanggan A hanya bisa melihat servis miliknya, tidak boleh milik Pelanggan B
        $this->withToken($tokenPelangganA)->getJson("/api/servis/{$servisA->id}")->assertOk();
        $this->withToken($tokenPelangganA)->getJson("/api/servis/{$servisB->id}")->assertForbidden();
        $this->withToken($tokenPelangganA)->putJson("/api/servis/{$servisA->id}", ['total_tagihan' => 0])->assertForbidden();
        $this->withToken($tokenPelangganA)->getJson('/api/servis')->assertOk()->assertJsonPath('meta.total', 1);

        // Pelanggan A tidak boleh melihat laporan kerusakan internal teknisi
        $this->withToken($tokenPelangganA)->getJson("/api/laporan-kerusakans/{$laporan->id}")->assertForbidden();
        $this->withToken($tokenPelangganA)->getJson('/api/laporan-kerusakans')->assertOk()->assertJsonPath('meta.total', 0);

        // Teknisi A hanya bisa melihat servis miliknya, tidak boleh milik Teknisi B
        $this->withToken($tokenTeknisiA)->getJson("/api/servis/{$servisA->id}")->assertOk();
        $this->withToken($tokenTeknisiA)->getJson("/api/servis/{$servisB->id}")->assertForbidden();
    }

    public function test_actor_spoofing_is_ignored_on_api_store(): void
    {
        $adminToken = $this->admin->createToken('admin')->plainTextToken;

        $response = $this->withToken($adminToken)->postJson('/api/servis', [
            'pelanggan_id' => $this->pelangganA->id,
            'teknisi_id' => $this->teknisiA->id,
            'admin_penerima_id' => $this->pelangganB->id,
            'tipe_hp_id' => $this->tipeHp->id,
            'kategori' => 'ringan',
            'keluhan' => 'Mati total',
            'kondisi_awal' => 'Lecet',
            'estimasi_diagnosa_at' => '2026-12-04',
            'estimasi_perbaikan_at' => '2026-12-05',
        ])->assertCreated();

        $response->assertJsonPath('data.admin_penerima_id', $this->admin->id);
    }

    public function test_landing_page_api_rejects_javascript_url_scheme(): void
    {
        $adminToken = $this->admin->createToken('admin')->plainTextToken;

        $this->withToken($adminToken)->postJson('/api/pengaturan-landing-pages', [
            'whatsapp_url' => 'javascript:alert(1)',
            'instagram_url' => 'https://instagram.com/toko',
        ])->assertUnprocessable()->assertJsonValidationErrors(['whatsapp_url']);
    }

    public function test_api_login_is_rate_limited(): void
    {
        User::factory()->create([
            'email' => 'ratelimit@test.local',
            'password' => Hash::make('correct-password'),
            'is_active' => true,
        ]);

        for ($i = 0; $i < 6; $i++) {
            $this->postJson('/api/login', [
                'email' => 'ratelimit@test.local',
                'password' => 'wrong-password',
            ])->assertUnauthorized();
        }

        $this->postJson('/api/login', [
            'email' => 'ratelimit@test.local',
            'password' => 'wrong-password',
        ])->assertStatus(429);
    }
}
