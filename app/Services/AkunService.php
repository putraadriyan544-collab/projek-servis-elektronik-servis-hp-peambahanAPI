<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AkunService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function createAccount(array $data): User
    {
        return DB::transaction(function () use ($data): User {
            $roleName = $data['role'];
            Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'whatsapp' => $data['whatsapp'] ?? null,
                'jabatan' => $roleName === 'teknisi' ? $data['jabatan'] : null,
                'sisa_potongan' => 0,
                'password' => Hash::make($data['password']),
                'must_change_password' => true,
            ]);

            $user->assignRole($roleName);

            return $user;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateAccount(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data): User {
            $payload = [
                'name' => $data['name'],
                'email' => $data['email'],
                'whatsapp' => $data['whatsapp'] ?? $user->whatsapp,
            ];

            if ($user->hasRole('teknisi')) {
                $payload['jabatan'] = $data['jabatan'];
            }

            if (! empty($data['password'])) {
                $payload['password'] = Hash::make($data['password']);
                $payload['must_change_password'] = true;
            }

            $user->update($payload);

            return $user->fresh();
        });
    }
}
