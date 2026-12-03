<?php

namespace Database\Factories;

use App\Models\Sparepart;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sparepart>
 */
class SparepartFactory extends Factory
{
    public function definition(): array
    {
        $hargaBeli = fake()->numberBetween(50, 500) * 1000;

        return [
            'nama' => 'Sparepart '.fake()->unique()->words(2, true),
            'harga_beli' => $hargaBeli,
            'harga_jual' => $hargaBeli + 100000,
            'stok' => 10,
            'stok_minimum' => 2,
        ];
    }
}
