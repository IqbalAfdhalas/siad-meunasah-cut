<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Layout pakai @vite; hindari ViteManifestNotFound bila assets belum di-build.
        $this->withoutVite();
    }

    protected function warga(array $attrs = []): User
    {
        return User::factory()->create($attrs);
    }

    protected function admin(array $attrs = []): User
    {
        return User::factory()->admin()->create($attrs);
    }

    protected function actingAsWarga(array $attrs = []): User
    {
        $u = $this->warga($attrs);
        $this->actingAs($u);

        return $u;
    }

    protected function actingAsAdmin(array $attrs = []): User
    {
        $u = $this->admin($attrs);
        $this->actingAs($u);

        return $u;
    }
}
