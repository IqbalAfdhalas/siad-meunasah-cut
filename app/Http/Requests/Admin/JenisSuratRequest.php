<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi CRUD jenis surat (FR-24). Rute sudah diproteksi middleware role:admin.
 */
class JenisSuratRequest extends FormRequest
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
            'nama_surat' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_surat.required' => 'Nama surat wajib diisi.',
            'nama_surat.max' => 'Nama surat maksimal :max karakter.',
        ];
    }
}
