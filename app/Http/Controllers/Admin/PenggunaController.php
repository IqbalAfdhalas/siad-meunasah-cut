<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PenggunaRequest;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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

        // Jangan hapus admin terakhir (cegah kehilangan akses pengelolaan).
        if ($pengguna->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Tidak dapat menghapus admin terakhir.');
        }

        // Cegah error 500 (pelanggaran FK): pengguna yang masih punya data terkait tak boleh dihapus.
        if ($pengguna->pengajuan()->exists() || $pengguna->pengaduan()->exists() || $pengguna->notifikasi()->exists()) {
            return back()->with('error', 'Pengguna tidak dapat dihapus karena masih memiliki data (pengajuan/pengaduan/notifikasi). Nonaktifkan saja.');
        }

        try {
            $pengguna->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Pengguna tidak dapat dihapus karena masih terkait data lain. Nonaktifkan saja.');
        }

        return redirect()->route('admin.pengguna.index')->with('status', 'Pengguna berhasil dihapus.');
    }

    public function resetPassword(User $pengguna): RedirectResponse
    {
        // Password acak sekali-pakai (bukan string tetap yang mudah ditebak); pengguna wajib menggantinya saat login.
        $sementara = Str::password(10, symbols: false);
        $pengguna->update([
            'password' => $sementara,            // cast 'hashed' meng-hash otomatis
            'must_change_password' => true,      // dipaksa ganti di login berikutnya
            'remember_token' => null,            // batalkan sesi "ingat saya" lama
        ]);

        return back()->with('status', "Password sementara untuk \"{$pengguna->nama}\": {$sementara} — pengguna wajib menggantinya saat login berikutnya.");
    }

    public function toggleAktif(User $pengguna): RedirectResponse
    {
        if ((int) $pengguna->id_user === (int) auth()->id()) {
            return back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }

        $akanNonaktif = $pengguna->aktif;

        // Jangan nonaktifkan admin terakhir yang masih aktif (cegah lockout pengelolaan).
        if ($akanNonaktif && $pengguna->isAdmin() && User::where('role', 'admin')->where('aktif', true)->count() <= 1) {
            return back()->with('error', 'Tidak dapat menonaktifkan admin aktif terakhir.');
        }

        $pengguna->update([
            'aktif' => ! $pengguna->aktif,
            // Saat dinonaktifkan, batalkan "ingat saya" agar tak bisa re-auth via cookie (lihat juga middleware EnsureActive).
            'remember_token' => $akanNonaktif ? null : $pengguna->remember_token,
        ]);

        return back()->with('status', $pengguna->aktif ? 'Pengguna diaktifkan.' : 'Pengguna dinonaktifkan.');
    }
}
