<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\ArsipSurat;
use App\Models\PengajuanSurat;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Unduh surat jadi oleh warga (FR-10). Hanya surat milik sendiri yang sudah disetujui.
 */
class SuratController extends Controller
{
    public function index(): View
    {
        $items = PengajuanSurat::with(['jenisSurat', 'arsip'])
            ->where('id_user', auth()->id())
            ->where('status', 'disetujui')
            ->orderByDesc('id_pengajuan_surat')
            ->paginate(10);

        return view('masyarakat.unduh.index', compact('items'));
    }

    public function download(ArsipSurat $arsip)
    {
        // Owner-only (NFR-S5): arsip -> pengajuan -> user
        abort_unless($arsip->pengajuan && (int) $arsip->pengajuan->id_user === (int) auth()->id(), 403);
        abort_unless($arsip->file_surat && Storage::disk('local')->exists($arsip->file_surat), 404);

        return Storage::disk('local')->download($arsip->file_surat, 'surat-'.str_replace(['/', '\\'], '-', $arsip->nomor_surat).'.pdf');
    }
}
