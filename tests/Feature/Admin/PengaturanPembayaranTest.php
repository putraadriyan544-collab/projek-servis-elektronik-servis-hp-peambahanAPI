<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusPembayaran;
use App\Models\PengaturanQris;
use App\Models\RekeningBank;
use App\Models\Servis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengaturanPembayaranTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_pengaturan_pembayaran_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.pengaturan-pembayaran.index'))
            ->assertOk()
            ->assertSee('Pengaturan Metode Pembayaran');
    }

    public function test_non_admin_cannot_access_pengaturan_pembayaran(): void
    {
        $pelanggan = User::factory()->pelanggan()->create();
        $teknisi = User::factory()->teknisi()->create();

        foreach ([$pelanggan, $teknisi] as $user) {
            $this->actingAs($user)
                ->get(route('admin.pengaturan-pembayaran.index'))
                ->assertForbidden();

            $this->actingAs($user)
                ->put(route('admin.pengaturan-pembayaran.qris.upsert'), [])
                ->assertForbidden();

            $this->actingAs($user)
                ->post(route('admin.pengaturan-pembayaran.rekening.store'), [])
                ->assertForbidden();
        }
    }

    public function test_admin_can_crud_single_qris_image_and_owner_name(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();

        // Create
        $file1 = UploadedFile::fake()->image('qris1.png', 300, 300);
        $this->actingAs($admin)
            ->put(route('admin.pengaturan-pembayaran.qris.upsert'), [
                'nama_pemilik' => 'HidayahService Store',
                'qris_image' => $file1,
            ])
            ->assertRedirect(route('admin.pengaturan-pembayaran.index'));

        $qris = PengaturanQris::firstOrFail();
        $this->assertSame('HidayahService Store', $qris->nama_pemilik);
        $this->assertSame($admin->id, $qris->updated_by);
        $firstPath = $qris->qris_path;
        Storage::disk('local')->assertExists($firstPath);

        // Update owner name without re-uploading image
        $this->actingAs($admin)
            ->put(route('admin.pengaturan-pembayaran.qris.upsert'), [
                'nama_pemilik' => 'HidayahService Official',
            ])
            ->assertRedirect(route('admin.pengaturan-pembayaran.index'));

        $qris->refresh();
        $this->assertSame('HidayahService Official', $qris->nama_pemilik);
        $this->assertSame($firstPath, $qris->qris_path);

        // Update image (replaces old file)
        $file2 = UploadedFile::fake()->image('qris2.jpg', 300, 300);
        $this->actingAs($admin)
            ->put(route('admin.pengaturan-pembayaran.qris.upsert'), [
                'nama_pemilik' => 'HidayahService Baru',
                'qris_image' => $file2,
            ])
            ->assertRedirect(route('admin.pengaturan-pembayaran.index'));

        $qris->refresh();
        $this->assertSame(1, PengaturanQris::count());
        $this->assertNotSame($firstPath, $qris->qris_path);
        Storage::disk('local')->assertMissing($firstPath);
        Storage::disk('local')->assertExists($qris->qris_path);

        // Delete
        $secondPath = $qris->qris_path;
        $this->actingAs($admin)
            ->delete(route('admin.pengaturan-pembayaran.qris.destroy'))
            ->assertRedirect(route('admin.pengaturan-pembayaran.index'));

        $this->assertSame(0, PengaturanQris::count());
        Storage::disk('local')->assertMissing($secondPath);
    }

    public function test_admin_can_crud_multiple_rekening_banks(): void
    {
        $admin = User::factory()->admin()->create();

        // Create 2 bank accounts
        $this->actingAs($admin)
            ->post(route('admin.pengaturan-pembayaran.rekening.store'), [
                'nama_bank' => 'BCA',
                'nomor_rekening' => '1112223334',
                'nama_pemilik' => 'Ahmad Hidayah',
            ])
            ->assertRedirect(route('admin.pengaturan-pembayaran.index'));

        $this->actingAs($admin)
            ->post(route('admin.pengaturan-pembayaran.rekening.store'), [
                'nama_bank' => 'BRI',
                'nomor_rekening' => '5556667778',
                'nama_pemilik' => 'Siti Aminah',
            ])
            ->assertRedirect(route('admin.pengaturan-pembayaran.index'));

        $this->assertSame(2, RekeningBank::count());

        $bca = RekeningBank::where('nama_bank', 'BCA')->firstOrFail();

        // Update
        $this->actingAs($admin)
            ->put(route('admin.pengaturan-pembayaran.rekening.update', $bca), [
                'nama_bank' => 'Bank BCA',
                'nomor_rekening' => '9998887776',
                'nama_pemilik' => 'Ahmad Hidayah Putra',
            ])
            ->assertRedirect(route('admin.pengaturan-pembayaran.index'));

        $bca->refresh();
        $this->assertSame('Bank BCA', $bca->nama_bank);
        $this->assertSame('9998887776', $bca->nomor_rekening);
        $this->assertSame('Ahmad Hidayah Putra', $bca->nama_pemilik);

        // Delete
        $this->actingAs($admin)
            ->delete(route('admin.pengaturan-pembayaran.rekening.destroy', $bca))
            ->assertRedirect(route('admin.pengaturan-pembayaran.index'));

        $this->assertSame(1, RekeningBank::count());
    }

    public function test_pelanggan_penyerahan_shows_payment_methods_when_unpaid_and_hides_when_lunas(): void
    {
        Storage::fake('local');
        $pelanggan = User::factory()->pelanggan()->create();

        $path = UploadedFile::fake()->image('qris-toko.png')->store('metode-pembayaran/qris', 'local');
        PengaturanQris::create([
            'nama_pemilik' => 'HidayahService QRIS',
            'qris_path' => $path,
        ]);

        RekeningBank::create([
            'nama_bank' => 'Mandiri',
            'nomor_rekening' => '1400012345678',
            'nama_pemilik' => 'Budi Santoso',
        ]);

        $servisBelumLunas = Servis::factory()->create([
            'pelanggan_id' => $pelanggan->id,
            'status_pembayaran' => StatusPembayaran::Dp,
        ]);

        $this->actingAs($pelanggan)
            ->get(route('pelanggan.servis.penyerahan', $servisBelumLunas))
            ->assertOk()
            ->assertSee('Di mohon untuk pelanggan segera membayar total tagihan service yang tertera dan konfirmasi pada admin apabila sudah membayar.')
            ->assertSee('Scan QRIS Toko')
            ->assertSee('HidayahService QRIS')
            ->assertSee('Mandiri')
            ->assertSee('1400012345678')
            ->assertSee('Budi Santoso');

        $this->actingAs($pelanggan)
            ->get(route('metode-pembayaran.qris'))
            ->assertOk();

        $servisLunas = Servis::factory()->create([
            'pelanggan_id' => $pelanggan->id,
            'status_pembayaran' => StatusPembayaran::Lunas,
        ]);

        $this->actingAs($pelanggan)
            ->get(route('pelanggan.servis.penyerahan', $servisLunas))
            ->assertOk()
            ->assertDontSee('Di mohon untuk pelanggan segera membayar total tagihan service yang tertera dan konfirmasi pada admin apabila sudah membayar.')
            ->assertDontSee('Scan QRIS Toko')
            ->assertDontSee('1400012345678');
    }
}
