@extends('layouts.app')

@section('title', 'Pengaduan Masuk · ' . config('app.name'))
@section('page-title', 'Daftar Pengaduan')
@section('page-subtitle', 'Tinjau pengaduan masyarakat beserta bukti, lalu perbarui statusnya')

@section('content')
    <form method="GET" class="mb-4 flex flex-wrap items-center gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama / NIK / judul"
               class="min-w-56 flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
        <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="dikirim" @selected(request('status') === 'dikirim')>Dikirim</option>
            <option value="diproses" @selected(request('status') === 'diproses')>Diproses</option>
            <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
        </select>
        <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">Cari</button>
        <a href="{{ route('admin.pengaduan.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Reset</a>
    </form>

    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <h2 class="font-semibold text-gray-900">Pengaduan Terbaru</h2>
            <span class="text-xs text-gray-400">Total: {{ $items->total() }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                    <tr class="border-b border-gray-100">
                        <th class="px-5 py-3 font-medium">Pengirim / NIK</th>
                        <th class="px-5 py-3 font-medium">Judul</th>
                        <th class="px-5 py-3 font-medium">Tanggal</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Foto</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($items as $p)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-900">{{ $p->user->nama ?? '—' }}</div>
                                <div class="text-xs text-gray-500">NIK: {{ $p->user->nik ?? '—' }}</div>
                            </td>
                            <td class="px-5 py-4 text-gray-700">{{ $p->judul }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ $p->tanggal_pengaduan?->format('d-m-Y') }}</td>
                            <td class="px-5 py-4"><x-status-badge :status="$p->status" /></td>
                            <td class="px-5 py-4 text-gray-600">{{ $p->lampiran_count }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.pengaduan.show', $p) }}"
                                   class="inline-flex rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-500">Tindak Lanjut</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-gray-400">Tidak ada pengaduan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($items->hasPages())
            <div class="border-t border-gray-100 px-5 py-3">{{ $items->links() }}</div>
        @endif
    </div>
@endsection
