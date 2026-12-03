<?php

namespace Tests\Feature\Admin;

use App\Enums\JabatanTeknisi;
use App\Enums\KategoriServis;
use App\Models\TipeHp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ManajemenAkunTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_teknisi_with_jabatan_and_temporary_password(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.akun.store'), [
            'role' => 'teknisi',
            'name' => 'Fajar Nugroho',
            'email' => 'fajar@hidayah.test',
            'jabatan' => JabatanTeknisi::Senior->value,
            'password' => 'TempTeknisi123',
        ]);

        $response->assertRedirect(route('admin.akun.index'));

        $teknisi = User::where('email', 'fajar@hidayah.test')->firstOrFail();
        $this->assertTrue($teknisi->hasRole('teknisi'));
        $this->assertSame(JabatanTeknisi::Senior, $teknisi->jabatan);
        $this->assertTrue($teknisi->must_change_password);
        $this->assertTrue(Hash::check('TempTeknisi123', $teknisi->password));
    }

    public function test_admin_can_create_pelanggan_with_required_whatsapp(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.akun.index'))
            ->post(route('admin.akun.store'), [
                'role' => 'pelanggan',
                'name' => 'Tanpa WA',
                'email' => 'tanpawa@example.com',
                'password' => 'TempPass123',
            ])
            ->assertSessionHasErrors('whatsapp');

        $this->actingAs($admin)->post(route('admin.akun.store'), [
            'role' => 'pelanggan',
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'whatsapp' => '081234567890',
            'password' => 'TempPass123',
        ])->assertRedirect(route('admin.akun.index'));

        $pelanggan = User::where('email', 'dewi@example.com')->firstOrFail();
        $this->assertTrue($pelanggan->hasRole('pelanggan'));
        $this->assertSame('081234567890', $pelanggan->whatsapp);
        $this->assertTrue($pelanggan->must_change_password);
    }

    public function test_admin_can_update_account_and_filter_by_role(): void
    {
        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi(JabatanTeknisi::Junior)->create(['name' => 'Teknisi Lama']);
        User::factory()->pelanggan()->create(['name' => 'Pelanggan Satu']);

        $this->actingAs($admin)
            ->get(route('admin.akun.index', ['role' => 'teknisi']))
            ->assertOk()
            ->assertSee('Teknisi Lama')
            ->assertDontSee('Pelanggan Satu');

        $this->actingAs($admin)
            ->put(route('admin.akun.update', $teknisi), [
                'name' => 'Teknisi Master Baru',
                'email' => $teknisi->email,
                'jabatan' => JabatanTeknisi::Master->value,
            ])
            ->assertRedirect(route('admin.akun.index'));

        $this->assertSame(JabatanTeknisi::Master, $teknisi->fresh()->jabatan);
    }

    public function test_non_admin_cannot_manage_accounts(): void
    {
        $teknisi = User::factory()->teknisi()->create();

        $this->actingAs($teknisi)->post(route('admin.akun.store'), [])->assertForbidden();
    }

    public function test_admin_can_toggle_akun_status_and_inactive_user_cannot_login_or_be_selected_for_servis(): void
    {
        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi()->create(['name' => 'Teknisi Nonaktif']);
        $pelanggan = User::factory()->pelanggan()->create(['name' => 'Pelanggan Nonaktif']);
        $teknisiAktif = User::factory()->teknisi()->create(['name' => 'Teknisi Aktif']);
        $pelangganAktif = User::factory()->pelanggan()->create(['name' => 'Pelanggan Aktif']);
        $tipeHp = TipeHp::factory()->create();

        // Admin menonaktifkan teknisi dan pelanggan
        $this->actingAs($admin)->patch(route('admin.akun.toggle-status', $teknisi))->assertRedirect();
        $this->actingAs($admin)->patch(route('admin.akun.toggle-status', $pelanggan))->assertRedirect();

        $this->assertFalse($teknisi->fresh()->is_active);
        $this->assertFalse($pelanggan->fresh()->is_active);

        // Akun admin lain tidak boleh dinonaktifkan lewat endpoint ini
        $adminLain = User::factory()->admin()->create();
        $this->actingAs($admin)->patch(route('admin.akun.toggle-status', $adminLain))->assertForbidden();

        // Akun nonaktif tidak bisa login
        auth()->logout();
        $this->post('/login', [
            'email' => $teknisi->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        // Pada halaman penerimaan servis, akun nonaktif tidak muncul
        $this->actingAs($admin)
            ->get(route('admin.servis.create'))
            ->assertOk()
            ->assertSee('Teknisi Aktif')
            ->assertSee('Pelanggan Aktif')
            ->assertDontSee('Teknisi Nonaktif')
            ->assertDontSee('Pelanggan Nonaktif');

        // POST penerimaan servis dengan pelanggan/teknisi nonaktif ditolak server
        $this->actingAs($admin)
            ->post(route('admin.servis.store'), [
                'tipe_hp_id' => $tipeHp->id,
                'pelanggan_mode' => 'existing',
                'pelanggan_id' => $pelanggan->id,
                'teknisi_id' => $teknisi->id,
                'kategori' => KategoriServis::Ringan->value,
                'keluhan' => 'Mati total',
                'kondisi_awal' => 'Mulus',
                'estimasi_diagnosa_at' => now()->addDay()->toDateString(),
                'estimasi_perbaikan_at' => now()->addDays(2)->toDateString(),
            ])
            ->assertSessionHasErrors(['pelanggan_id', 'teknisi_id']);

        // Aktifkan kembali -> bisa login lagi
        $this->actingAs($admin)->patch(route('admin.akun.toggle-status', $teknisi))->assertRedirect();
        $this->assertTrue($teknisi->fresh()->is_active);

        auth()->logout();
        $this->post('/login', [
            'email' => $teknisi->email,
            'password' => 'password',
        ])->assertRedirect();
        $this->assertAuthenticatedAs($teknisi);
    }
}
