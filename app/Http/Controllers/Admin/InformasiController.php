<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InformasiRequest;
use App\Models\InformasiDesa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Kelola informasi/kegiatan desa (FR-27) + daftar pendaftar kegiatan (FR-13) — admin.
 */
class InformasiController extends Controller
{
    public function index(Request $request): View
    {
        $items = InformasiDesa::withCount('pendaftaran')
            ->when(in_array($request->input('kategori'), ['berita', 'pengumuman', 'kegiatan', 'dokumentasi'], true),
                fn ($q) => $q->where('kategori', $request->input('kategori')))
            ->when(in_array($request->input('status'), ['draf', 'terbit'], true),
                fn ($q) => $q->where('status', $request->input('status')))
            ->orderByDesc('id_informasi')
            ->paginate(10)
            ->withQueryString();

        return view('admin.informasi.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.informasi.form', ['informasi' => new InformasiDesa(['kategori' => 'pengumuman'])]);
    }

    public function store(InformasiRequest $request): RedirectResponse
    {
        InformasiDesa::create($this->payload($request));

        return redirect()->route('admin.informasi.index')->with('status', 'Informasi berhasil disimpan.');
    }

    public function edit(InformasiDesa $informasi): View
    {
        return view('admin.informasi.form', compact('informasi'));
    }

    public function update(InformasiRequest $request, InformasiDesa $informasi): RedirectResponse
    {
        $informasi->update($this->payload($request, $informasi));

        return redirect()->route('admin.informasi.index')->with('status', 'Informasi berhasil diperbarui.');
    }

    public function destroy(InformasiDesa $informasi): RedirectResponse
    {
        if ($informasi->gambar) {
            Storage::disk('public')->delete($informasi->gambar);
        }
        $informasi->delete();

        return redirect()->route('admin.informasi.index')->with('status', 'Informasi dihapus.');
    }

    /**
     * Daftar warga yang mendaftar kegiatan (FR-13, sisi admin).
     */
    public function pendaftar(InformasiDesa $informasi): View
    {
        $informasi->load(['pendaftaran' => fn ($q) => $q->with('user')->orderByDesc('tanggal_daftar')]);

        return view('admin.informasi.pendaftar', compact('informasi'));
    }

    /**
     * Susun data simpan: status dari tombol (Publish/Draf), gambar, penulis.
     *
     * @return array<string, mixed>
     */
    private function payload(InformasiRequest $request, ?InformasiDesa $informasi = null): array
    {
        $data = $request->safe()->except('gambar');
        $data['status'] = $request->input('action') === 'publish' ? 'terbit' : 'draf';
        $data['pendaftaran_dibuka'] = $request->boolean('pendaftaran_dibuka');
        $data['id_user'] = auth()->id();

        if ($request->hasFile('gambar')) {
            if ($informasi && $informasi->gambar) {
                Storage::disk('public')->delete($informasi->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('informasi', 'public');
        }

        return $data;
    }
}
