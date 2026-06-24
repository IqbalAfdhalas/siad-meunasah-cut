@extends('layouts.app')

@section('title', 'Dashboard Masyarakat · ' . config('app.name'))
@section('page-title', 'Dashboard Masyarakat')
@section('page-subtitle', 'Ringkasan pengajuan surat & arsip administrasi')

@section('content')
    {{-- Statistik (data nyata) --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <x-stat-card label="Total Pengajuan" :value="$stats['total']" />
        <x-stat-card label="Menunggu Verifikasi" :value="$stats['menunggu']" />
        <x-stat-card label="Surat Disetujui" :value="$stats['selesai']" />
    </div>

    {{-- Layanan Cepat --}}
    <section class="mt-8">
        <h2 class="mb-3 font-semibold text-gray-900">Layanan Cepat</h2>
        <div class="grid gap-4 md:grid-cols-3">
            @php
                $layanan = [
                    ['chip' => 'Ajukan', 'icon' => 'arrow-ur', 'judul' => 'Ajukan Surat', 'desc' => 'Isi formulir, upload berkas, kirim permohonan.', 'aksi' => 'Mulai', 'url' => route('pengajuan.create'), 'primary' => true],
                    ['chip' => 'Status', 'icon' => 'clock', 'judul' => 'Status Pengajuan', 'desc' => 'Lihat progres, deadline, dan catatan perbaikan.', 'aksi' => 'Lihat', 'url' => route('pengajuan.index'), 'primary' => false],
                    ['chip' => 'Unduh', 'icon' => 'download', 'judul' => 'Unduh Surat', 'desc' => 'Unduh surat yang sudah disetujui dalam PDF.', 'aksi' => 'Unduh', 'url' => route('unduh.index'), 'primary' => false],
                ];
            @endphp
            @foreach ($layanan as $l)
                <div class="flex flex-col rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                    <span class="inline-flex w-max items-center gap-1.5 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                        <x-nav-icon :name="$l['icon']" class="h-3.5 w-3.5" />
                        {{ $l['chip'] }}
                    </span>
                    <h3 class="mt-3 font-semibold text-gray-900">{{ $l['judul'] }}</h3>
                    <p class="mt-1 flex-1 text-sm text-gray-500">{{ $l['desc'] }}</p>
                    <a href="{{ $l['url'] }}"
                       class="mt-4 inline-flex w-max rounded-lg px-4 py-2 text-sm font-semibold transition
                              {{ $l['primary']
                                  ? 'bg-blue-600 text-white hover:bg-blue-500'
                                  : 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50' }}">
                        {{ $l['aksi'] }}
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Pengajuan Terbaru (data nyata) --}}
    <section class="mt-8">
        <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h2 class="font-semibold text-gray-900">Pengajuan Terbaru</h2>
                <a href="{{ route('pengajuan.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                        <tr class="border-b border-gray-100">
                            <th class="px-5 py-3 font-medium">Jenis Surat</th>
                            <th class="px-5 py-3 font-medium">Tanggal</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 font-medium">Deadline</th>
                            <th class="px-5 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($terbaru as $p)
                            <tr>
                                <td class="px-5 py-4 font-medium text-gray-900">{{ $p->jenisSurat->nama_surat ?? '—' }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $p->tanggal_pengajuan?->format('d-m-Y') }}</td>
                                <td class="px-5 py-4"><x-status-badge :status="$p->status" /></td>
                                <td class="px-5 py-4 text-gray-600">{{ $p->deadline?->format('d-m-Y') ?? '-' }}</td>
                                <td class="px-5 py-4 text-right">
                                    @if ($p->status === 'disetujui')
                                        <a href="{{ route('unduh.index') }}" class="inline-flex rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-500">Unduh</a>
                                    @elseif ($p->status === 'perlu_perbaikan')
                                        <a href="{{ route('pengajuan.edit', $p) }}" class="inline-flex rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Perbaiki</a>
                                    @else
                                        <a href="{{ route('pengajuan.index', ['detail' => $p->id_pengajuan_surat]) }}" class="inline-flex rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Detail</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-gray-400">Belum ada pengajuan. Klik "Ajukan Surat" untuk memulai.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
