<?php

namespace Database\Factories;

use App\Models\Merk;
use App\Models\Platform;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Merk>
 */
class MerkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'platform_id' => Platform::factory(),
            'nama' => fake()->unique()->company(),
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
