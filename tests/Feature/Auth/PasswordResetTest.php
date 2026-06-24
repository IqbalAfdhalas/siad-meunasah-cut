<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_form_renders(): void
    {
        $this->get(route('password.request'))->assertOk();
    }

    public function test_link_request_creates_token_for_registered_email(): void
    {
        $u = $this->warga(['email' => 'reset@test.com']);

        $this->post(route('password.email'), ['email' => 'reset@test.com'])->assertSessionHas('status');
        $this->assertDatabaseHas('password_reset_tokens', ['email' => 'reset@test.com']);
    }

    public function test_link_request_unknown_email_is_generic(): void
    {
        // Anti-enumerasi: tetap tampil pesan sukses, tanpa error.
        $this->post(route('password.email'), ['email' => 'tidakada@test.com'])
            ->assertSessionHas('status')->assertSessionHasNoErrors();
    }

    public function test_reset_form_renders(): void
    {
        $this->get(route('password.reset', ['token' => 'dummytoken']))->assertOk();
    }

    public function test_can_reset_password_with_valid_token(): void
    {
        $u = $this->warga(['email' => 'ganti@test.com', 'password' => 'lamalama1']);
        $token = Password::createToken($u);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => 'ganti@test.com',
            'password' => 'barubaru1',
            'password_confirmation' => 'barubaru1',
        ])->assertRedirect(route('login'))->assertSessionHas('status');

        $this->assertTrue(Hash::check('barubaru1', $u->fresh()->password));
    }

    public function test_invalid_token_rejected(): void
    {
        $this->warga(['email' => 'gagal@test.com']);
        $this->post(route('password.update'), [
            'token' => 'token-salah',
            'email' => 'gagal@test.com',
            'password' => 'barubaru1',
            'password_confirmation' => 'barubaru1',
        ])->assertSessionHasErrors('email');
    }
}
