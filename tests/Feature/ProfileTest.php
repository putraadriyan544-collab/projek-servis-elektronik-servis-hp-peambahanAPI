<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated_without_changing_email(): void
    {
        $user = User::factory()->create();
        $originalEmail = $user->email;

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'changed@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame($originalEmail, $user->email);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_email_edit_is_disabled_for_all_roles(): void
    {
        foreach (['admin', 'teknisi', 'pelanggan'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
            $user = User::factory()->create();
            $user->assignRole($roleName);
            $originalEmail = $user->email;

            $this->actingAs($user)
                ->get('/profile')
                ->assertOk()
                ->assertSee($originalEmail)
                ->assertDontSee('name="email"', false);

            $this->actingAs($user)
                ->patch('/profile', [
                    'name' => 'Nama Baru',
                    'email' => "baru-{$roleName}@example.com",
                ])
                ->assertSessionHasNoErrors()
                ->assertRedirect('/profile');

            $this->assertSame('Nama Baru', $user->fresh()->name);
            $this->assertSame($originalEmail, $user->fresh()->email);
        }
    }

    public function test_account_deletion_is_disabled_for_all_roles(): void
    {
        foreach (['admin', 'teknisi', 'pelanggan'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
            $user = User::factory()->create();
            $user->assignRole($roleName);

            $this->actingAs($user)
                ->get('/profile')
                ->assertOk()
                ->assertDontSee('delete-user-form')
                ->assertDontSee('Hapus Akun');

            $this->actingAs($user)
                ->delete('/profile', [
                    'password' => 'password',
                ])
                ->assertStatus(405);

            $this->assertNotNull($user->fresh());
        }
    }
}
