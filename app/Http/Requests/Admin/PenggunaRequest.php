<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Validasi CRUD data pengguna (FR-28) — admin.
 */
class PenggunaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => $this->filled('email') ? mb_strtolower(trim((string) $this->input('email'))) : $this->input('email'),
            'nik' => $this->filled('nik') ? trim((string) $this->input('nik')) : $this->input('nik'),
            'no_hp' => $this->filled('no_hp') ? preg_replace('/\s+/', '', (string) $this->input('no_hp')) : $this->input('no_hp'),
            'username' => $this->filled('username') ? trim((string) $this->input('username')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = $this->route('pengguna')?->id_user;
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');

        return [
            'nama' => ['required', 'string', 'max:100'],
            'nik' => ['required', 'string', 'digits:16', Rule::unique('user', 'nik')->ignore($id, 'id_user')],
            'alamat' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:100', Rule::unique('user', 'email')->ignore($id, 'id_user')],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/'],
            'username' => ['nullable', 'string', 'max:50', 'alpha_dash', Rule::unique('user', 'username')->ignore($id, 'id_user')],
            'role' => ['required', Rule::in(['masyarakat', 'admin'])],
            'password' => [$isUpdate ? 'nullable' : 'required', 'confirmed', Password::min(8)],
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
            'confirmed' => 'Konfirmasi password tidak cocok.',
            'no_hp.regex' => 'Format No. HP tidak valid (contoh: 081234567890).',
            'alpha_dash' => ':attribute hanya boleh huruf, angka, strip, dan garis bawah.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama' => 'nama', 'nik' => 'NIK', 'alamat' => 'alamat', 'email' => 'email',
            'no_hp' => 'No. HP', 'username' => 'username', 'role' => 'role', 'password' => 'password',
        ];
    }
}
