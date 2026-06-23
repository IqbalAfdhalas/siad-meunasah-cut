<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Validasi & autentikasi login (FR-02). Menerima email ATAU NIK (warga),
 * dan username untuk admin (A3) — deteksi otomatis. Plus rate limiting.
 */
class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'login.required' => 'Email atau NIK wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ];
    }

    /**
     * Autentikasi kredensial: deteksi otomatis field.
     * email → email · semua-digit → nik · selainnya → username (admin).
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $login = trim((string) $this->input('login'));

        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $field = 'email';
        } elseif (ctype_digit($login)) {
            $field = 'nik';
        } else {
            $field = 'username';
        }

        if (! Auth::attempt([$field => $login, 'password' => $this->input('password')], $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            // Pesan generik — tidak membocorkan field mana yang salah (FR-02).
            throw ValidationException::withMessages([
                'login' => 'Email/NIK atau password salah.',
            ]);
        }

        // Tolak akun yang dinonaktifkan admin (mockup 3.23).
        if (! Auth::user()->aktif) {
            Auth::logout();

            throw ValidationException::withMessages([
                'login' => 'Akun Anda dinonaktifkan. Hubungi admin desa.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Cegah brute-force: maksimal 5 percobaan per kombinasi login+IP.
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'login' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower((string) $this->input('login')).'|'.$this->ip());
    }
}
