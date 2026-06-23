@extends('layouts.guest')

@section('title', 'Daftar Akun · ' . config('app.name'))

@section('content')
    @php
        $input = 'mt-1 block w-full rounded-lg border border-slate-700 bg-slate-800/60 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500';
        $label = 'block text-sm font-medium text-slate-300';
    @endphp

    <div class="mx-auto grid w-full max-w-4xl overflow-hidden rounded-2xl border border-slate-800 bg-slate-900/70 shadow-2xl backdrop-blur md:grid-cols-2">
        {{-- Panel kiri: brand & ajakan --}}
        <div class="hidden flex-col justify-center gap-4 border-r border-slate-800 p-8 md:flex">
            <div class="flex items-center gap-3">
                <span class="inline-block h-10 w-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600"></span>
                <div>
                    <p class="font-semibold leading-tight">SI Arsip &amp; Administrasi</p>
                    <p class="text-xs text-slate-400">Desa Meunasah Cut</p>
                </div>
            </div>
            <h1 class="text-2xl font-bold leading-snug">Buat akun masyarakat</h1>
            <p class="text-sm leading-relaxed text-slate-400">
                Registrasi diperlukan untuk pengajuan surat, pemantauan status, dan pengunduhan surat yang sudah selesai.
            </p>
            <p class="mt-2 text-xs text-slate-500">Catatan: Data digunakan untuk pelayanan administrasi desa.</p>
        </div>

        {{-- Panel kanan: form --}}
        <div class="p-6 sm:p-8">
            <h2 class="text-lg font-bold">Form Registrasi</h2>
            <p class="mb-5 text-sm text-slate-400">Isi data dengan benar.</p>

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nik" class="{{ $label }}">NIK</label>
                        <input id="nik" name="nik" type="text" inputmode="numeric" maxlength="16"
                               value="{{ old('nik') }}" required autofocus placeholder="16 digit NIK" class="{{ $input }}">
                    </div>
                    <div>
                        <label for="nama" class="{{ $label }}">Nama Lengkap</label>
                        <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required
                               placeholder="Nama sesuai KTP" class="{{ $input }}">
                    </div>
                </div>

                <div>
                    <label for="alamat" class="{{ $label }}">Alamat</label>
                    <input id="alamat" name="alamat" type="text" value="{{ old('alamat') }}"
                           placeholder="Masukkan alamat" class="{{ $input }}">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="email" class="{{ $label }}">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required
                               placeholder="nama@email.com" class="{{ $input }}">
                    </div>
                    <div>
                        <label for="no_hp" class="{{ $label }}">No. HP</label>
                        <input id="no_hp" name="no_hp" type="tel" value="{{ old('no_hp') }}" required
                               placeholder="08xxxxxxxxxx" class="{{ $input }}">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="{{ $label }}">Password</label>
                        <input id="password" name="password" type="password" required
                               placeholder="Min. 8 karakter" class="{{ $input }}">
                    </div>
                    <div>
                        <label for="password_confirmation" class="{{ $label }}">Konfirmasi Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required class="{{ $input }}">
                    </div>
                </div>

                <button type="submit"
                        class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-slate-900">
                    Daftar
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-400">
                <a href="{{ route('login') }}" class="font-medium text-blue-400 hover:underline">Sudah punya akun? Login</a>
            </p>
        </div>
    </div>
@endsection
