@extends('layouts.guest')

@section('title', 'Lupa Password · ' . config('app.name'))

@section('content')
    @php
        $input = 'mt-1 block w-full rounded-lg border border-slate-700 bg-slate-800/60 px-3 py-2 text-sm text-slate-100 placeholder-slate-500 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500';
        $label = 'block text-sm font-medium text-slate-300';
    @endphp

    <div class="mx-auto w-full max-w-md rounded-2xl border border-slate-800 bg-slate-900/70 p-6 shadow-2xl backdrop-blur sm:p-8">
        <div class="mb-5 flex items-center gap-3">
            <span class="inline-block h-9 w-9 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600"></span>
            <span class="font-semibold">SI Arsip Desa</span>
        </div>

        <h1 class="text-xl font-bold">Lupa Password</h1>
        <p class="mb-5 text-sm text-slate-400">Masukkan email akun Anda. Kami akan mengirim tautan untuk menyetel ulang password.</p>

        @if (session('status'))
            <div class="mb-4 rounded-lg border border-blue-500/30 bg-blue-500/10 px-4 py-3 text-sm text-blue-200">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="{{ $label }}">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       placeholder="email@contoh.com" class="{{ $input }}">
            </div>
            <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-500">
                Kirim Tautan Reset
            </button>
        </form>

        <div class="mt-5 text-sm">
            <a href="{{ route('login') }}" class="font-medium text-blue-400 hover:underline">← Kembali ke Login</a>
        </div>
    </div>
@endsection
