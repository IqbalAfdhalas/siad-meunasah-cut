@extends('layouts.public')

@section('title', 'Beranda · ' . config('app.name'))

@section('content')
    @php
        $isMasyarakat = auth()->check() && auth()->user()->isMasyarakat();
        $fallback     = auth()->check() ? route(auth()->user()->dashboardRoute()) : route('login');
        $ajukanUrl    = $isMasyarakat ? route('pengajuan.create') : $fallback;
        $statusUrl    = $isMasyarakat ? route('pengajuan.index')  : $fallback;
        $unduhUrl     = $isMasyarakat ? route('unduh.index')      : $fallback;
    @endphp

    {{-- Hero --}}
    <section class="grid items-center gap-10 py-8 lg:grid-cols-2 lg:gap-12 lg:py-12">
        <div>
            <span class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-3 py-1 text-xs font-semibold text-gray-600 shadow-sm">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Pelayanan surat online &amp; arsip digital
            </span>
            <h1 class="mt-5 text-4xl font-bold leading-tight tracking-tight text-gray-900 sm:text-5xl">Ajukan Surat Tanpa Datang ke Kantor Desa</h1>
            <p class="mt-5 max-w-xl text-base text-gray-500">Sistem informasi arsip dan dokumen administrasi desa berbasis web untuk pengajuan surat, pemantauan status, dan akses informasi kegiatan desa.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ $ajukanUrl }}" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-500">Ajukan Surat</a>
                <a href="{{ route('informasi.index') }}" class="rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Lihat Informasi Desa</a>
            </div>
        </div>

        <div class="relative">
            <div class="pointer-events-none absolute -inset-4 -z-10 rounded-3xl bg-blue-500/20 blur-3xl"></div>
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="text-base font-bold text-gray-900">Ringkasan Layanan</h2>
                <div class="mt-4 grid grid-cols-2 gap-3">
                    @foreach ([['24/7', 'Akses layanan'], ['Online', 'Pengajuan surat'], ['Arsip', 'Dokumen digital'], ['Status', 'Real-time']] as [$nilai, $label])
                        <div class="rounded-xl border border-gray-100 bg-gray-50 px-4 py-3">
                            <p class="text-lg font-bold text-gray-900">{{ $nilai }}</p>
                            <p class="text-xs text-gray-500">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="mt-3 space-y-2">
                    @foreach ([['Surat Domisili', 'Pengajuan cepat'], ['Surat Pengantar', 'Upload berkas']] as [$judul, $sub])
                        <a href="{{ $ajukanUrl }}" class="flex items-center justify-between rounded-xl border border-gray-100 bg-white px-4 py-3 hover:bg-gray-50">
                            <span>
                                <span class="block text-sm font-semibold text-gray-900">{{ $judul }}</span>
                                <span class="block text-xs text-gray-500">{{ $sub }}</span>
                            </span>
                            <span class="text-gray-400">&rarr;</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Layanan Utama --}}
    <section id="layanan" class="scroll-mt-24 border-t border-gray-100 py-12">
        <div class="flex flex-wrap items-end justify-between gap-2">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Layanan Utama</h2>
                <p class="mt-1 text-sm text-gray-500">Fitur untuk masyarakat</p>
            </div>
            <span class="text-xs font-medium text-gray-400">Berbasis web &amp; terstruktur</span>
        </div>
        <div class="mt-6 grid gap-4 sm:grid-cols-3">
            @foreach ([
                ['A', 'Ajukan Surat', 'Isi formulir pengajuan surat dan kirim secara online.', $ajukanUrl],
                ['S', 'Status Pengajuan', 'Pantau proses verifikasi dan deadline penyelesaian.', $statusUrl],
                ['D', 'Unduh Surat', 'Unduh surat yang sudah selesai dalam format digital.', $unduhUrl],
            ] as [$badge, $judul, $desc, $url])
                <a href="{{ $url }}" class="block rounded-xl border border-gray-100 bg-white p-5 shadow-sm transition hover:border-blue-200 hover:shadow">
                    <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-base font-bold text-blue-600">{{ $badge }}</span>
                    <h3 class="mt-4 font-semibold text-gray-900">{{ $judul }}</h3>
                    <p class="mt-1 text-sm text-gray-500">{{ $desc }}</p>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Informasi & Kegiatan Desa --}}
    <section class="border-t border-gray-100 py-12">
        <div class="flex flex-wrap items-end justify-between gap-2">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Informasi &amp; Kegiatan Desa</h2>
                <p class="mt-1 text-sm text-gray-500">Referensi kegiatan desa untuk masyarakat &amp; mahasiswa KKN</p>
            </div>
            <span class="text-xs font-medium text-gray-400">Update terbaru</span>
        </div>
        <div class="mt-6 grid gap-5 md:grid-cols-2">
            {{-- Pengumuman --}}
            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <h3 class="font-semibold text-gray-900">Pengumuman</h3>
                <div class="mt-3 divide-y divide-gray-100">
                    @forelse ($pengumuman as $item)
                        <a href="{{ route('informasi.show', $item) }}" class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0 hover:bg-gray-50">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-medium text-gray-900">{{ $item->judul }}</span>
                                <span class="block truncate text-xs text-gray-500">{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 40) }}</span>
                            </span>
                            <span class="shrink-0 text-xs text-gray-400">{{ $item->tanggal_publikasi?->format('d M') }}</span>
                        </a>
                    @empty
                        <p class="py-6 text-center text-sm text-gray-400">Belum ada pengumuman.</p>
                    @endforelse
                </div>
            </div>

            {{-- Kegiatan --}}
            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <h3 class="font-semibold text-gray-900">Kegiatan</h3>
                <div class="mt-3 divide-y divide-gray-100">
                    @forelse ($kegiatan as $item)
                        <a href="{{ route('informasi.show', $item) }}" class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0 hover:bg-gray-50">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-medium text-gray-900">{{ $item->judul }}</span>
                                <span class="block truncate text-xs text-gray-500">{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 40) }}</span>
                            </span>
                            <span class="shrink-0 text-xs text-gray-400">{{ $item->tanggal_publikasi?->format('d M') }}</span>
                        </a>
                    @empty
                        <p class="py-6 text-center text-sm text-gray-400">Belum ada kegiatan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
