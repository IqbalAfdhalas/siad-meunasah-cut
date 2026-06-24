<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_warga_cannot_access_admin_route(): void
    {
        $this->actingAsWarga();
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_cannot_access_masyarakat_route(): void
    {
        $this->actingAsAdmin();
        $this->get(route('dashboard'))->assertForbidden();
    }

    public function test_guest_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_reaches_admin_dashboard(): void
    {
        $this->actingAsAdmin();
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_warga_reaches_dashboard(): void
    {
        $this->actingAsWarga();
        $this->get(route('dashboard'))->assertOk();
    }
}
