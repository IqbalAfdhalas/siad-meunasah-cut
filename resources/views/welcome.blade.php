@extends('layouts.public')

@section('title', 'Beranda · ' . config('app.name'))

@section('content')
    {{-- Hero --}}
    <section class="overflow-hidden rounded-2xl border border-gray-100 bg-gradient-to-br from-slate-900 to-blue-900 px-6 py-12 text-white shadow-sm sm:px-10 sm:py-16">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-blue-100 ring-1 ring-inset ring-white/20">
                Pelayanan Administrasi Digital
            </span>
            <h1 class="mt-4 text-3xl font-bold leading-tight sm:text-4xl">Sistem Informasi Arsip &amp; Dokumen Administrasi Desa Meunasah Cut</h1>
            <p class="mt-4 text-blue-100">Ajukan surat, pantau status secara real-time, akses informasi &amp; kegiatan desa, dan sampaikan pengaduan — semua dalam satu tempat, kapan saja.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="rounded-lg bg-white px-5 py-2.5 text-sm font-semibold text-blue-900 hover:bg-blue-50">Buka Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="rounded-lg bg-white px-5 py-2.5 text-sm font-semibold text-blue-900 hover:bg-blue-50">Daftar Sekarang</a>
                    <a href="{{ route('login') }}" class="rounded-lg border border-white/30 px-5 py-2.5 text-sm font-semibold text-white hover:bg-white/10">Login</a>
                @endauth
                <a href="{{ route('informasi.index') }}" class="rounded-lg border border-white/30 px-5 py-2.5 text-sm font-semibold text-white hover:bg-white/10">Lihat Informasi Desa</a>
            </div>
        </div>
    </section>

    {{-- Layanan --}}
    <section class="mt-10">
        <h2 class="text-lg font-bold text-gray-900">Layanan Utama</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $fitur = [
                    ['judul' => 'Pengajuan Surat', 'desc' => 'Ajukan surat keterangan/pengantar online dengan unggah berkas pendukung.'],
                    ['judul' => 'Pantau Status', 'desc' => 'Lihat progres verifikasi, deadline, dan unduh surat jadi (PDF).'],
                    ['judul' => 'Informasi & Kegiatan', 'desc' => 'Berita, pengumuman, dan pendaftaran kegiatan desa.'],
                    ['judul' => 'Pengaduan', 'desc' => 'Sampaikan keluhan dengan bukti foto dan pantau tindak lanjutnya.'],
                ];
            @endphp
            @foreach ($fitur as $f)
                <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                    <h3 class="font-semibold text-gray-900">{{ $f['judul'] }}</h3>
                    <p class="mt-1 text-sm text-gray-500">{{ $f['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Informasi terbaru --}}
    <section class="mt-10">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-lg font-bold text-gray-900">Informasi Desa Terbaru</h2>
            <a href="{{ route('informasi.index') }}" class="text-sm font-semibold text-blue-600 hover:underline">Lihat semua →</a>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($informasi as $item)
                <article class="flex flex-col overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                    <div class="aspect-[16/9] w-full bg-gray-100">
                        @if ($item->gambar)
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->gambar) }}" alt="{{ $item->judul }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center text-gray-300"><span class="text-4xl font-bold">{{ strtoupper(substr($item->kategori, 0, 1)) }}</span></div>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col p-5">
                        <span class="mb-2 w-max rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold capitalize text-blue-700">{{ $item->kategori }}</span>
                        <h3 class="font-semibold text-gray-900">{{ $item->judul }}</h3>
                        <p class="mt-2 flex-1 text-sm text-gray-600">{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 110) }}</p>
                        <a href="{{ route('informasi.show', $item) }}" class="mt-4 inline-flex w-max text-sm font-semibold text-blue-600 hover:underline">Baca Detail →</a>
                    </div>
                </article>
            @empty
                <p class="col-span-full rounded-xl border border-gray-100 bg-white px-5 py-10 text-center text-sm text-gray-400">Belum ada informasi yang dipublikasikan.</p>
            @endforelse
        </div>
    </section>
@endsection
