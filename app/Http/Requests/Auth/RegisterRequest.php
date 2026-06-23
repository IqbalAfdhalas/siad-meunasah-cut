<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Validasi registrasi akun masyarakat (FR-01, NFR-S4 — validasi sisi server).
 * Mengikuti mockup 3.11: NIK, Nama, Alamat, Email, No. HP, Password (tanpa username).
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
            'nik' => $this->filled('nik') ? trim((string) $this->input('nik')) : $this->input('nik'),
            'no_hp' => $this->filled('no_hp') ? preg_replace('/\s+/', '', (string) $this->input('no_hp')) : $this->input('no_hp'),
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
            'email' => ['required', 'string', 'email', 'max:100', 'unique:user,email'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/'],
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
            'email' => 'email',
            'no_hp' => 'No. HP',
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
            'no_hp.regex' => 'Format No. HP tidak valid (contoh: 081234567890).',
        ];
    }
}
