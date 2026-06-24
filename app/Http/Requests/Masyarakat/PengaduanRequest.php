<?php

namespace App\Http\Requests\Masyarakat;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi buat pengaduan (FR-14, NFR-S5). Rute diproteksi role:masyarakat.
 * Wajib judul + keterangan + minimal satu foto bukti (maks 5, JPG/PNG ≤ 2 MB).
 */
class PengaduanRequest extends FormRequest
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
            'keterangan' => ['required', 'string'],
            // PRD FR-14: minimal SATU foto bukti, multi-file, maks 5 lampiran
            'file_foto' => ['required', 'array', 'min:1', 'max:5'],
            'file_foto.*' => ['file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'judul' => 'judul',
            'keterangan' => 'keterangan',
            'file_foto' => 'foto bukti',
            'file_foto.*' => 'foto bukti',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'judul.max' => 'Judul maksimal 150 karakter.',
            'file_foto.required' => 'Unggah minimal satu foto bukti.',
            'file_foto.min' => 'Unggah minimal satu foto bukti.',
            'file_foto.max' => 'Maksimal 5 foto bukti.',
            'file_foto.*.image' => 'Setiap berkas harus berupa gambar.',
            'file_foto.*.mimes' => 'Foto harus berformat JPG atau PNG.',
            'file_foto.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
        ];
    }
}
