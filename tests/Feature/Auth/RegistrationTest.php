<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Budi Santoso',
            'nik' => '3201010000000099',
            'alamat' => 'Dusun A',
            'email' => 'budi.baru@test.com',
            'no_hp' => '081234567890',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ], $overrides);
    }

    public function test_register_form_renders(): void
    {
        $this->get(route('register'))->assertOk();
    }

    public function test_warga_can_register_and_is_logged_in(): void
    {
        $res = $this->post(route('register'), $this->payload());

        $res->assertRedirect(route('dashboard'));
        $res->assertSessionHas('status');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('user', ['email' => 'budi.baru@test.com', 'role' => 'masyarakat', 'username' => null]);
    }

    public function test_nik_must_be_16_digits(): void
    {
        $this->post(route('register'), $this->payload(['nik' => '123']))
            ->assertSessionHasErrors('nik');
        $this->assertGuest();
    }

    public function test_no_hp_required_and_valid(): void
    {
        $this->post(route('register'), $this->payload(['no_hp' => '']))->assertSessionHasErrors('no_hp');
        $this->post(route('register'), $this->payload(['no_hp' => '12345', 'nik' => '3201010000000098', 'email' => 'x@test.com']))
            ->assertSessionHasErrors('no_hp');
    }

    public function test_duplicate_nik_and_email_rejected(): void
    {
        $this->warga(['nik' => '3201010000000099', 'email' => 'budi.baru@test.com']);

        $this->post(route('register'), $this->payload())
            ->assertSessionHasErrors(['nik', 'email']);
    }

    public function test_password_must_be_confirmed(): void
    {
        $this->post(route('register'), $this->payload(['password_confirmation' => 'beda999x']))
            ->assertSessionHasErrors('password');
    }
}
