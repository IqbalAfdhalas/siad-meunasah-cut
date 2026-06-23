<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Validasi registrasi akun masyarakat (FR-01, NFR-S4 — validasi sisi server).
 */
class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalisasi input sebelum validasi (email lowercase, trim spasi).
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => $this->filled('email') ? mb_strtolower(trim((string) $this->input('email'))) : $this->input('email'),
            'username' => $this->filled('username') ? trim((string) $this->input('username')) : $this->input('username'),
            'nik' => $this->filled('nik') ? trim((string) $this->input('nik')) : $this->input('nik'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'nik' => ['required', 'string', 'digits:16', 'unique:user,nik'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:user,username'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:user,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama' => 'nama',
            'nik' => 'NIK',
            'alamat' => 'alamat',
            'username' => 'username',
            'email' => 'email',
            'password' => 'password',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah digunakan.',
            'digits' => ':attribute harus :digits digit angka.',
            'email' => 'Format :attribute tidak valid.',
            'max' => ':attribute maksimal :max karakter.',
            'min' => ':attribute minimal :min karakter.',
            'confirmed' => 'Konfirmasi password tidak cocok.',
            'alpha_dash' => ':attribute hanya boleh huruf, angka, strip, dan garis bawah.',
        ];
    }
}
