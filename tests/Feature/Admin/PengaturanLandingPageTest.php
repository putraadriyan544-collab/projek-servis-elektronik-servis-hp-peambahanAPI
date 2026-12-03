<?php

namespace Tests\Feature\Admin;

use App\Models\LandingFaq;
use App\Models\PengaturanLandingPage;
use App\Models\User;
use Database\Seeders\LandingFaqSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengaturanLandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_pengaturan_landing_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.pengaturan-landing.index'))
            ->assertOk()
            ->assertSee('Pengaturan Landing Page')
            ->assertSee('Pertanyaan Seputar Servis (FAQ)')
            ->assertSee('Pengaturan Kontak')
            ->assertSee('Alamat Workshop')
            ->assertSee('Waktu Operasional');
    }

    public function test_non_admin_cannot_access_pengaturan_landing_page(): void
    {
        $pelanggan = User::factory()->pelanggan()->create();
        $teknisi = User::factory()->teknisi()->create();

        foreach ([$pelanggan, $teknisi] as $user) {
            $this->actingAs($user)
                ->get(route('admin.pengaturan-landing.index'))
                ->assertForbidden();

            $this->actingAs($user)
                ->post(route('admin.pengaturan-landing.faq.store'), [])
                ->assertForbidden();

            $this->actingAs($user)
                ->put(route('admin.pengaturan-landing.kontak.upsert'), [])
                ->assertForbidden();

            $this->actingAs($user)
                ->put(route('admin.pengaturan-landing.alamat.upsert'), [])
                ->assertForbidden();

            $this->actingAs($user)
                ->put(route('admin.pengaturan-landing.operasional.upsert'), [])
                ->assertForbidden();
        }
    }

    public function test_admin_can_crud_multiple_faqs(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.pengaturan-landing.faq.store'), [
                'pertanyaan' => 'Berapa lama estimasi servis?',
                'jawaban' => 'Sekitar 1 sampai 3 hari kerja tergantung ketersediaan part.',
            ])
            ->assertRedirect(route('admin.pengaturan-landing.index'));

        $this->actingAs($admin)
            ->post(route('admin.pengaturan-landing.faq.store'), [
                'pertanyaan' => 'Apakah ada garansi?',
                'jawaban' => 'Ya, kami memberikan garansi sesuai jenis perbaikan.',
            ])
            ->assertRedirect(route('admin.pengaturan-landing.index'));

        $this->assertSame(2, LandingFaq::count());

        $faq = LandingFaq::firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.pengaturan-landing.faq.update', $faq), [
                'pertanyaan' => 'Berapa lama pengerjaan servis?',
                'jawaban' => 'Rata-rata 1-2 hari kerja.',
            ])
            ->assertRedirect(route('admin.pengaturan-landing.index'));

        $faq->refresh();
        $this->assertSame('Berapa lama pengerjaan servis?', $faq->pertanyaan);
        $this->assertSame('Rata-rata 1-2 hari kerja.', $faq->jawaban);

        $this->actingAs($admin)
            ->delete(route('admin.pengaturan-landing.faq.destroy', $faq))
            ->assertRedirect(route('admin.pengaturan-landing.index'));

        $this->assertSame(1, LandingFaq::count());
    }

    public function test_admin_can_crud_kontak_and_validates_urls(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.pengaturan-landing.index'))
            ->put(route('admin.pengaturan-landing.kontak.upsert'), [
                'instagram_url' => 'bukan-url',
                'tiktok_url' => 'bukan-url',
                'whatsapp_url' => 'bukan-url',
                'nomor_telepon' => '08123456789',
            ])
            ->assertSessionHasErrors(['instagram_url', 'tiktok_url', 'whatsapp_url']);

        $this->actingAs($admin)
            ->put(route('admin.pengaturan-landing.kontak.upsert'), [
                'instagram_url' => 'https://instagram.com/hidayahservice',
                'tiktok_url' => 'https://tiktok.com/@hidayahservice',
                'whatsapp_url' => 'https://wa.me/628123456789',
                'nomor_telepon' => '08123456789',
            ])
            ->assertRedirect(route('admin.pengaturan-landing.index'));

        $landing = PengaturanLandingPage::firstOrFail();
        $this->assertSame('https://instagram.com/hidayahservice', $landing->instagram_url);
        $this->assertSame('https://tiktok.com/@hidayahservice', $landing->tiktok_url);
        $this->assertSame('https://wa.me/628123456789', $landing->whatsapp_url);
        $this->assertSame('08123456789', $landing->nomor_telepon);

        $this->actingAs($admin)
            ->delete(route('admin.pengaturan-landing.kontak.destroy'))
            ->assertRedirect(route('admin.pengaturan-landing.index'));

        $landing->refresh();
        $this->assertNull($landing->instagram_url);
        $this->assertNull($landing->tiktok_url);
        $this->assertNull($landing->whatsapp_url);
        $this->assertNull($landing->nomor_telepon);
    }

    public function test_admin_can_crud_alamat_workshop(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put(route('admin.pengaturan-landing.alamat.upsert'), [
                'alamat_workshop' => 'Jl. Soekarno Hatta No. 10, Malang',
            ])
            ->assertRedirect(route('admin.pengaturan-landing.index'));

        $landing = PengaturanLandingPage::firstOrFail();
        $this->assertSame('Jl. Soekarno Hatta No. 10, Malang', $landing->alamat_workshop);

        $this->actingAs($admin)
            ->delete(route('admin.pengaturan-landing.alamat.destroy'))
            ->assertRedirect(route('admin.pengaturan-landing.index'));

        $this->assertNull($landing->fresh()->alamat_workshop);
    }

    public function test_admin_can_crud_waktu_operasional_and_validates_inputs(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.pengaturan-landing.index'))
            ->put(route('admin.pengaturan-landing.operasional.upsert'), [
                'hari_buka' => 'HariSalah',
                'jam_buka' => '25:99',
                'hari_tutup' => 'Sabtu',
                'jam_tutup' => '21:00',
            ])
            ->assertSessionHasErrors(['hari_buka', 'jam_buka']);

        $this->actingAs($admin)
            ->put(route('admin.pengaturan-landing.operasional.upsert'), [
                'hari_buka' => 'Senin',
                'jam_buka' => '09:00',
                'hari_tutup' => 'Sabtu',
                'jam_tutup' => '21:00',
            ])
            ->assertRedirect(route('admin.pengaturan-landing.index'));

        $landing = PengaturanLandingPage::firstOrFail();
        $this->assertSame('Senin', $landing->hari_buka);
        $this->assertSame('09:00', $landing->jam_buka);
        $this->assertSame('Sabtu', $landing->hari_tutup);
        $this->assertSame('21:00', $landing->jam_tutup);

        $this->actingAs($admin)
            ->delete(route('admin.pengaturan-landing.operasional.destroy'))
            ->assertRedirect(route('admin.pengaturan-landing.index'));

        $landing->refresh();
        $this->assertNull($landing->hari_buka);
        $this->assertNull($landing->jam_buka);
        $this->assertNull($landing->hari_tutup);
        $this->assertNull($landing->jam_tutup);
    }

    public function test_landing_faq_seeder_is_idempotent(): void
    {
        $this->seed(LandingFaqSeeder::class);
        $this->assertSame(6, LandingFaq::count());

        $this->seed(LandingFaqSeeder::class);
        $this->assertSame(6, LandingFaq::count());
    }
}
