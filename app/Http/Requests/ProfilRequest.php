<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Validasi kelola profil sendiri (FR-05). NIK & username tidak dapat diubah sendiri.
 */
class ProfilRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => $this->filled('email') ? mb_strtolower(trim((string) $this->input('email'))) : $this->input('email'),
            'no_hp' => $this->filled('no_hp') ? preg_replace('/\s+/', '', (string) $this->input('no_hp')) : $this->input('no_hp'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $id = auth()->id();

        return [
            'nama' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:100', Rule::unique('user', 'email')->ignore($id, 'id_user')],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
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
            'email' => 'Format :attribute tidak valid.',
            'confirmed' => 'Konfirmasi password tidak cocok.',
            'no_hp.regex' => 'Format No. HP tidak valid (contoh: 081234567890).',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['nama' => 'nama', 'alamat' => 'alamat', 'email' => 'email', 'no_hp' => 'No. HP', 'password' => 'password'];
    }
}
