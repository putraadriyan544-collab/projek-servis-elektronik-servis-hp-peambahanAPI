<?php

namespace Database\Factories;

use App\Enums\JabatanTeknisi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'whatsapp' => '08'.fake()->numerify('##########'),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'must_change_password' => false,
            'is_active' => true,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indicate that the user must change their password on first login.
     */
    public function mustChangePassword(): static
    {
        return $this->state(fn (array $attributes) => [
            'must_change_password' => true,
        ]);
    }

    public function admin(): static
    {
        return $this->afterCreating(function (User $user): void {
            Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
            $user->assignRole('admin');
        });
    }

    public function teknisi(JabatanTeknisi $jabatan = JabatanTeknisi::Junior): static
    {
        return $this->state(fn (array $attributes) => [
            'jabatan' => $jabatan,
            'sisa_potongan' => 0,
        ])->afterCreating(function (User $user): void {
            Role::firstOrCreate(['name' => 'teknisi', 'guard_name' => 'web']);
            $user->assignRole('teknisi');
        });
    }

    public function pelanggan(): static
    {
        return $this->afterCreating(function (User $user): void {
            Role::firstOrCreate(['name' => 'pelanggan', 'guard_name' => 'web']);
            $user->assignRole('pelanggan');
        });
    }
}
