<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Notifikasi in-app (FR-16) — milik pengguna sendiri (owner-scoped), untuk kedua peran.
 */
class NotifikasiController extends Controller
{
    public function index(): View
    {
        $items = Notifikasi::where('id_user', auth()->id())
            ->orderByDesc('tanggal')
            ->orderByDesc('id_notifikasi')
            ->paginate(15);

        $belumDibaca = Notifikasi::where('id_user', auth()->id())
            ->where('dibaca', false)
            ->count();

        return view('notifikasi.index', compact('items', 'belumDibaca'));
    }

    public function baca(Notifikasi $notifikasi): RedirectResponse
    {
        abort_unless((int) $notifikasi->id_user === (int) auth()->id(), 403);

        if (! $notifikasi->dibaca) {
            $notifikasi->update(['dibaca' => true]);
        }

        return back()->with('status', 'Notifikasi ditandai sudah dibaca.');
    }

    public function bacaSemua(): RedirectResponse
    {
        Notifikasi::where('id_user', auth()->id())
            ->where('dibaca', false)
            ->update(['dibaca' => true]);

        return back()->with('status', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
