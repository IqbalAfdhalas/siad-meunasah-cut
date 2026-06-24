@extends('layouts.app')

@section('title', 'Pengaduan · ' . config('app.name'))
@section('page-title', 'Pengaduan Saya')
@section('page-subtitle', 'Sampaikan keluhan dengan bukti foto & pantau tindak lanjutnya')

@section('content')
    {{-- Filter --}}
    <form method="GET" class="mb-4 flex flex-wrap items-center gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari judul pengaduan"
               class="min-w-56 flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
        <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="dikirim" @selected(request('status') === 'dikirim')>Dikirim</option>
            <option value="diproses" @selected(request('status') === 'diproses')>Diproses</option>
            <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
        </select>
        <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">Cari</button>
        <a href="{{ route('pengaduan.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Reset</a>
        <a href="{{ route('pengaduan.create') }}" class="ml-auto rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">+ Buat Pengaduan</a>
    </form>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Daftar --}}
        <div class="lg:col-span-2 overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-5 py-4"><h2 class="font-semibold text-gray-900">Daftar Pengaduan</h2></div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                        <tr class="border-b border-gray-100">
                            <th class="px-5 py-3 font-medium">Judul</th>
                            <th class="px-5 py-3 font-medium">Tanggal</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 font-medium">Foto</th>
                            <th class="px-5 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($items as $p)
                            <tr class="{{ $selected && $selected->id_pengaduan === $p->id_pengaduan ? 'bg-blue-50/50' : '' }}">
                                <td class="px-5 py-4 font-medium text-gray-900">{{ $p->judul }}</td>
                                <td class="px-5 py-4 text-gray-600">{{ $p->tanggal_pengaduan?->format('d-m-Y') }}</td>
                                <td class="px-5 py-4"><x-status-badge :status="$p->status" /></td>
                                <td class="px-5 py-4 text-gray-600">{{ $p->lampiran_count }} foto</td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('pengaduan.index', ['detail' => $p->id_pengaduan]) }}"
                                       class="inline-flex rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-gray-400">Belum ada pengaduan. Klik "Buat Pengaduan" untuk memulai.</td></tr>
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
                    <h2 class="font-semibold text-gray-900">Detail Pengaduan</h2>
                    <x-status-badge :status="$selected->status" />
                </div>
                <dl class="mt-4 space-y-3 text-sm">
                    <div><dt class="text-gray-500">Judul</dt><dd class="font-medium text-gray-900">{{ $selected->judul }}</dd></div>
                    <div><dt class="text-gray-500">Keterangan</dt><dd class="text-gray-700">{{ $selected->keterangan }}</dd></div>
                    <div><dt class="text-gray-500">Tanggal</dt><dd class="font-medium text-gray-900">{{ $selected->tanggal_pengaduan?->format('d-m-Y H:i') }}</dd></div>
                </dl>

                @if ($selected->lampiran->isNotEmpty())
                    <div class="mt-4">
                        <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-500">Foto Bukti</p>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach ($selected->lampiran as $lmp)
                                <a href="{{ route('pengaduan.lampiran', [$selected, $lmp]) }}" target="_blank" class="block">
                                    <img src="{{ route('pengaduan.lampiran', [$selected, $lmp]) }}" alt="Foto bukti" class="h-20 w-full rounded-lg border border-gray-100 object-cover">
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="mt-5">
                    <a href="{{ route('pengaduan.show', $selected) }}" class="inline-flex rounded-lg border border-gray-200 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Lihat Detail Lengkap</a>
                </div>

                <p class="mt-4 border-t border-gray-100 pt-3 text-xs text-gray-400">
                    @if ($selected->status === 'selesai')
                        Pengaduan sudah ditindaklanjuti & selesai.
                    @elseif ($selected->status === 'diproses')
                        Pengaduan sedang diproses oleh admin desa.
                    @else
                        Pengaduan terkirim. Admin desa akan menindaklanjuti.
                    @endif
                </p>
            @else
                <p class="py-10 text-center text-sm text-gray-400">Belum ada pengaduan untuk ditampilkan.</p>
            @endif
        </aside>
    </div>
@endsection
