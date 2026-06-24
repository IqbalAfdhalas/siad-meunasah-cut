<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

/**
 * Kirim tautan reset password via email (FR-04).
 * Di XAMPP MAIL_MAILER=log → tautan muncul di storage/logs/laravel.log.
 * Fallback: admin reset manual via Data Pengguna (FR-28).
 */
class PasswordResetLinkController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(
            ['email' => ['required', 'email']],
            ['email.required' => 'Email wajib diisi.', 'email.email' => 'Format email tidak valid.'],
        );

        // Kirim tautan; abaikan hasil spesifik demi anti-enumerasi akun.
        Password::sendResetLink($request->only('email'));

        return back()->with('status', 'Jika email terdaftar, tautan reset password telah dikirim. (Lingkungan XAMPP: tautan tercatat di storage/logs/laravel.log.)');
    }
}
