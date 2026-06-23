<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PenggunaRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CRUD Data Pengguna + reset password & aktif/nonaktif (FR-28, mockup 3.23) — admin.
 */
class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $items = User::query()
            ->when($request->filled('cari'), function ($q) use ($request) {
                $s = trim((string) $request->input('cari'));
                $q->where(fn ($w) => $w->where('nama', 'like', "%{$s}%")
                    ->orWhere('nik', 'like', "%{$s}%")
                    ->orWhere('username', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%"));
            })
            ->when(in_array($request->input('role'), ['masyarakat', 'admin'], true), fn ($q) => $q->where('role', $request->input('role')))
            ->when(in_array($request->input('status'), ['aktif', 'nonaktif'], true), fn ($q) => $q->where('aktif', $request->input('status') === 'aktif'))
            ->orderByDesc('id_user')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna.index', compact('items'));
    }

    public function create(): View
    {
        return view('admin.pengguna.form', ['pengguna' => new User(['role' => 'masyarakat'])]);
    }

    public function store(PenggunaRequest $request): RedirectResponse
    {
        User::create($request->validated()); // password di-hash via cast; aktif default true

        return redirect()->route('admin.pengguna.index')->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $pengguna): View
    {
        return view('admin.pengguna.form', ['pengguna' => $pengguna]);
    }

    public function update(PenggunaRequest $request, User $pengguna): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['password'])) {
            unset($data['password']); // jangan ubah password bila dikosongkan
        }
        $pengguna->update($data);

        return redirect()->route('admin.pengguna.index')->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $pengguna): RedirectResponse
    {
        if ((int) $pengguna->id_user === (int) auth()->id()) {
            return back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }
        $pengguna->delete();

        return redirect()->route('admin.pengguna.index')->with('status', 'Pengguna berhasil dihapus.');
    }

    public function resetPassword(User $pengguna): RedirectResponse
    {
        $default = 'password123';
        $pengguna->update(['password' => $default]); // cast 'hashed' meng-hash otomatis

        return back()->with('status', "Password \"{$pengguna->nama}\" direset ke: {$default} — minta pengguna menggantinya setelah login.");
    }

    public function toggleAktif(User $pengguna): RedirectResponse
    {
        if ((int) $pengguna->id_user === (int) auth()->id()) {
            return back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }
        $pengguna->update(['aktif' => ! $pengguna->aktif]);

        return back()->with('status', $pengguna->aktif ? 'Pengguna diaktifkan.' : 'Pengguna dinonaktifkan.');
    }
}
