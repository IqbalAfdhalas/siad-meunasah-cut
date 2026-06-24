<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LampiranPengaduan;
use App\Models\Notifikasi;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Kelola pengaduan oleh admin: daftar & detail + lampiran (FR-25), ubah status (FR-26).
 */
class PengaduanController extends Controller
{
    public function index(Request $request): View
    {
        $items = Pengaduan::with('user')->withCount('lampiran')
            ->when(in_array($request->input('status'), ['dikirim', 'diproses', 'selesai'], true),
                fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('cari'), function ($q) use ($request) {
                $s = trim((string) $request->input('cari'));
                $q->where(fn ($w) => $w
                    ->where('judul', 'like', "%{$s}%")
                    ->orWhereHas('user', fn ($u) => $u->where('nama', 'like', "%{$s}%")->orWhere('nik', 'like', "%{$s}%")));
            })
            ->orderByRaw("FIELD(status,'dikirim','diproses','selesai')")
            ->orderByDesc('id_pengaduan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengaduan.index', compact('items'));
    }

    public function show(Pengaduan $pengaduan): View
    {
        $pengaduan->load(['user', 'lampiran']);

        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    /**
     * Ubah status pengaduan (FR-26). Alur monotonik: dikirim → diproses → selesai.
     */
    public function status(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $data = $request->validate(
            ['status' => ['required', 'in:diproses,selesai']],
            [
                'status.required' => 'Status wajib dipilih.',
                'status.in' => 'Status pengaduan tidak valid.',
            ],
        );

        // Guard transisi monotonik (FR-26): status tak boleh mundur atau sama (mis. selesai → diproses).
        $urutan = ['dikirim' => 0, 'diproses' => 1, 'selesai' => 2];
        if ($urutan[$data['status']] <= $urutan[$pengaduan->status]) {
            return redirect()->route('admin.pengaduan.show', $pengaduan)
                ->with('error', 'Status pengaduan tidak dapat dimundurkan atau diulang.');
        }

        $pengaduan->update(['status' => $data['status']]);

        $label = $data['status'] === 'selesai' ? 'Selesai' : 'Diproses';

        Notifikasi::kirim((int) $pengaduan->id_user, "Status pengaduan \"{$pengaduan->judul}\" Anda kini: {$label}."); // FR-29

        return redirect()->route('admin.pengaduan.show', $pengaduan)
            ->with('status', "Status pengaduan diubah ke \"{$label}\".");
    }

    /**
     * Tampilkan foto lampiran secara inline (akses admin terkontrol — NFR-S5).
     */
    public function lampiran(Pengaduan $pengaduan, LampiranPengaduan $lampiran)
    {
        abort_unless((int) $lampiran->id_pengaduan === (int) $pengaduan->id_pengaduan, 404);
        abort_unless(Storage::disk('local')->exists($lampiran->file_foto), 404);

        // nosniff: cegah browser menebak-nebak tipe konten (anti content-sniffing) saat menyajikan foto inline.
        return Storage::disk('local')->response($lampiran->file_foto, null, ['X-Content-Type-Options' => 'nosniff']);
    }
}
