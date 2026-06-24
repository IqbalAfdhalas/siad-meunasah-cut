<?php

namespace App\Http\Requests\Masyarakat;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi ajukan/perbaiki surat (FR-07/09, NFR-S5). Rute diproteksi role:masyarakat.
 */
class PengajuanRequest extends FormRequest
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
        $isUpdate = $this->isMethod('put') || $this->isMethod('patch');

        return [
            'id_jenis_surat' => ['required', 'integer', 'exists:jenis_surat,id_jenis_surat'],
            'keperluan' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            // berkas wajib saat ajukan baru; saat perbaiki boleh tidak ganti file
            'file_pendukung' => [$isUpdate ? 'nullable' : 'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'id_jenis_surat' => 'jenis surat',
            'keperluan' => 'keperluan',
            'keterangan' => 'keterangan',
            'file_pendukung' => 'berkas pendukung',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'id_jenis_surat.exists' => 'Jenis surat tidak valid.',
            'file_pendukung.mimes' => 'Berkas harus berformat PDF, JPG, atau PNG.',
            'file_pendukung.max' => 'Ukuran berkas maksimal 5 MB.',
            'file_pendukung.file' => 'Berkas pendukung tidak valid.',
        ];
    }
}
