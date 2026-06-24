<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_own_profile(): void
    {
        $this->actingAsWarga();
        $this->get(route('profil.edit'))->assertOk();
    }

    public function test_user_updates_profile_without_changing_password(): void
    {
        $u = $this->actingAsWarga(['password' => 'oldpass123']);

        $this->put(route('profil.update'), [
            'nama' => 'Nama Baru',
            'email' => 'barux@test.com',
            'no_hp' => '081299998888',
            'alamat' => 'Alamat Baru',
        ])->assertRedirect(route('profil.edit'))->assertSessionHas('status');

        $this->assertDatabaseHas('user', ['id_user' => $u->id_user, 'nama' => 'Nama Baru']);
        $this->assertTrue(Hash::check('oldpass123', $u->fresh()->password));
    }

    public function test_profile_can_change_password(): void
    {
        $u = $this->actingAsWarga();

        $this->put(route('profil.update'), [
            'nama' => $u->nama,
            'email' => $u->email,
            'no_hp' => '081277776666',
            'password' => 'barupass123',
            'password_confirmation' => 'barupass123',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('barupass123', $u->fresh()->password));
    }

    public function test_email_unique_blocks_others_but_allows_self(): void
    {
        $this->warga(['email' => 'dipakai@test.com']);
        $u = $this->actingAsWarga(['email' => 'saya@test.com']);

        // email orang lain -> error
        $this->put(route('profil.update'), ['nama' => $u->nama, 'email' => 'dipakai@test.com', 'no_hp' => '081200001111'])
            ->assertSessionHasErrors('email');

        // email sendiri -> sukses
        $this->put(route('profil.update'), ['nama' => $u->nama, 'email' => 'saya@test.com', 'no_hp' => '081200001111'])
            ->assertSessionHasNoErrors();
    }

    public function test_profile_validates_no_hp(): void
    {
        $u = $this->actingAsWarga();
        $this->put(route('profil.update'), ['nama' => $u->nama, 'email' => $u->email, 'no_hp' => '123'])
            ->assertSessionHasErrors('no_hp');
    }
}
