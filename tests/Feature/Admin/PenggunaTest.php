<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PenggunaTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $o = []): array
    {
        return array_merge([
            'nama' => 'Warga Baru',
            'nik' => '3210000000001234',
            'alamat' => 'Dusun B',
            'email' => 'wargabaru@test.com',
            'no_hp' => '081234500000',
            'username' => null,
            'role' => 'masyarakat',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ], $o);
    }

    public function test_admin_can_list_with_role_filter(): void
    {
        $this->actingAsAdmin();
        $this->warga(['nama' => 'Si Warga']);
        $this->get(route('admin.pengguna.index', ['role' => 'masyarakat']))->assertOk()->assertSee('Si Warga');
    }

    public function test_admin_can_create_user(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.pengguna.store'), $this->payload())
            ->assertRedirect(route('admin.pengguna.index'))->assertSessionHas('status');
        $this->assertDatabaseHas('user', ['email' => 'wargabaru@test.com', 'aktif' => true]);
    }

    public function test_create_requires_password(): void
    {
        $this->actingAsAdmin();
        $this->post(route('admin.pengguna.store'), $this->payload(['password' => '', 'password_confirmation' => '']))
            ->assertSessionHasErrors('password');
    }

    public function test_admin_can_update_without_password(): void
    {
        $admin = $this->actingAsAdmin();
        $target = $this->warga(['password' => 'lama12345']);
        $this->put(route('admin.pengguna.update', $target), [
            'nama' => 'Diperbarui', 'nik' => $target->nik, 'email' => $target->email,
            'no_hp' => '081255554444', 'role' => 'masyarakat', 'password' => '', 'password_confirmation' => '',
        ])->assertRedirect(route('admin.pengguna.index'));
        $this->assertDatabaseHas('user', ['id_user' => $target->id_user, 'nama' => 'Diperbarui']);
        $this->assertTrue(Hash::check('lama12345', $target->fresh()->password));
    }

    public function test_reset_password_sets_default(): void
    {
        $this->actingAsAdmin();
        $target = $this->warga();
        $this->put(route('admin.pengguna.reset', $target))->assertSessionHas('status');
        $this->assertTrue(Hash::check('password123', $target->fresh()->password));
    }

    public function test_toggle_aktif_flips(): void
    {
        $this->actingAsAdmin();
        $target = $this->warga(['aktif' => true]);
        $this->put(route('admin.pengguna.toggle', $target))->assertSessionHas('status');
        $this->assertFalse($target->fresh()->aktif);
    }

    public function test_admin_cannot_self_deactivate(): void
    {
        $admin = $this->actingAsAdmin(['aktif' => true]);
        $this->put(route('admin.pengguna.toggle', $admin))->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->aktif);
    }

    public function test_admin_cannot_self_delete(): void
    {
        $admin = $this->actingAsAdmin();
        $this->delete(route('admin.pengguna.destroy', $admin))->assertSessionHas('error');
        $this->assertDatabaseHas('user', ['id_user' => $admin->id_user]);
    }

    public function test_admin_can_delete_other(): void
    {
        $this->actingAsAdmin();
        $target = $this->warga();
        $this->delete(route('admin.pengguna.destroy', $target))->assertRedirect(route('admin.pengguna.index'));
        $this->assertDatabaseMissing('user', ['id_user' => $target->id_user]);
    }
}
