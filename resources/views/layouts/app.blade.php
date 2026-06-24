<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin();
    $initials = collect(explode(' ', trim($user->nama ?? '')))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('');
    $nav = $isAdmin ? [
        ['label' => 'Dashboard', 'icon' => 'grid', 'url' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard')],
        ['label' => 'Pengajuan Masuk', 'icon' => 'inbox', 'url' => route('admin.pengajuan.index'), 'active' => request()->routeIs('admin.pengajuan.*')],
        ['label' => 'Verifikasi & Deadline', 'icon' => 'check', 'url' => route('admin.pengajuan.index', ['status' => 'menunggu_verifikasi']), 'active' => false],
        ['label' => 'Arsip Surat', 'icon' => 'archive', 'url' => route('admin.arsip.index'), 'active' => request()->routeIs('admin.arsip.*')],
        ['label' => 'Jenis Surat', 'icon' => 'doc', 'url' => route('admin.jenis-surat.index'), 'active' => request()->routeIs('admin.jenis-surat.*')],
        ['label' => 'Pengaduan Masuk', 'icon' => 'chat', 'url' => route('admin.pengaduan.index'), 'active' => request()->routeIs('admin.pengaduan.*')],
        ['label' => 'Informasi Desa', 'icon' => 'info', 'url' => route('admin.informasi.index'), 'active' => request()->routeIs('admin.informasi.*')],
        ['label' => 'Notifikasi', 'icon' => 'bell', 'url' => route('notifikasi.index'), 'active' => request()->routeIs('notifikasi.*')],
        ['label' => 'Data Pengguna', 'icon' => 'users', 'url' => route('admin.pengguna.index'), 'active' => request()->routeIs('admin.pengguna.*')],
    ] : [
        ['label' => 'Dashboard', 'icon' => 'grid', 'url' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
        ['label' => 'Ajukan Surat', 'icon' => 'doc', 'url' => route('pengajuan.create'), 'active' => request()->routeIs('pengajuan.create')],
        ['label' => 'Status Pengajuan', 'icon' => 'clock', 'url' => route('pengajuan.index'), 'active' => request()->routeIs('pengajuan.index') || request()->routeIs('pengajuan.edit')],
        ['label' => 'Unduh Surat', 'icon' => 'download', 'url' => route('unduh.index'), 'active' => request()->routeIs('unduh.index')],
        ['label' => 'Pengaduan', 'icon' => 'chat', 'url' => route('pengaduan.index'), 'active' => request()->routeIs('pengaduan.*')],
        ['label' => 'Notifikasi', 'icon' => 'bell', 'url' => route('notifikasi.index'), 'active' => request()->routeIs('notifikasi.*')],
        ['label' => 'Informasi Desa', 'icon' => 'info', 'url' => route('informasi.index'), 'active' => request()->routeIs('informasi.*')],
    ];
@endphp

<div class="flex min-h-screen">
    {{-- Backdrop drawer (mobile) --}}
    <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-black/40 md:hidden"></div>

    {{-- Sidebar gelap (acuan mockup 3.13 / 3.18) — off-canvas drawer di mobile, statis di desktop --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 -translate-x-full flex-col bg-slate-900 text-slate-300 transition-transform duration-200 md:static md:translate-x-0 md:flex">
        <div class="flex items-center gap-3 px-5 py-5">
            <span class="inline-block h-9 w-9 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600"></span>
            <div class="leading-tight">
                <p class="text-sm font-semibold text-white">SI Arsip &amp; Administrasi</p>
                <p class="text-xs text-slate-400">Desa Meunasah Cut</p>
            </div>
            <button id="sidebar-close" type="button" class="ml-auto inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white md:hidden" aria-label="Tutup menu">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="M6 6l12 12"/></svg>
            </button>
        </div>

        <p class="px-5 pb-2 pt-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
            {{ $isAdmin ? 'Admin (Sekretaris Desa)' : 'Masyarakat' }}
        </p>

        <nav class="flex-1 space-y-1 px-3">
            @foreach ($nav as $item)
                <a href="{{ $item['url'] }}"
                   @if ($item['url'] === '#') title="Segera (menyusul per fase)" @endif
                   class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition
                          {{ $item['active'] ? 'bg-slate-800 text-white' : 'text-slate-400 hover:bg-slate-800/60 hover:text-white' }}">
                    <x-nav-icon :name="$item['icon']" class="h-[18px] w-[18px] {{ $item['active'] ? 'text-blue-400' : '' }}" />
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="p-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-slate-400 transition hover:bg-slate-800/60 hover:text-white">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M15 17l5-5-5-5"/><path d="M20 12H9"/><path d="M9 4H5a1 1 0 00-1 1v14a1 1 0 001 1h4"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Kolom konten --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between gap-4 border-b border-gray-200 bg-white px-4 py-4 sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button id="sidebar-toggle" type="button" class="-ml-1 inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-600 hover:bg-gray-100 md:hidden" aria-label="Buka menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M3 12h18"/><path d="M3 18h18"/></svg>
                </button>
                <div class="min-w-0">
                    <h1 class="truncate text-lg font-bold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                    <p class="truncate text-sm text-gray-500">@yield('page-subtitle')</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @if ($isAdmin)
                    <span class="hidden items-center gap-1.5 rounded-full bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-700 sm:inline-flex">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 9h18"/><path d="M8 3v4"/><path d="M16 3v4"/></svg>
                        Hari ini: {{ now()->format('d-m-Y') }}
                    </span>
                @endif
                <a href="{{ route('notifikasi.index') }}" title="Notifikasi"
                   class="relative inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-50 hover:text-gray-700">
                    <x-nav-icon name="bell" class="h-5 w-5" />
                    @if (($unreadNotif ?? 0) > 0)
                        <span class="absolute -right-0.5 -top-0.5 inline-flex min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold leading-4 text-white">
                            {{ $unreadNotif > 9 ? '9+' : $unreadNotif }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('profil.edit') }}" title="Kelola profil" class="flex items-center gap-3 rounded-lg px-1 py-1 transition hover:bg-gray-50">
                    <span class="hidden text-right sm:block">
                        <span class="block text-sm font-semibold text-gray-900">{{ $user->nama }}</span>
                        <span class="block text-xs text-gray-500">{{ $isAdmin ? 'Admin' : 'Masyarakat' }}</span>
                    </span>
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-700">
                        {{ strtoupper($initials) ?: 'U' }}
                    </span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="md:hidden">
                    @csrf
                    <button type="submit" class="rounded-lg bg-gray-100 px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-200">Keluar</button>
                </form>
            </div>
        </header>

        <main class="px-4 py-6 sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-6 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    (function () {
        var btn = document.getElementById('sidebar-toggle');
        var closeBtn = document.getElementById('sidebar-close');
        var sb = document.getElementById('sidebar');
        var bd = document.getElementById('sidebar-backdrop');
        if (!btn || !sb || !bd) return;
        var open = function () { sb.classList.remove('-translate-x-full'); bd.classList.remove('hidden'); };
        var close = function () { sb.classList.add('-translate-x-full'); bd.classList.add('hidden'); };
        btn.addEventListener('click', open);
        bd.addEventListener('click', close);
        if (closeBtn) closeBtn.addEventListener('click', close);
    })();
</script>
</body>
</html>
