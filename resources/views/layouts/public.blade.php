<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4 sm:px-6">
            <a href="{{ url('/') }}" class="flex items-center gap-2 text-lg font-semibold text-blue-700">
                <span class="inline-block h-8 w-8 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600"></span>
                <span class="leading-tight">SI Arsip &amp; Administrasi<span class="block text-xs font-normal text-gray-500">Desa Meunasah Cut</span></span>
            </a>
            <nav class="flex items-center gap-2 text-sm font-medium sm:gap-4">
                <a href="{{ url('/') }}" class="hidden text-gray-600 hover:text-gray-900 sm:inline">Beranda</a>
                <a href="{{ url('/') }}#layanan" class="hidden text-gray-600 hover:text-gray-900 sm:inline">Layanan</a>
                <a href="{{ route('informasi.index') }}" class="text-gray-600 hover:text-gray-900">Informasi</a>
                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="rounded-lg bg-blue-600 px-3 py-1.5 text-white hover:bg-blue-500">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-gray-700 hover:bg-gray-50">Login</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-blue-600 px-3 py-1.5 text-white hover:bg-blue-500">Registrasi</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @if (session('status'))
            <div class="mb-6 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="border-t border-gray-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-6 text-center text-xs text-gray-400 sm:px-6">
            &copy; {{ now()->year }} Desa Meunasah Cut — Sistem Informasi Arsip &amp; Administrasi Desa
        </div>
    </footer>
</body>
</html>
