<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ForcePasswordChangeTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_with_temporary_password_is_redirected_to_force_password_change(): void
    {
        $user = User::factory()->mustChangePassword()->create();

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('password.force.edit'));

        $this->actingAs($user)
            ->get('/profile')
            ->assertRedirect(route('password.force.edit'));
    }

    public function test_user_with_temporary_password_can_still_logout(): void
    {
        $user = User::factory()->mustChangePassword()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_new_password_cannot_match_temporary_password(): void
    {
        $user = User::factory()->mustChangePassword()->create();

        $response = $this->actingAs($user)
            ->from(route('password.force.edit'))
            ->put(route('password.force.update'), [
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

        $response->assertSessionHasErrors('password');
        $this->assertTrue($user->fresh()->must_change_password);
    }

    public function test_user_can_update_temporary_password_and_access_dashboard(): void
    {
        $user = User::factory()->pelanggan()->mustChangePassword()->create();

        $response = $this->actingAs($user)
            ->put(route('password.force.update'), [
                'password' => 'new-secure-password',
                'password_confirmation' => 'new-secure-password',
            ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard'));

        $user->refresh();
        $this->assertFalse($user->must_change_password);
        $this->assertTrue(Hash::check('new-secure-password', $user->password));

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertRedirect(route('pelanggan.dashboard'));
    }

    public function test_user_without_temporary_password_is_redirected_away_from_force_password_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('password.force.edit'))
            ->assertRedirect(route('dashboard'));
    }
}
