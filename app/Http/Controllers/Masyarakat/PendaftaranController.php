<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\InformasiDesa;
use App\Models\PendaftaranKegiatan;
use Illuminate\Http\RedirectResponse;

/**
 * Pendaftaran kegiatan oleh warga (FR-13 — OPEN-2: simpan pendaftar).
 */
class PendaftaranController extends Controller
{
    public function store(InformasiDesa $informasi): RedirectResponse
    {
        abort_unless(
            $informasi->status === 'terbit' && $informasi->kategori === 'kegiatan' && $informasi->pendaftaran_dibuka,
            403,
            'Pendaftaran untuk kegiatan ini tidak tersedia.'
        );

        PendaftaranKegiatan::firstOrCreate(
            ['id_informasi' => $informasi->id_informasi, 'id_user' => auth()->id()],
            ['tanggal_daftar' => now()],
        );

        return redirect()->route('informasi.show', $informasi)->with('status', 'Anda berhasil mendaftar kegiatan ini.');
    }
}
