@extends('layouts.app')

@php $editing = $pengguna->exists; @endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Pengguna · ' . config('app.name'))
@section('page-title', ($editing ? 'Edit' : 'Tambah') . ' Pengguna')
@section('page-subtitle', 'Data akun masyarakat atau admin desa')

@section('content')
    @php
        $input = 'mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500';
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

        <form method="POST" action="{{ $editing ? route('admin.pengguna.update', $pengguna) : route('admin.pengguna.store') }}" class="space-y-4">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input id="nama" name="nama" type="text" required value="{{ old('nama', $pengguna->nama) }}" class="{{ $input }}">
                </div>
                <div>
                    <label for="nik" class="block text-sm font-medium text-gray-700">NIK <span class="text-gray-400">(16 digit)</span></label>
                    <input id="nik" name="nik" type="text" inputmode="numeric" maxlength="16" required value="{{ old('nik', $pengguna->nik) }}" class="{{ $input }}">
                </div>
            </div>

            <div>
                <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
                <input id="alamat" name="alamat" type="text" value="{{ old('alamat', $pengguna->alamat) }}" class="{{ $input }}">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" name="email" type="email" required value="{{ old('email', $pengguna->email) }}" class="{{ $input }}">
                </div>
                <div>
                    <label for="no_hp" class="block text-sm font-medium text-gray-700">No. HP</label>
                    <input id="no_hp" name="no_hp" type="tel" required value="{{ old('no_hp', $pengguna->no_hp) }}" placeholder="08xxxxxxxxxx" class="{{ $input }}">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                    <select id="role" name="role" class="{{ $input }}">
                        <option value="masyarakat" @selected(old('role', $pengguna->role) === 'masyarakat')>Masyarakat</option>
                        <option value="admin" @selected(old('role', $pengguna->role) === 'admin')>Admin</option>
                    </select>
                </div>
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700">Username <span class="text-gray-400">(opsional, untuk admin)</span></label>
                    <input id="username" name="username" type="text" value="{{ old('username', $pengguna->username) }}" class="{{ $input }}">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">
                        Password @if ($editing)<span class="text-gray-400">(kosongkan bila tidak diubah)</span>@endif
                    </label>
                    <input id="password" name="password" type="password" @if(! $editing) required @endif class="{{ $input }}">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" @if(! $editing) required @endif class="{{ $input }}">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">
                    {{ $editing ? 'Simpan Perubahan' : 'Simpan' }}
                </button>
                <a href="{{ route('admin.pengguna.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
