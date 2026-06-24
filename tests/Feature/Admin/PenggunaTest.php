<?php

namespace Tests\Feature\Admin;

use App\Models\PengajuanSurat;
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

    public function test_reset_password_generates_temp_and_forces_change(): void
    {
        $this->actingAsAdmin();
        $target = $this->warga(); // password factory default = 'password'
        $this->put(route('admin.pengguna.reset', $target))->assertSessionHas('status');

        $fresh = $target->fresh();
        // Password lama tak berlaku lagi (diganti ke string acak), dan pengguna dipaksa ganti saat login.
        $this->assertFalse(Hash::check('password', $fresh->password));
        $this->assertTrue($fresh->must_change_password);
    }

    public function test_change_password_clears_must_change_flag(): void
    {
        $user = $this->actingAsWarga(['must_change_password' => true]);
        $this->put(route('profil.update'), [
            'nama' => $user->nama, 'alamat' => $user->alamat, 'email' => $user->email,
            'no_hp' => $user->no_hp, 'password' => 'barubaru123', 'password_confirmation' => 'barubaru123',
        ])->assertRedirect(route('profil.edit'));
        $this->assertFalse($user->fresh()->must_change_password);
    }

    public function test_must_change_password_blocks_other_pages(): void
    {
        $this->actingAsWarga(['must_change_password' => true]);
        // Diarahkan ke profil sampai password diganti.
        $this->get(route('dashboard'))->assertRedirect(route('profil.edit'));
        $this->get(route('profil.edit'))->assertOk();
    }

    public function test_deactivated_user_blocked_mid_session(): void
    {
        $user = $this->actingAsWarga(['aktif' => true]);
        $user->update(['aktif' => false]); // admin menonaktifkan saat sesi berjalan
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_can_deactivate_other_admin_when_more_than_one(): void
    {
        // Guard "admin terakhir" tidak boleh false-trigger saat masih ada >1 admin aktif.
        $this->actingAsAdmin();
        $other = $this->admin(['aktif' => true]);
        $this->put(route('admin.pengguna.toggle', $other))->assertSessionHas('status');
        $this->assertFalse($other->fresh()->aktif);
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

    public function test_cannot_delete_user_with_related_data(): void
    {
        // H1: pengguna yang masih punya pengajuan tak boleh dihapus → pesan ramah, BUKAN error 500.
        $this->actingAsAdmin();
        $target = $this->warga();
        PengajuanSurat::factory()->create(['id_user' => $target->id_user]);

        $this->delete(route('admin.pengguna.destroy', $target))->assertSessionHas('error');
        $this->assertDatabaseHas('user', ['id_user' => $target->id_user]);
    }
}
