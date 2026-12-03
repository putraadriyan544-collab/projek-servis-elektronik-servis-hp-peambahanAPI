<?php

namespace Tests\Feature\Seeder;

use App\Models\User;
use Database\Seeders\AdminAwalSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RoleAndAdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_permission_seeder_is_idempotent(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $this->seed(RolePermissionSeeder::class);

        $this->assertSame(3, Role::count());
        $this->assertTrue(Role::where('name', 'admin')->exists());
        $this->assertTrue(Role::where('name', 'teknisi')->exists());
        $this->assertTrue(Role::where('name', 'pelanggan')->exists());
    }

    public function test_admin_awal_seeder_creates_initial_admin_and_does_not_overwrite_password(): void
    {
        config([
            'hidayah.admin_initial' => [
                'name' => 'Pemilik Toko',
                'email' => 'admin@hidayah.test',
                'password' => 'TempPass123!',
            ],
        ]);

        $this->seed(RolePermissionSeeder::class);
        $this->seed(AdminAwalSeeder::class);

        $admin = User::where('email', 'admin@hidayah.test')->firstOrFail();
        $this->assertTrue($admin->must_change_password);
        $this->assertTrue($admin->hasRole('admin'));
        $this->assertTrue(Hash::check('TempPass123!', $admin->password));

        $admin->forceFill([
            'password' => Hash::make('ChangedPass456!'),
            'must_change_password' => false,
        ])->save();

        $this->seed(AdminAwalSeeder::class);

        $admin->refresh();
        $this->assertSame(1, User::where('email', 'admin@hidayah.test')->count());
        $this->assertFalse($admin->must_change_password);
        $this->assertTrue(Hash::check('ChangedPass456!', $admin->password));
    }
}
