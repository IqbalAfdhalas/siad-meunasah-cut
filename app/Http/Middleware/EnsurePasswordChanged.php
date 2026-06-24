<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Paksa pengguna mengganti password sementara (hasil reset admin) sebelum memakai
 * fitur lain. Pengguna dialihkan ke halaman profil; rute profil & logout dikecualikan
 * agar pengguna benar-benar bisa mengganti password / keluar (hindari redirect loop).
 */
class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->must_change_password
            && ! $request->routeIs('profil.*')
            && ! $request->routeIs('logout')) {
            return redirect()->route('profil.edit')->with('error',
                'Demi keamanan, Anda wajib mengganti password sementara terlebih dahulu.');
        }

        return $next($request);
    }
}
