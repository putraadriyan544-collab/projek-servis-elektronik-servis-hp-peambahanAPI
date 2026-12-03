<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with required baseline data only.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            AdminAwalSeeder::class,
            PengaturanPersentaseSeeder::class,
            PlatformSeeder::class,
            LandingFaqSeeder::class,
            DemoTokoSeeder::class,
        ]);
    }
}
