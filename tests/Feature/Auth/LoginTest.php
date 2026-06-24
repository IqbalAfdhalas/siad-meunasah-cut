<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_form_renders(): void
    {
        $this->get(route('login'))->assertOk();
    }

    public function test_warga_logs_in_by_nik(): void
    {
        $warga = $this->warga(['nik' => '3201019999999999', 'password' => 'secret123']);

        $res = $this->post(route('login'), ['login' => '3201019999999999', 'password' => 'secret123']);

        $res->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($warga);
        $this->assertNotNull($warga->fresh()->last_login_at);
    }

    public function test_warga_logs_in_by_email(): void
    {
        $warga = $this->warga(['email' => 'login@test.com', 'password' => 'secret123']);

        $this->post(route('login'), ['login' => 'login@test.com', 'password' => 'secret123'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($warga);
    }

    public function test_admin_logs_in_by_username_to_admin_dashboard(): void
    {
        $admin = $this->admin(['username' => 'sekdes', 'password' => 'admin12345']);

        $this->post(route('login'), ['login' => 'sekdes', 'password' => 'admin12345'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_inactive_user_cannot_login(): void
    {
        $this->warga(['email' => 'mati@test.com', 'password' => 'secret123', 'aktif' => false]);

        $this->post(route('login'), ['login' => 'mati@test.com', 'password' => 'secret123'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_wrong_password_rejected(): void
    {
        $this->warga(['email' => 'salah@test.com', 'password' => 'secret123']);

        $this->post(route('login'), ['login' => 'salah@test.com', 'password' => 'WRONGpass1'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_login_requires_fields(): void
    {
        $this->post(route('login'), ['login' => '', 'password' => ''])
            ->assertSessionHasErrors(['login', 'password']);
    }

    public function test_user_can_logout(): void
    {
        $this->actingAsWarga();
        $this->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();
    }
}
