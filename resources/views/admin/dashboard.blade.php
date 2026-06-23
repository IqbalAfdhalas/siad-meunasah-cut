@extends('layouts.app')

@section('title', 'Dashboard Admin · ' . config('app.name'))
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Kelola pengajuan surat, verifikasi, deadline, dan arsip dokumen desa.')

@section('content')
    {{-- CATATAN: data di halaman ini masih DUMMY (contoh tampilan). Diganti query nyata saat modul pengajuan/arsip/pengaduan dibuat (Fase 2+). --}}

    {{-- Statistik --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Total Pengajuan" value="120" />
        <x-stat-card label="Menunggu Verifikasi" value="25" />
        <x-stat-card label="Disetujui" value="80" />
        <x-stat-card label="Perlu Perbaikan" value="15" />
    </div>

    {{-- Aksi Cepat --}}
    <section class="mt-8">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-semibold text-gray-900">Aksi Cepat</h2>
            <span class="text-xs text-gray-400">Shortcut menu admin</span>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $aksi = [
                    ['icon' => 'inbox', 'tone' => 'bg-blue-50 text-blue-600', 'judul' => 'Pengajuan Masuk', 'desc' => 'Lihat permohonan terbaru dari masyarakat.'],
                    ['icon' => 'check', 'tone' => 'bg-emerald-50 text-emerald-600', 'judul' => 'Verifikasi', 'desc' => 'Periksa berkas dan ubah status pengajuan.'],
                    ['icon' => 'calendar', 'tone' => 'bg-rose-50 text-rose-600', 'judul' => 'Deadline', 'desc' => 'Tentukan estimasi selesai surat.'],
                    ['icon' => 'archive', 'tone' => 'bg-amber-50 text-amber-600', 'judul' => 'Arsip Surat', 'desc' => 'Simpan, cari, dan kelola arsip digital.'],
                ];
            @endphp
            @foreach ($aksi as $a)
                <a href="#" title="Segera (per fase)"
                   class="flex items-start gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm transition hover:border-blue-200 hover:shadow">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $a['tone'] }}">
                        <x-nav-icon :name="$a['icon']" class="h-[18px] w-[18px]" />
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-gray-900">{{ $a['judul'] }}</span>
                        <span class="mt-0.5 block text-xs text-gray-500">{{ $a['desc'] }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Pengajuan Terbaru + Ringkasan Hari Ini --}}
    <section class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h2 class="font-semibold text-gray-900">Pengajuan Terbaru</h2>
                <span class="text-xs text-gray-400">5 data terakhir</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                        <tr class="border-b border-gray-100">
                            <th class="px-5 py-3 font-medium">Nama</th>
                            <th class="px-5 py-3 font-medium">Jenis Surat</th>
                            <th class="px-5 py-3 font-medium">Tanggal</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @php
                            $rows = [
                                ['nama' => 'Ahmad Fauzi', 'jenis' => 'Surat Domisili', 'tanggal' => '12-01-2026', 'status' => 'menunggu', 'label' => null, 'aksi' => 'verifikasi'],
                                ['nama' => 'Siti Aminah', 'jenis' => 'Surat Pengantar', 'tanggal' => '10-01-2026', 'status' => 'disetujui', 'label' => null, 'aksi' => 'detail'],
                                ['nama' => 'Rahmat Hidayat', 'jenis' => 'Surat Usaha', 'tanggal' => '08-01-2026', 'status' => 'perlu_perbaikan', 'label' => 'Perbaikan', 'aksi' => 'detail'],
                            ];
                        @endphp
                        @foreach ($rows as $r)
                            <tr>
                                <td class="px-5 py-4 font-medium text-gray-900">{{ $r['nama'] }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $r['jenis'] }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $r['tanggal'] }}</td>
                                <td class="px-5 py-4"><x-status-badge :status="$r['status']" :label="$r['label']" /></td>
                                <td class="px-5 py-4">
                                    @if ($r['aksi'] === 'verifikasi')
                                        <a href="#" class="inline-flex rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-500">Verifikasi</a>
                                    @else
                                        <a href="#" class="inline-flex rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Detail</a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
            <h2 class="font-semibold text-gray-900">Ringkasan Hari Ini</h2>
            <div class="mt-4 space-y-3">
                @php
                    $ringkasan = [
                        ['judul' => 'Pengajuan baru', 'isi' => '5 pengajuan masuk hari ini. Prioritaskan yang sudah lengkap berkas.'],
                        ['judul' => 'Target pelayanan', 'isi' => 'Pastikan setiap surat memiliki deadline agar masyarakat bisa memantau statusnya.'],
                        ['judul' => 'Catatan arsip', 'isi' => 'Setelah surat selesai dicetak/diunduh, simpan otomatis ke Arsip Digital.'],
                    ];
                @endphp
                @foreach ($ringkasan as $rk)
                    <div class="rounded-lg border border-gray-100 p-4">
                        <p class="text-sm font-semibold text-gray-900">{{ $rk['judul'] }}</p>
                        <p class="mt-1 text-sm text-gray-500">{{ $rk['isi'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
