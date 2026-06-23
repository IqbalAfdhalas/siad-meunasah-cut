@extends('layouts.guest')

@section('title', 'Daftar Akun · ' . config('app.name'))

@section('content')
    <h1 class="mb-1 text-xl font-bold text-gray-900">Daftar Akun</h1>
    <p class="mb-6 text-sm text-gray-500">Buat akun warga untuk mengakses layanan administrasi desa.</p>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $input = 'mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500';
    @endphp

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="nama" class="block text-sm font-medium text-gray-700">Nama lengkap</label>
            <input id="nama" name="nama" type="text" value="{{ old('nama') }}" required autofocus class="{{ $input }}">
        </div>

        <div>
            <label for="nik" class="block text-sm font-medium text-gray-700">NIK <span class="text-gray-400">(16 digit)</span></label>
            <input id="nik" name="nik" type="text" inputmode="numeric" maxlength="16" value="{{ old('nik') }}" required class="{{ $input }}">
        </div>

        <div>
            <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
            <textarea id="alamat" name="alamat" rows="2" class="{{ $input }}">{{ old('alamat') }}</textarea>
        </div>

        <div>
            <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" required class="{{ $input }}">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="{{ $input }}">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Password <span class="text-gray-400">(min. 8 karakter)</span></label>
            <input id="password" name="password" type="password" required class="{{ $input }}">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required class="{{ $input }}">
        </div>

        <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2">
            Daftar
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-medium text-emerald-700 hover:underline">Masuk di sini</a>
    </p>
@endsection
