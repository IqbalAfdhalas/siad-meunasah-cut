@extends('layouts.app')

@section('title', 'Dashboard Masyarakat · ' . config('app.name'))

@section('nav')
    <span class="hidden text-gray-500 sm:inline">Halo, {{ auth()->user()->nama }}</span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="rounded-lg bg-gray-100 px-3 py-1.5 text-gray-700 transition hover:bg-gray-200">Keluar</button>
    </form>
@endsection

@section('content')
    <h1 class="text-2xl font-bold text-gray-900">Dashboard Masyarakat</h1>
    <p class="mt-2 max-w-2xl text-gray-600">
        Ringkasan & navigasi warga akan dilengkapi pada task <em>Shell Dashboard</em> (FR-17):
        ajukan surat, status pengajuan, informasi desa, pengaduan, dan notifikasi.
    </p>
@endsection
