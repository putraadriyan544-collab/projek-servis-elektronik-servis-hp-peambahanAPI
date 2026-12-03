<?php

namespace Tests\Feature\Seeder;

use App\Models\Merk;
use App\Models\Sparepart;
use App\Models\TipeHp;
use App\Models\User;
use Database\Seeders\DemoTokoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoTokoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_toko_seeder_mengisi_akun_dan_katalog_secara_idempoten(): void
    {
        $this->seed(DemoTokoSeeder::class);
        $this->seed(DemoTokoSeeder::class);

        $this->assertSame(1, User::role('admin')->count());
        $this->assertSame(3, User::role('teknisi')->count());
        $this->assertSame(5, User::role('pelanggan')->count());

        $this->assertGreaterThanOrEqual(6, Merk::count());
        $this->assertGreaterThanOrEqual(15, TipeHp::count());
        $this->assertSame(10, Sparepart::count());

        $owner = User::where('email', 'owner@hidayahservice.test')->firstOrFail();
        $this->assertFalse($owner->must_change_password);
    }
}
