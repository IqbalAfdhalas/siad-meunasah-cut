<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    public function test_is_admin_true_for_admin_role(): void
    {
        $u = new User(['role' => 'admin']);
        $this->assertTrue($u->isAdmin());
        $this->assertFalse($u->isMasyarakat());
    }

    public function test_is_masyarakat_true_for_masyarakat_role(): void
    {
        $u = new User(['role' => 'masyarakat']);
        $this->assertTrue($u->isMasyarakat());
        $this->assertFalse($u->isAdmin());
    }

    public function test_dashboard_route_admin(): void
    {
        $this->assertSame('admin.dashboard', (new User(['role' => 'admin']))->dashboardRoute());
    }

    public function test_dashboard_route_masyarakat(): void
    {
        $this->assertSame('dashboard', (new User(['role' => 'masyarakat']))->dashboardRoute());
    }
}
