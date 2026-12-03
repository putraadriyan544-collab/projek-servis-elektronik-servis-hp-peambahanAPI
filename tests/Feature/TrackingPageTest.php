<?php

namespace Tests\Feature;

use App\Models\LandingFaq;
use App\Models\Merk;
use App\Models\PengaturanLandingPage;
use App\Models\Platform;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class TrackingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_tracking_cepat_page_is_publicly_accessible_without_login(): void
    {
        $this->get('/')->assertOk()->assertSee('Cek Status Servis Cepat');
        $this->get('/tracking')
            ->assertOk()
            ->assertSee('Cek Status Servis Cepat')
            ->assertSee('Kode Service')
            ->assertDontSee('Manajemen Akun')
            ->assertDontSee('Daftar Tugas')
            ->assertDontSee('Servis Saya');
    }

    public function test_user_with_temporary_password_can_still_view_public_tracking_page(): void
    {
        $user = User::factory()->pelanggan()->mustChangePassword()->create();

        $this->actingAs($user)
            ->get('/tracking')
            ->assertOk()
            ->assertSee('Cek Status Servis Cepat');
    }

    public function test_landing_page_displays_dynamic_admin_settings_and_active_android_ios_brands(): void
    {
        $android = Platform::query()->firstOrCreate(['nama' => 'Android']);
        $ios = Platform::query()->firstOrCreate(['nama' => 'iOS']);
        $other = Platform::query()->firstOrCreate(['nama' => 'Tablet']);

        Merk::query()->create(['platform_id' => $android->id, 'nama' => 'Samsung', 'is_active' => true]);
        Merk::query()->create(['platform_id' => $ios->id, 'nama' => 'iPhone', 'is_active' => true]);
        Merk::query()->create(['platform_id' => $android->id, 'nama' => 'MerkNonaktif', 'is_active' => false]);
        Merk::query()->create(['platform_id' => $other->id, 'nama' => 'MerkLain', 'is_active' => true]);

        LandingFaq::query()->create([
            'pertanyaan' => 'Apakah ada garansi servis?',
            'jawaban' => 'Ya, tersedia garansi resmi toko.',
        ]);

        PengaturanLandingPage::query()->create([
            'instagram_url' => 'https://instagram.com/hidayahservice',
            'tiktok_url' => 'https://tiktok.com/@hidayahservice',
            'whatsapp_url' => 'https://wa.me/6281234567890',
            'nomor_telepon' => '081234567890',
            'alamat_workshop' => 'Jl. Merdeka No. 99, Malang',
            'hari_buka' => 'Senin',
            'jam_buka' => '09:00',
            'hari_tutup' => 'Sabtu',
            'jam_tutup' => '21:00',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Samsung')
            ->assertSee('iPhone')
            ->assertDontSee('MerkNonaktif')
            ->assertDontSee('MerkLain')
            ->assertSee('Apakah ada garansi servis?')
            ->assertSee('Ya, tersedia garansi resmi toko.')
            ->assertSee('https://instagram.com/hidayahservice')
            ->assertSee('https://tiktok.com/@hidayahservice')
            ->assertSee('https://wa.me/6281234567890')
            ->assertSee('081234567890')
            ->assertSee('Jl. Merdeka No. 99, Malang')
            ->assertSee('Senin – Sabtu: 09:00 – 21:00 WIB')
            ->assertDontSee('Facebook HidayahService');
    }

    public function test_guest_is_not_a_spatie_role(): void
    {
        $this->assertFalse(Role::where('name', 'guest')->exists());
    }
}
