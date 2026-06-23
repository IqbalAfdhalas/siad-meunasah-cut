@extends('layouts.app')

@section('title', 'Dashboard Admin · ' . config('app.name'))

@section('nav')
    <span class="hidden text-gray-500 sm:inline">Admin: {{ auth()->user()->nama }}</span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="rounded-lg bg-gray-100 px-3 py-1.5 text-gray-700 transition hover:bg-gray-200">Keluar</button>
    </form>
@endsection

@section('content')
    <h1 class="text-2xl font-bold text-gray-900">Dashboard Admin</h1>
    <p class="mt-2 max-w-2xl text-gray-600">
        Ringkasan antrian kerja & navigasi menu admin akan dilengkapi pada task <em>Shell Dashboard</em> (FR-17):
        pengajuan masuk, arsip, jenis surat, pengaduan, informasi desa, dan data pengguna.
    </p>
@endsection
