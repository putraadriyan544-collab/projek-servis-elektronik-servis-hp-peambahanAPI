<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminAwalSeeder extends Seeder
{
    public function run(): void
    {
        $config = config('hidayah.admin_initial', []);
        $email = trim((string) ($config['email'] ?? ''));
        $password = (string) ($config['password'] ?? '');
        $name = trim((string) ($config['name'] ?? 'Administrator'));

        if ($email === '' || $password === '') {
            $this->command?->warn('AdminAwalSeeder dilewati: ADMIN_INITIAL_EMAIL atau ADMIN_INITIAL_PASSWORD belum diisi di konfigurasi lokal.');

            return;
        }

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name !== '' ? $name : 'Administrator',
                'password' => Hash::make($password),
                'must_change_password' => true,
            ],
        );

        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }
    }
}
