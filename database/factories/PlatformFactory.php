<?php

namespace Database\Factories;

use App\Models\Platform;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Platform>
 */
class PlatformFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->unique()->randomElement(['Android', 'iOS', 'HarmonyOS', 'Lainnya']).' '.fake()->unique()->numerify('##'),
        ];
    }
}
