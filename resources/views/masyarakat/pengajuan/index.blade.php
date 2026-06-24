@extends('layouts.app')

@section('title', 'Status Pengajuan · ' . config('app.name'))
@section('page-title', 'Status Pengajuan Surat')
@section('page-subtitle', 'Pantau progres verifikasi, deadline, dan catatan perbaikan')

@section('content')
    {{-- Filter --}}
    <form method="GET" class="mb-4 flex flex-wrap items-center gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari jenis surat"
               class="min-w-56 flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
        <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="menunggu_verifikasi" @selected(request('status') === 'menunggu_verifikasi')>Menunggu</option>
            <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
            <option value="perlu_perbaikan" @selected(request('status') === 'perlu_perbaikan')>Perlu Perbaikan</option>
        </select>
        <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">Cari</button>
        <a href="{{ route('pengajuan.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Reset</a>
        <a href="{{ route('pengajuan.create') }}" class="ml-auto rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">+ Ajukan Surat</a>
    </form>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Daftar --}}
        <div class="lg:col-span-2 overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-5 py-4"><h2 class="font-semibold text-gray-900">Daftar Pengajuan</h2></div>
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
                        @forelse ($items as $p)
                            <tr class="{{ $selected && $selected->id_pengajuan_surat === $p->id_pengajuan_surat ? 'bg-blue-50/50' : '' }}">
                                <td class="px-5 py-4 font-medium text-gray-900">{{ $p->jenisSurat->nama_surat ?? '—' }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $p->tanggal_pengajuan?->format('d-m-Y') }}</td>
                                <td class="px-5 py-4"><x-status-badge :status="$p->status" /></td>
                                <td class="px-5 py-4 text-gray-600">{{ $p->deadline?->format('d-m-Y') ?? '-' }}</td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('pengajuan.index', ['detail' => $p->id_pengajuan_surat]) }}"
                                       class="inline-flex rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-gray-400">Belum ada pengajuan. Klik "Ajukan Surat" untuk memulai.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($items->hasPages())
                <div class="border-t border-gray-100 px-5 py-3">{{ $items->links() }}</div>
            @endif
        </div>

        {{-- Detail --}}
        <aside class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
            @if ($selected)
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-gray-900">Detail Pengajuan</h2>
                    <x-status-badge :status="$selected->status" />
                </div>
                <dl class="mt-4 space-y-3 text-sm">
                    <div><dt class="text-gray-500">Jenis Surat</dt><dd class="font-medium text-gray-900">{{ $selected->jenisSurat->nama_surat ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Keperluan</dt><dd class="text-gray-700">{{ $selected->keperluan }}</dd></div>
                    <div><dt class="text-gray-500">Tanggal Pengajuan</dt><dd class="font-medium text-gray-900">{{ $selected->tanggal_pengajuan?->format('d-m-Y') }}</dd></div>
                    <div><dt class="text-gray-500">Deadline</dt><dd class="font-medium text-gray-900">{{ $selected->deadline?->format('d-m-Y') ?? '-' }}</dd></div>
                    <div><dt class="text-gray-500">Berkas Pendukung</dt><dd><a href="{{ route('pengajuan.berkas', $selected) }}" class="font-medium text-blue-600 hover:underline">Lihat berkas</a></dd></div>
                </dl>

                @if ($selected->status === 'perlu_perbaikan' && $selected->catatan_admin)
                    <div class="mt-4 rounded-lg bg-red-50 p-3">
                        <p class="text-xs font-semibold text-red-700">Catatan Admin</p>
                        <p class="mt-1 text-sm text-red-700">{{ $selected->catatan_admin }}</p>
                    </div>
                @endif

                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ route('pengajuan.berkas', $selected) }}" class="rounded-lg border border-gray-200 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Lihat Berkas</a>
                    @if ($selected->status === 'perlu_perbaikan')
                        <a href="{{ route('pengajuan.edit', $selected) }}" class="rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500">Perbaiki & Kirim Ulang</a>
                    @endif
                </div>

                <p class="mt-4 border-t border-gray-100 pt-3 text-xs text-gray-400">
                    @if ($selected->status === 'disetujui')
                        Surat sudah disetujui. Fitur unduh PDF tersedia pada tahap berikutnya (Fase 3).
                    @else
                        Pantau status di sini; admin akan memperbarui setelah verifikasi.
                    @endif
                </p>
            @else
                <p class="py-10 text-center text-sm text-gray-400">Belum ada pengajuan untuk ditampilkan.</p>
            @endif
        </aside>
    </div>
@endsection
