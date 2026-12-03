<?php

namespace Tests\Feature;

use App\Enums\JabatanTeknisi;
use App\Enums\KategoriServis;
use App\Enums\TahapServis;
use App\Models\Merk;
use App\Models\PengaturanPersentase;
use App\Models\Servis;
use App\Models\TipeHp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PenerimaanServisTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_receive_service_with_new_customer_and_temporary_password_shown_once(): void
    {
        Storage::fake('local');

        $admin = User::factory()->admin()->create();
        $teknisi = User::factory()->teknisi(JabatanTeknisi::Senior)->create();
        $tipe = TipeHp::factory()->create();
        PengaturanPersentase::create([
            'persentase_jasa' => 40,
            'komisi_teknisi' => 70,
            'komisi_layanan' => 30,
            'kr_teknisi' => 20,
            'kr_layanan' => 80,
            'kb_teknisi' => 50,
            'kb_layanan' => 50,
            'kk_teknisi' => 0,
            'kk_layanan' => 100,
        ]);

        $response = $this->actingAs($admin)->post(route('admin.servis.store'), [
            'tipe_hp_id' => $tipe->id,
            'pelanggan_mode' => 'new',
            'pelanggan_name' => 'Siti Pelanggan',
            'pelanggan_email' => 'siti@example.com',
            'pelanggan_whatsapp' => '081234567899',
            'teknisi_id' => $teknisi->id,
            'kategori' => KategoriServis::Berat->value,
            'keluhan' => 'Mati total',
            'kondisi_awal' => 'Lecet halus di bezel',
            'foto_awal' => UploadedFile::fake()->image('awal.jpg'),
            'estimasi_diagnosa_at' => now()->addDay()->toDateString(),
            'estimasi_perbaikan_at' => now()->addDays(3)->toDateString(),
            'estimasi_nominal' => 'Rp 400.000 - Rp 700.000',
        ]);

        $pelanggan = User::where('email', 'siti@example.com')->firstOrFail();
        $this->assertTrue($pelanggan->hasRole('pelanggan'));
        $this->assertTrue($pelanggan->must_change_password);
        $this->assertSame('081234567899', $pelanggan->whatsapp);

        $servis = Servis::where('pelanggan_id', $pelanggan->id)->firstOrFail();
        $this->assertSame(TahapServis::Diagnosa, $servis->tahap);
        $this->assertSame(40, $servis->persentase_jasa_snapshot);
        $this->assertSame(70, $servis->komisi_teknisi_snapshot);
        $this->assertNotNull($servis->foto_awal_path);
        Storage::disk('local')->assertExists($servis->foto_awal_path);

        $response->assertRedirect(route('admin.servis.struk-awal', $servis));

        $tempPassword = session('temporary_password_once');
        $this->assertNotEmpty($tempPassword);
        $this->assertTrue(Hash::check($tempPassword, $pelanggan->password));

        // Cetak pertama tampilkan password sementara
        $this->actingAs($admin)
            ->get(route('admin.servis.struk-awal', $servis))
            ->assertOk()
            ->assertSee($tempPassword);

        // Cetak ulang tidak menampilkan password sementara lagi
        $this->actingAs($admin)
            ->get(route('admin.servis.struk-awal', $servis))
            ->assertOk()
            ->assertDontSee($tempPassword)
            ->assertSee('Tidak ditampilkan ulang');

        // Reset password sementara membuat password baru dan tampil sekali lagi
        $resetResponse = $this->actingAs($admin)->post(route('admin.servis.reset-password-pelanggan', $servis));
        $resetResponse->assertRedirect(route('admin.servis.struk-awal', $servis));
        $newTempPassword = session('temporary_password_once');
        $this->assertNotEmpty($newTempPassword);
        $this->assertNotSame($tempPassword, $newTempPassword);
        $this->assertTrue(Hash::check($newTempPassword, $pelanggan->fresh()->password));
    }

    public function test_inactive_merk_cannot_be_selected_for_service_intake(): void
    {
        $admin = User::factory()->admin()->create();
        $pelanggan = User::factory()->pelanggan()->create();
        $teknisi = User::factory()->teknisi()->create();
        $merkNonaktif = Merk::factory()->inactive()->create();
        $tipe = TipeHp::factory()->create(['merk_id' => $merkNonaktif->id]);

        $this->actingAs($admin)
            ->post(route('admin.servis.store'), [
                'tipe_hp_id' => $tipe->id,
                'pelanggan_mode' => 'existing',
                'pelanggan_id' => $pelanggan->id,
                'teknisi_id' => $teknisi->id,
                'kategori' => KategoriServis::Ringan->value,
                'keluhan' => 'Baterai cepat habis',
                'kondisi_awal' => 'Mulus',
                'estimasi_diagnosa_at' => now()->addDay()->toDateString(),
                'estimasi_perbaikan_at' => now()->addDays(2)->toDateString(),
            ])
            ->assertSessionHasErrors('tipe_hp_id');
    }

    public function test_private_initial_photo_is_protected_by_servis_policy(): void
    {
        Storage::fake('local');
        $path = Storage::disk('local')->putFile('servis/awal', UploadedFile::fake()->image('unit.jpg'));

        $admin = User::factory()->admin()->create();
        $teknisiPemilik = User::factory()->teknisi()->create();
        $teknisiLain = User::factory()->teknisi()->create();
        $pelangganPemilik = User::factory()->pelanggan()->create();
        $pelangganLain = User::factory()->pelanggan()->create();

        $servis = Servis::factory()->create([
            'teknisi_id' => $teknisiPemilik->id,
            'pelanggan_id' => $pelangganPemilik->id,
            'foto_awal_path' => $path,
        ]);

        $this->get(route('servis.foto-awal', $servis))->assertRedirect(route('login'));
        $this->actingAs($admin)->get(route('servis.foto-awal', $servis))->assertOk();
        $this->actingAs($teknisiPemilik)->get(route('servis.foto-awal', $servis))->assertOk();
        $this->actingAs($pelangganPemilik)->get(route('servis.foto-awal', $servis))->assertOk();
        $this->actingAs($teknisiLain)->get(route('servis.foto-awal', $servis))->assertForbidden();
        $this->actingAs($pelangganLain)->get(route('servis.foto-awal', $servis))->assertForbidden();
    }
}
