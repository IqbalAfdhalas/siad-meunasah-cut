<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Http\Requests\Masyarakat\PengajuanRequest;
use App\Models\JenisSurat;
use App\Models\Notifikasi;
use App\Models\PengajuanSurat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Pengajuan surat oleh warga: ajukan (FR-06/07), status (FR-08), perbaiki (FR-09).
 */
class PengajuanController extends Controller
{
    public function index(Request $request): View
    {
        $items = PengajuanSurat::with(['jenisSurat', 'arsip'])
            ->where('id_user', auth()->id())
            ->when(in_array($request->input('status'), ['menunggu_verifikasi', 'disetujui', 'perlu_perbaikan'], true),
                fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('cari'), fn ($q) => $q->whereHas('jenisSurat',
                fn ($w) => $w->where('nama_surat', 'like', '%'.trim((string) $request->input('cari')).'%')))
            ->orderByDesc('id_pengajuan_surat')
            ->paginate(10)
            ->withQueryString();

        // Master-detail (mockup 3.15): panel kanan menampilkan item terpilih.
        $selected = $request->filled('detail')
            ? PengajuanSurat::with(['jenisSurat', 'arsip'])->where('id_user', auth()->id())->find($request->query('detail'))
            : null;
        $selected ??= $items->first();

        return view('masyarakat.pengajuan.index', compact('items', 'selected'));
    }

    public function create(): View
    {
        return view('masyarakat.pengajuan.create', ['jenis' => JenisSurat::orderBy('nama_surat')->get()]);
    }

    public function store(PengajuanRequest $request): RedirectResponse
    {
        $data = $request->validated();

        PengajuanSurat::create([
            'id_user' => auth()->id(),
            'id_jenis_surat' => $data['id_jenis_surat'],
            'keperluan' => $data['keperluan'],
            'keterangan' => $data['keterangan'] ?? null,
            'tanggal_pengajuan' => now(),
            'status' => 'menunggu_verifikasi',
            'file_pendukung' => $request->file('file_pendukung')->store('pengajuan', 'local'),
        ]);

        $jenis = JenisSurat::find($data['id_jenis_surat'])?->nama_surat ?? 'surat';
        Notifikasi::kirim((int) auth()->id(), "Pengajuan surat \"{$jenis}\" Anda telah diterima dan menunggu verifikasi."); // FR-29
        Notifikasi::kirimKeAdmin('Pengajuan surat baru dari '.auth()->user()->nama.' menunggu verifikasi.'); // D17

        return redirect()->route('pengajuan.index')->with('status', 'Pengajuan berhasil dikirim. Status: Menunggu Verifikasi.');
    }

    public function edit(PengajuanSurat $pengajuan): View
    {
        $this->authorizeOwner($pengajuan);
        abort_unless($pengajuan->status === 'perlu_perbaikan', 403, 'Hanya pengajuan yang perlu perbaikan yang dapat diperbaiki.');

        return view('masyarakat.pengajuan.edit', [
            'pengajuan' => $pengajuan,
            'jenis' => JenisSurat::orderBy('nama_surat')->get(),
        ]);
    }

    public function update(PengajuanRequest $request, PengajuanSurat $pengajuan): RedirectResponse
    {
        $this->authorizeOwner($pengajuan);
        abort_unless($pengajuan->status === 'perlu_perbaikan', 403);

        $data = $request->validated();
        $update = [
            'id_jenis_surat' => $data['id_jenis_surat'],
            'keperluan' => $data['keperluan'],
            'keterangan' => $data['keterangan'] ?? null,
            'status' => 'menunggu_verifikasi', // kirim ulang
            'tanggal_pengajuan' => now(),
        ];

        if ($request->hasFile('file_pendukung')) {
            if ($pengajuan->file_pendukung) {
                Storage::disk('local')->delete($pengajuan->file_pendukung);
            }
            $update['file_pendukung'] = $request->file('file_pendukung')->store('pengajuan', 'local');
        }

        $pengajuan->update($update);

        $pengajuan->loadMissing('jenisSurat');
        $jenis = $pengajuan->jenisSurat?->nama_surat ?? 'surat';
        Notifikasi::kirim((int) $pengajuan->id_user, "Pengajuan \"{$jenis}\" Anda telah dikirim ulang dan menunggu verifikasi."); // FR-29
        Notifikasi::kirimKeAdmin("Pengajuan \"{$jenis}\" dari ".auth()->user()->nama.' telah diperbaiki & dikirim ulang.'); // D17

        return redirect()->route('pengajuan.index')->with('status', 'Pengajuan diperbarui & dikirim ulang. Status: Menunggu Verifikasi.');
    }

    /**
     * Unduh berkas pendukung milik sendiri (akses terkontrol — NFR-S5).
     */
    public function berkas(PengajuanSurat $pengajuan)
    {
        $this->authorizeOwner($pengajuan);
        abort_unless($pengajuan->file_pendukung && Storage::disk('local')->exists($pengajuan->file_pendukung), 404);

        return Storage::disk('local')->download($pengajuan->file_pendukung);
    }

    private function authorizeOwner(PengajuanSurat $pengajuan): void
    {
        abort_unless((int) $pengajuan->id_user === (int) auth()->id(), 403);
    }
}
