<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi CRUD arsip surat (FR-23). Rute diproteksi role:admin.
 */
class ArsipRequest extends FormRequest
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
            'nomor_surat' => [
                'required', 'string', 'max:50',
                'regex:/^[A-Za-z0-9\/\.\-\s]+$/', // karakter wajar untuk nomor surat
                Rule::unique('arsip_surat', 'nomor_surat')->ignore($this->route('arsip')?->id_arsip, 'id_arsip'),
            ],
            'tanggal_surat' => ['required', 'date', 'after_or_equal:2000-01-01', 'before_or_equal:2100-01-01'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nomor_surat.required' => 'Nomor surat wajib diisi.',
            'nomor_surat.unique' => 'Nomor surat sudah digunakan oleh arsip lain.',
            'nomor_surat.regex' => 'Nomor surat hanya boleh berisi huruf, angka, dan tanda / . -',
            'tanggal_surat.required' => 'Tanggal surat wajib diisi.',
            'tanggal_surat.date' => 'Tanggal surat tidak valid.',
            'tanggal_surat.after_or_equal' => 'Tanggal surat tidak masuk akal (terlalu lampau).',
            'tanggal_surat.before_or_equal' => 'Tanggal surat tidak masuk akal (terlalu jauh ke depan).',
        ];
    }
}
