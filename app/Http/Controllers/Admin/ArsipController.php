<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArsipRequest;
use App\Models\ArsipSurat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Arsip surat digital (FR-23) + generate PDF (FR-22, Gabungan) — admin.
 */
class ArsipController extends Controller
{
    public function index(Request $request): View
    {
        $items = ArsipSurat::with(['pengajuan.user', 'pengajuan.jenisSurat'])
            ->when($request->filled('cari'), function ($q) use ($request) {
                $s = trim((string) $request->input('cari'));
                $q->where(fn ($w) => $w
                    ->where('nomor_surat', 'like', "%{$s}%")
                    ->orWhereHas('pengajuan.user', fn ($u) => $u->where('nama', 'like', "%{$s}%")->orWhere('nik', 'like', "%{$s}%"))
                    ->orWhereHas('pengajuan.jenisSurat', fn ($j) => $j->where('nama_surat', 'like', "%{$s}%")));
            })
            ->when($request->filled('tahun'), fn ($q) => $q->whereYear('tanggal_surat', $request->input('tahun')))
            ->orderByDesc('id_arsip')
            ->paginate(10)
            ->withQueryString();

        $selected = $request->filled('detail')
            ? ArsipSurat::with(['pengajuan.user', 'pengajuan.jenisSurat'])->find($request->query('detail'))
            : null;
        $selected ??= $items->first();

        return view('admin.arsip.index', compact('items', 'selected'));
    }

    public function create(): View
    {
        return view('admin.arsip.form', ['arsip' => new ArsipSurat()]);
    }

    public function store(ArsipRequest $request): RedirectResponse
    {
        ArsipSurat::create($request->validated()); // arsip manual (id_pengajuan null)

        return redirect()->route('admin.arsip.index')->with('status', 'Arsip surat ditambahkan.');
    }

    public function edit(ArsipSurat $arsip): View
    {
        return view('admin.arsip.form', compact('arsip'));
    }

    public function update(ArsipRequest $request, ArsipSurat $arsip): RedirectResponse
    {
        $arsip->update($request->validated());

        return redirect()->route('admin.arsip.index', ['detail' => $arsip->id_arsip])->with('status', 'Arsip surat diperbarui.');
    }

    public function destroy(ArsipSurat $arsip): RedirectResponse
    {
        if ($arsip->file_surat) {
            Storage::disk('local')->delete($arsip->file_surat);
        }
        $arsip->delete();

        return redirect()->route('admin.arsip.index')->with('status', 'Arsip surat dihapus.');
    }

    /**
     * Generate PDF dari template Blade (FR-22, opsi Gabungan).
     */
    public function generate(ArsipSurat $arsip): RedirectResponse
    {
        if (! $arsip->pengajuan) {
            return back()->with('error', 'Arsip manual tanpa pengajuan tidak bisa di-generate otomatis. Gunakan Unggah file.');
        }

        $arsip->load(['pengajuan.user', 'pengajuan.jenisSurat']);

        if ($arsip->file_surat) {
            Storage::disk('local')->delete($arsip->file_surat);
        }

        $path = 'surat/'.Str::random(40).'.pdf';
        Pdf::loadView('surat.pdf', ['arsip' => $arsip])->setPaper('a4', 'portrait')->save($path, 'local');
        $arsip->update(['file_surat' => $path]);

        return redirect()->route('admin.arsip.index', ['detail' => $arsip->id_arsip])
            ->with('status', 'PDF surat berhasil di-generate dari template.');
    }

    /**
     * Unggah file surat final bertanda tangan (FR-22, opsi Gabungan — menimpa hasil generate).
     */
    public function upload(Request $request, ArsipSurat $arsip): RedirectResponse
    {
        $request->validate(
            ['file_surat' => ['required', 'file', 'mimes:pdf', 'max:5120']],
            ['file_surat.mimes' => 'File surat harus berformat PDF.', 'file_surat.max' => 'Ukuran maksimal 5 MB.'],
        );

        if ($arsip->file_surat) {
            Storage::disk('local')->delete($arsip->file_surat);
        }
        $arsip->update(['file_surat' => $request->file('file_surat')->store('surat', 'local')]);

        return redirect()->route('admin.arsip.index', ['detail' => $arsip->id_arsip])
            ->with('status', 'File surat final berhasil diunggah.');
    }

    public function download(ArsipSurat $arsip)
    {
        abort_unless($arsip->file_surat && Storage::disk('local')->exists($arsip->file_surat), 404);

        return Storage::disk('local')->download($arsip->file_surat, 'surat-'.str_replace(['/', '\\'], '-', $arsip->nomor_surat).'.pdf');
    }
}
