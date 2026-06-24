<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tegakkan status akun di SETIAP request (bukan hanya saat login).
 *
 * Tanpa ini, pengguna yang dinonaktifkan admin di tengah sesi (atau yang masuk
 * via cookie "remember me") tetap punya akses sampai sesi kedaluwarsa. Middleware
 * ini melengkapi pengecekan login-time di LoginRequest::authenticate().
 */
class EnsureActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->aktif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'login' => 'Akun Anda telah dinonaktifkan. Hubungi admin desa.',
            ]);
        }

        return $next($request);
    }
}
