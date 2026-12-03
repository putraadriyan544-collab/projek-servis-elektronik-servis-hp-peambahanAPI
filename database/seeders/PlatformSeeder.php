<?php

namespace Database\Seeders;

use App\Models\Platform;
use Illuminate\Database\Seeder;

class PlatformSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Android', 'iOS'] as $nama) {
            Platform::firstOrCreate(['nama' => $nama]);
        }
    }
}
