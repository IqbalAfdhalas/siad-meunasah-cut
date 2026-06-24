<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * M6: matriks otorisasi panel admin — warga (dan tamu) tak boleh mengakses,
 * admin boleh; plus penegasan bahwa penetapan role hanya lewat panel admin (tervalidasi).
 */
class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<int, array{0: string}>
     */
    public static function adminIndexRoutes(): array
    {
        return [
            ['admin.dashboard'],
            ['admin.pengajuan.index'],
            ['admin.pengaduan.index'],
            ['admin.arsip.index'],
            ['admin.jenis-surat.index'],
            ['admin.informasi.index'],
            ['admin.pengguna.index'],
        ];
    }

    #[DataProvider('adminIndexRoutes')]
    public function test_warga_forbidden_on_admin_routes(string $routeName): void
    {
        $this->actingAsWarga();
        $this->get(route($routeName))->assertForbidden();
    }

    #[DataProvider('adminIndexRoutes')]
    public function test_admin_can_access_admin_routes(string $routeName): void
    {
        $this->actingAsAdmin();
        $this->get(route($routeName))->assertOk();
    }

    #[DataProvider('adminIndexRoutes')]
    public function test_guest_redirected_from_admin_routes(string $routeName): void
    {
        $this->get(route($routeName))->assertRedirect(route('login'));
    }

    public function test_admin_can_create_admin_account_via_panel(): void
    {
        // Penetapan role=admin SAH dari panel admin (tervalidasi) — bukan jalur mass-assignment publik.
        $this->actingAsAdmin();
        $this->post(route('admin.pengguna.store'), [
            'nama' => 'Admin Kedua', 'nik' => '3210000000009999', 'alamat' => 'Kantor',
            'email' => 'admin2@test.com', 'no_hp' => '081200009999', 'username' => 'admin2',
            'role' => 'admin', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('admin.pengguna.index'));
        $this->assertDatabaseHas('user', ['email' => 'admin2@test.com', 'role' => 'admin']);
    }

    public function test_pengguna_rejects_invalid_role(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.pengguna.store'), [
            'nama' => 'X', 'nik' => '3210000000001111', 'email' => 'x@test.com',
            'no_hp' => '081200001111', 'role' => 'superadmin', // tidak valid
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertSessionHasErrors('role');
    }
}
