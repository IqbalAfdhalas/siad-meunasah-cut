<?php

namespace App\Http\Controllers;

use App\Models\InformasiDesa;
use App\Models\PendaftaranKegiatan;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Informasi/kegiatan desa untuk publik & warga (FR-11/12). Hanya yang berstatus 'terbit'.
 */
class InformasiController extends Controller
{
    public function index(Request $request): View
    {
        $items = InformasiDesa::terbit()
            ->when(in_array($request->input('kategori'), ['berita', 'pengumuman', 'kegiatan', 'dokumentasi'], true),
                fn ($q) => $q->where('kategori', $request->input('kategori')))
            ->when($request->filled('cari'), fn ($q) => $q->where('judul', 'like', '%'.trim((string) $request->input('cari')).'%'))
            ->orderByDesc('tanggal_publikasi')
            ->paginate(9)
            ->withQueryString();

        return view('public.informasi.index', compact('items'));
    }

    public function show(InformasiDesa $informasi): View
    {
        abort_unless($informasi->status === 'terbit', 404);

        $sudahDaftar = auth()->check()
            && PendaftaranKegiatan::where('id_informasi', $informasi->id_informasi)->where('id_user', auth()->id())->exists();

        return view('public.informasi.show', compact('informasi', 'sudahDaftar'));
    }
}
