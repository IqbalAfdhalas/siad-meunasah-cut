<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\PengajuanSurat;
use Illuminate\View\View;

/**
 * Dashboard Masyarakat (FR-17 versi warga) — ringkasan pengajuan milik sendiri.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $uid = auth()->id();

        $stats = [
            'total' => PengajuanSurat::where('id_user', $uid)->count(),
            'menunggu' => PengajuanSurat::where('id_user', $uid)->where('status', 'menunggu_verifikasi')->count(),
            'selesai' => PengajuanSurat::where('id_user', $uid)->where('status', 'disetujui')->count(),
        ];

        $terbaru = PengajuanSurat::with('jenisSurat')
            ->where('id_user', $uid)
            ->orderByDesc('id_pengajuan_surat')
            ->limit(5)
            ->get();

        return view('masyarakat.dashboard', compact('stats', 'terbaru'));
    }
}
