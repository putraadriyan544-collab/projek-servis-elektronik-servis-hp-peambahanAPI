<?php

namespace Tests\Feature\Admin;

use App\Models\PengaturanPersentase;
use App\Models\User;
use Database\Seeders\PengaturanPersentaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengaturanPersentaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_is_idempotent_and_does_not_overwrite_changed_settings(): void
    {
        $this->seed(PengaturanPersentaseSeeder::class);

        $pengaturan = PengaturanPersentase::firstOrFail();
        $this->assertSame(35, $pengaturan->persentase_jasa);

        $pengaturan->update(['persentase_jasa' => 40]);

        $this->seed(PengaturanPersentaseSeeder::class);

        $this->assertSame(1, PengaturanPersentase::count());
        $this->assertSame(40, $pengaturan->fresh()->persentase_jasa);
    }

    public function test_admin_can_update_pengaturan_persentase(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put(route('admin.pengaturan.update'), [
                'persentase_jasa' => 40,
                'komisi_teknisi' => 70,
                'komisi_layanan' => 30,
                'kr_teknisi' => 25,
                'kr_layanan' => 75,
                'kb_teknisi' => 60,
                'kb_layanan' => 40,
                'kk_teknisi' => 0,
                'kk_layanan' => 100,
            ])
            ->assertRedirect(route('admin.pengaturan.index'));

        $pengaturan = PengaturanPersentase::firstOrFail();
        $this->assertSame(40, $pengaturan->persentase_jasa);
        $this->assertSame(70, $pengaturan->komisi_teknisi);
        $this->assertSame($admin->id, $pengaturan->updated_by);
    }

    public function test_percentages_that_do_not_sum_to_100_are_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->from(route('admin.pengaturan.index'))
            ->put(route('admin.pengaturan.update'), [
                'persentase_jasa' => 35,
                'komisi_teknisi' => 80,
                'komisi_layanan' => 30,
                'kr_teknisi' => 20,
                'kr_layanan' => 80,
                'kb_teknisi' => 50,
                'kb_layanan' => 50,
                'kk_teknisi' => 0,
                'kk_layanan' => 100,
            ])
            ->assertSessionHasErrors('komisi_teknisi');
    }
}
