<?php

namespace Database\Factories;

use App\Models\Merk;
use App\Models\TipeHp;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TipeHp>
 */
class TipeHpFactory extends Factory
{
    public function definition(): array
    {
        return [
            'merk_id' => Merk::factory(),
            'nama' => 'Seri '.fake()->unique()->bothify('??-###'),
        ];
    }
}
