<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArsipSurat;
use App\Models\Notifikasi;
use App\Models\PengajuanSurat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Verifikasi pengajuan surat oleh admin: daftar masuk (FR-18), detail (FR-19),
 * setujui+deadline+arsip otomatis (FR-20), minta perbaikan (FR-21).
 */
class PengajuanController extends Controller
{
    public function index(Request $request): View
    {
        $items = PengajuanSurat::with(['user', 'jenisSurat'])
            ->when(in_array($request->input('status'), ['menunggu_verifikasi', 'disetujui', 'perlu_perbaikan'], true),
                fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('cari'), function ($q) use ($request) {
                $s = trim((string) $request->input('cari'));
                $q->where(fn ($w) => $w
                    ->whereHas('user', fn ($u) => $u->where('nama', 'like', "%{$s}%")->orWhere('nik', 'like', "%{$s}%"))
                    ->orWhereHas('jenisSurat', fn ($j) => $j->where('nama_surat', 'like', "%{$s}%")));
            })
            ->orderByRaw("FIELD(status,'menunggu_verifikasi','perlu_perbaikan','disetujui')")
            ->orderByDesc('id_pengajuan_surat')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengajuan.index', compact('items'));
    }

    public function show(PengajuanSurat $pengajuan): View
    {
        $pengajuan->load(['user', 'jenisSurat', 'arsip']);

        return view('admin.pengajuan.show', [
            'pengajuan' => $pengajuan,
            'nomorSaran' => $pengajuan->arsip->nomor_surat ?? $this->nomorSuratSaran($pengajuan),
        ]);
    }

    public function setujui(Request $request, PengajuanSurat $pengajuan): RedirectResponse
    {
        // Catatan transisi: menyetujui ulang pengajuan yang sudah disetujui DIIZINKAN (idempoten —
        // mengoreksi nomor/deadline via updateOrCreate). Yang dicegah adalah penarikan mundur ke
        // "perlu perbaikan" (lihat method perbaikan()).
        $data = $request->validate([
            'deadline' => ['required', 'date', 'after_or_equal:today'],
            'nomor_surat' => [
                'required', 'string', 'max:50',
                // Unik lintas-arsip, tapi abaikan arsip milik pengajuan ini (re-approve idempoten).
                Rule::unique('arsip_surat', 'nomor_surat')->ignore($pengajuan->arsip?->id_arsip, 'id_arsip'),
            ],
        ], [
            'deadline.required' => 'Deadline penyelesaian wajib diisi.',
            'deadline.after_or_equal' => 'Deadline tidak boleh sebelum hari ini.',
            'nomor_surat.required' => 'Nomor surat wajib diisi.',
            'nomor_surat.unique' => 'Nomor surat sudah digunakan oleh arsip lain.',
        ]);

        // Atomik (LOW-D): update status + arsip otomatis + notifikasi dalam satu transaksi.
        DB::transaction(function () use ($pengajuan, $data) {
            $pengajuan->update(['status' => 'disetujui', 'deadline' => $data['deadline']]);

            // Buat/perbarui arsip surat otomatis (FR-20). file_surat (PDF) menyusul di M3.
            ArsipSurat::updateOrCreate(
                ['id_pengajuan' => $pengajuan->id_pengajuan_surat],
                ['nomor_surat' => $data['nomor_surat'], 'tanggal_surat' => now()],
            );

            $pengajuan->loadMissing('jenisSurat');
            Notifikasi::kirim((int) $pengajuan->id_user, 'Pengajuan "'.($pengajuan->jenisSurat?->nama_surat ?? 'surat').'" Anda disetujui. Surat dapat diunduh.'); // FR-29
        });

        return redirect()->route('admin.pengajuan.show', $pengajuan)
            ->with('status', 'Pengajuan disetujui & arsip surat dibuat (deadline '.Carbon::parse($data['deadline'])->format('d-m-Y').').');
    }

    public function perbaikan(Request $request, PengajuanSurat $pengajuan): RedirectResponse
    {
        // Guard transisi status: pengajuan yang sudah disetujui tak boleh ditarik ke "perlu perbaikan".
        if (! in_array($pengajuan->status, ['menunggu_verifikasi', 'perlu_perbaikan'], true)) {
            return redirect()->route('admin.pengajuan.show', $pengajuan)
                ->with('error', 'Pengajuan ini sudah disetujui dan tidak dapat diubah ke "perlu perbaikan".');
        }

        $data = $request->validate(
            ['catatan_admin' => ['required', 'string', 'max:1000']],
            ['catatan_admin.required' => 'Catatan perbaikan wajib diisi agar warga tahu yang perlu diperbaiki.'],
        );

        DB::transaction(function () use ($pengajuan, $data) {
            $pengajuan->update(['status' => 'perlu_perbaikan', 'catatan_admin' => $data['catatan_admin']]);

            $pengajuan->loadMissing('jenisSurat');
            Notifikasi::kirim((int) $pengajuan->id_user, 'Pengajuan "'.($pengajuan->jenisSurat?->nama_surat ?? 'surat').'" Anda perlu perbaikan. Lihat catatan admin.'); // FR-29
        });

        return redirect()->route('admin.pengajuan.show', $pengajuan)
            ->with('status', 'Status diubah ke "Perlu Perbaikan" & catatan dikirim ke warga.');
    }

    /**
     * Unduh berkas pendukung (akses admin terkontrol — NFR-S5).
     */
    public function berkas(PengajuanSurat $pengajuan)
    {
        abort_unless($pengajuan->file_pendukung && Storage::disk('local')->exists($pengajuan->file_pendukung), 404);

        return Storage::disk('local')->download($pengajuan->file_pendukung);
    }

    /**
     * Saran nomor surat (editable admin) — PRD §11.3 (format manual).
     */
    private function nomorSuratSaran(PengajuanSurat $pengajuan): string
    {
        $roman = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

        return sprintf('%03d/MC/%s/%d', $pengajuan->id_pengajuan_surat, $roman[(int) now()->format('n')], (int) now()->format('Y'));
    }
}
