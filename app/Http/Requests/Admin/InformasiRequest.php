<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi CRUD informasi/kegiatan desa (FR-27). Rute diproteksi role:admin.
 */
class InformasiRequest extends FormRequest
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
            'judul' => ['required', 'string', 'max:150'],
            'kategori' => ['required', Rule::in(['berita', 'pengumuman', 'kegiatan', 'dokumentasi'])],
            'tanggal_publikasi' => ['required', 'date'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'gambar.image' => 'Gambar harus berupa file gambar.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['judul' => 'judul', 'kategori' => 'kategori', 'tanggal_publikasi' => 'tanggal publikasi', 'isi' => 'isi', 'gambar' => 'gambar'];
    }
}
