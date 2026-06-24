<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArsipSurat;
use App\Models\Pengaduan;
use App\Models\PengajuanSurat;
use App\Models\User;
use Illuminate\View\View;

/**
 * Dashboard Admin (FR-17) — ringkasan antrian kerja desa.
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'menunggu' => PengajuanSurat::where('status', 'menunggu_verifikasi')->count(),
            'pengaduan' => Pengaduan::where('status', '!=', 'selesai')->count(),
            'arsip' => ArsipSurat::count(),
            'pengguna' => User::count(),
        ];

        $terbaru = PengajuanSurat::with(['user', 'jenisSurat'])
            ->orderByDesc('id_pengajuan_surat')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'terbaru'));
    }
}
