<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JenisSuratRequest;
use App\Models\JenisSurat;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CRUD Jenis Surat (FR-24) — admin.
 */
class JenisSuratController extends Controller
{
    public function index(): View
    {
        $items = JenisSurat::orderBy('nama_surat')->paginate(10);

        return view('admin.jenis-surat.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.jenis-surat.form', ['jenisSurat' => new JenisSurat]);
    }

    public function store(JenisSuratRequest $request): RedirectResponse
    {
        JenisSurat::create($request->validated());

        return redirect()->route('admin.jenis-surat.index')->with('status', 'Jenis surat berhasil ditambahkan.');
    }

    public function edit(JenisSurat $jenis_surat): View
    {
        return view('admin.jenis-surat.form', ['jenisSurat' => $jenis_surat]);
    }

    public function update(JenisSuratRequest $request, JenisSurat $jenis_surat): RedirectResponse
    {
        $jenis_surat->update($request->validated());

        return redirect()->route('admin.jenis-surat.index')->with('status', 'Jenis surat berhasil diperbarui.');
    }

    public function destroy(JenisSurat $jenis_surat): RedirectResponse
    {
        // Cegah error 500 (pelanggaran FK): jenis surat yang masih dipakai pengajuan tak boleh dihapus.
        if ($jenis_surat->pengajuan()->exists()) {
            return back()->with('error', 'Jenis surat tidak dapat dihapus karena masih digunakan oleh pengajuan.');
        }

        try {
            $jenis_surat->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Jenis surat tidak dapat dihapus karena masih terkait data lain.');
        }

        return redirect()->route('admin.jenis-surat.index')->with('status', 'Jenis surat berhasil dihapus.');
    }
}
