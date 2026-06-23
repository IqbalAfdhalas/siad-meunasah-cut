<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Registrasi akun masyarakat (FR-01).
 */
class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = User::create([
            'nama' => $data['nama'],
            'nik' => $data['nik'],
            'alamat' => $data['alamat'] ?? null,
            'email' => $data['email'],
            'no_hp' => $data['no_hp'],
            // username tidak diisi warga (null) — identitas via NIK/email (mockup 3.11/3.12)
            'password' => $data['password'], // di-hash otomatis (cast 'hashed', NFR-S1)
            'role' => 'masyarakat',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route($user->dashboardRoute())
            ->with('status', 'Registrasi berhasil. Selamat datang, '.$user->nama.'!');
    }
}
