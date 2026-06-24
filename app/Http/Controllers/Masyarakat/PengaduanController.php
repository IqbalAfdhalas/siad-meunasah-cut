<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Http\Requests\Masyarakat\PengaduanRequest;
use App\Models\LampiranPengaduan;
use App\Models\Notifikasi;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Pengaduan oleh warga: buat + lampiran foto (FR-14), pantau daftar & status (FR-15).
 */
class PengaduanController extends Controller
{
    public function index(Request $request): View
    {
        $items = Pengaduan::withCount('lampiran')
            ->where('id_user', auth()->id())
            ->when(in_array($request->input('status'), ['dikirim', 'diproses', 'selesai'], true),
                fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('cari'), fn ($q) => $q->where('judul', 'like', '%'.trim((string) $request->input('cari')).'%'))
            ->orderByDesc('id_pengaduan')
            ->paginate(10)
            ->withQueryString();

        // Master-detail: panel kanan menampilkan item terpilih.
        $selected = $request->filled('detail')
            ? Pengaduan::with('lampiran')->where('id_user', auth()->id())->find($request->query('detail'))
            : null;
        $selected ??= $items->first()?->loadMissing('lampiran');

        return view('masyarakat.pengaduan.index', compact('items', 'selected'));
    }

    public function create(): View
    {
        return view('masyarakat.pengaduan.create');
    }

    public function store(PengaduanRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($request, $data) {
            $pengaduan = Pengaduan::create([
                'id_user' => auth()->id(),
                'judul' => $data['judul'],
                'keterangan' => $data['keterangan'],
                'status' => 'dikirim',
                'tanggal_pengaduan' => now(),
            ]);

            foreach ($request->file('file_foto', []) as $foto) {
                $pengaduan->lampiran()->create([
                    'file_foto' => $foto->store('pengaduan', 'local'),
                    'tipe_file' => $foto->getMimeType(), // mime terdeteksi dari isi file (bukan klaim klien yang bisa dipalsukan)
                ]);
            }

            Notifikasi::kirim((int) auth()->id(), "Pengaduan \"{$pengaduan->judul}\" Anda telah dikirim."); // FR-29
            Notifikasi::kirimKeAdmin('Pengaduan baru dari '.auth()->user()->nama.': '.$pengaduan->judul); // D17
        });

        return redirect()->route('pengaduan.index')->with('status', 'Pengaduan berhasil dikirim. Status: Dikirim.');
    }

    public function show(Pengaduan $pengaduan): View
    {
        $this->authorizeOwner($pengaduan);
        $pengaduan->load('lampiran');

        return view('masyarakat.pengaduan.show', compact('pengaduan'));
    }

    /**
     * Tampilkan foto lampiran milik sendiri secara inline (akses terkontrol — NFR-S5).
     */
    public function lampiran(Pengaduan $pengaduan, LampiranPengaduan $lampiran)
    {
        $this->authorizeOwner($pengaduan);
        abort_unless((int) $lampiran->id_pengaduan === (int) $pengaduan->id_pengaduan, 404);
        abort_unless(Storage::disk('local')->exists($lampiran->file_foto), 404);

        // nosniff: cegah browser menebak-nebak tipe konten (anti content-sniffing) saat menyajikan foto inline.
        return Storage::disk('local')->response($lampiran->file_foto, null, ['X-Content-Type-Options' => 'nosniff']);
    }

    private function authorizeOwner(Pengaduan $pengaduan): void
    {
        abort_unless((int) $pengaduan->id_user === (int) auth()->id(), 403);
    }
}
