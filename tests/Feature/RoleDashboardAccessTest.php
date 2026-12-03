<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleDashboardAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_admin_dashboard_only(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/teknisi/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/pelanggan/dashboard')->assertForbidden();
    }

    public function test_teknisi_can_access_teknisi_dashboard_only(): void
    {
        $teknisi = User::factory()->teknisi()->create();

        $this->actingAs($teknisi)->get('/dashboard')->assertRedirect(route('teknisi.dashboard'));
        $this->actingAs($teknisi)->get('/teknisi/dashboard')->assertOk();
        $this->actingAs($teknisi)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($teknisi)->get('/pelanggan/dashboard')->assertForbidden();
    }

    public function test_pelanggan_can_access_pelanggan_dashboard_only(): void
    {
        $pelanggan = User::factory()->pelanggan()->create();

        $this->actingAs($pelanggan)->get('/dashboard')->assertRedirect(route('pelanggan.dashboard'));
        $this->actingAs($pelanggan)->get('/pelanggan/dashboard')->assertOk();
        $this->actingAs($pelanggan)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($pelanggan)->get('/teknisi/dashboard')->assertForbidden();
    }

    public function test_user_without_role_is_forbidden_from_dashboards(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/teknisi/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/pelanggan/dashboard')->assertForbidden();
    }
}
