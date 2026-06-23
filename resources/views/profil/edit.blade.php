@extends('layouts.app')

@section('title', 'Profil Saya · ' . config('app.name'))
@section('page-title', 'Profil Saya')
@section('page-subtitle', 'Perbarui data diri & password Anda')

@section('content')
    @php
        $input = 'mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500';
        $readonly = 'mt-1 block w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-500';
    @endphp

    <div class="max-w-3xl rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('profil.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            {{-- Read-only: NIK & username tidak dapat diubah sendiri (hubungi admin) --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700">NIK <span class="text-gray-400">(tidak dapat diubah)</span></label>
                    <input type="text" value="{{ $user->nik }}" class="{{ $readonly }}" disabled>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Username <span class="text-gray-400">(dikelola admin)</span></label>
                    <input type="text" value="{{ $user->username ?: '—' }}" class="{{ $readonly }}" disabled>
                </div>
            </div>

            <div>
                <label for="nama" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                <input id="nama" name="nama" type="text" required value="{{ old('nama', $user->nama) }}" class="{{ $input }}">
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
                <input id="alamat" name="alamat" type="text" value="{{ old('alamat', $user->alamat) }}" class="{{ $input }}">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="{{ $input }}">
                </div>
                <div>
                    <label for="no_hp" class="block text-sm font-medium text-gray-700">No. HP</label>
                    <input id="no_hp" name="no_hp" type="tel" required value="{{ old('no_hp', $user->no_hp) }}" class="{{ $input }}">
                </div>
            </div>

            <div class="border-t border-gray-100 pt-4">
                <p class="text-sm font-semibold text-gray-700">Ubah Password <span class="font-normal text-gray-400">(kosongkan bila tidak diubah)</span></p>
                <div class="mt-2 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">Password Baru</label>
                        <input id="password" name="password" type="password" class="{{ $input }}">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="{{ $input }}">
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
