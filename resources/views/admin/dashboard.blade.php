@extends('layouts.app')

@section('title', 'Dashboard Admin · ' . config('app.name'))
@section('page-title', 'Dashboard Admin')
@section('page-subtitle', 'Kelola pengajuan surat, verifikasi, deadline, dan arsip dokumen desa.')

@section('content')
    {{-- Statistik (data nyata, FR-17) --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Pengajuan Menunggu" :value="$stats['menunggu']" />
        <x-stat-card label="Pengaduan Belum Selesai" :value="$stats['pengaduan']" />
        <x-stat-card label="Total Arsip" :value="$stats['arsip']" />
        <x-stat-card label="Total Pengguna" :value="$stats['pengguna']" />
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
                    ['icon' => 'inbox', 'tone' => 'bg-blue-50 text-blue-600', 'judul' => 'Pengajuan Masuk', 'desc' => 'Lihat permohonan terbaru dari masyarakat.', 'url' => route('admin.pengajuan.index')],
                    ['icon' => 'chat', 'tone' => 'bg-emerald-50 text-emerald-600', 'judul' => 'Pengaduan Masuk', 'desc' => 'Tinjau pengaduan & perbarui statusnya.', 'url' => route('admin.pengaduan.index')],
                    ['icon' => 'archive', 'tone' => 'bg-amber-50 text-amber-600', 'judul' => 'Arsip Surat', 'desc' => 'Simpan, cari, dan kelola arsip digital.', 'url' => route('admin.arsip.index')],
                    ['icon' => 'info', 'tone' => 'bg-rose-50 text-rose-600', 'judul' => 'Informasi Desa', 'desc' => 'Kelola berita, pengumuman, dan kegiatan.', 'url' => route('admin.informasi.index')],
                ];
            @endphp
            @foreach ($aksi as $a)
                <a href="{{ $a['url'] }}"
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

    {{-- Pengajuan Terbaru (data nyata) --}}
    <section class="mt-8">
        <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                <h2 class="font-semibold text-gray-900">Pengajuan Terbaru</h2>
                <a href="{{ route('admin.pengajuan.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                        <tr class="border-b border-gray-100">
                            <th class="px-5 py-3 font-medium">Nama</th>
                            <th class="px-5 py-3 font-medium">Jenis Surat</th>
                            <th class="px-5 py-3 font-medium">Tanggal</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($terbaru as $p)
                            <tr>
                                <td class="px-5 py-4 font-medium text-gray-900">{{ $p->user->nama ?? '—' }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $p->jenisSurat->nama_surat ?? '—' }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $p->tanggal_pengajuan?->format('d-m-Y') }}</td>
                                <td class="px-5 py-4"><x-status-badge :status="$p->status" /></td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('admin.pengajuan.show', $p) }}" class="inline-flex rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-500">
                                        {{ $p->status === 'menunggu_verifikasi' ? 'Verifikasi' : 'Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-gray-400">Belum ada pengajuan masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
