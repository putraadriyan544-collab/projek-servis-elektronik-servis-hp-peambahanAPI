<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_whatsapp_is_required_for_pelanggan_registration(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Pelanggan Tanpa WA',
            'email' => 'nowa@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('whatsapp');
        $this->assertGuest();
    }

    public function test_new_pelanggan_can_register_and_receives_pelanggan_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'whatsapp' => '081234567890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('pelanggan.dashboard', absolute: false));

        $user = User::where('email', 'dewi@example.com')->firstOrFail();
        $this->assertSame('081234567890', $user->whatsapp);
        $this->assertFalse($user->must_change_password);
        $this->assertTrue($user->hasRole('pelanggan'));
    }

    public function test_role_input_from_client_is_ignored_during_registration(): void
    {
        $this->post('/register', [
            'name' => 'Pelanggan Iseng',
            'email' => 'iseng@example.com',
            'whatsapp' => '081234567891',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'iseng@example.com')->firstOrFail();
        $this->assertTrue($user->hasRole('pelanggan'));
        $this->assertFalse($user->hasRole('admin'));
    }

    public function test_registration_endpoint_is_rate_limited(): void
    {
        for ($i = 0; $i < 6; $i++) {
            $this->post('/register', [
                'name' => 'Invalid',
                'email' => 'not-an-email',
            ]);
        }

        $this->post('/register', [
            'name' => 'Invalid',
            'email' => 'not-an-email',
        ])->assertStatus(429);
    }
}
