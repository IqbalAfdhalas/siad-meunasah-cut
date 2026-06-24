@extends('layouts.app')

@section('title', 'Arsip Surat · ' . config('app.name'))
@section('page-title', 'Arsip Surat Digital')
@section('page-subtitle', 'Kelola surat yang sudah selesai: cari, generate/unggah PDF, dan unduh')

@section('content')
    <form method="GET" class="mb-4 flex flex-wrap items-center gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nomor surat / nama / jenis"
               class="min-w-56 flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
        <input type="number" name="tahun" value="{{ request('tahun') }}" placeholder="Tahun" min="2000" max="2100"
               class="w-28 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
        <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">Cari</button>
        <a href="{{ route('admin.arsip.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Reset</a>
        <a href="{{ route('admin.arsip.create') }}" class="ml-auto rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">+ Arsip Manual</a>
    </form>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Daftar arsip --}}
        <div class="lg:col-span-2 overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
            <div class="border-b border-gray-100 px-5 py-4"><h2 class="font-semibold text-gray-900">Daftar Arsip</h2></div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                        <tr class="border-b border-gray-100">
                            <th class="px-5 py-3 font-medium">Nomor Surat</th>
                            <th class="px-5 py-3 font-medium">Jenis / Pemohon</th>
                            <th class="px-5 py-3 font-medium">Tanggal</th>
                            <th class="px-5 py-3 font-medium">File</th>
                            <th class="px-5 py-3 font-medium text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($items as $a)
                            <tr class="{{ $selected && $selected->id_arsip === $a->id_arsip ? 'bg-blue-50/50' : '' }}">
                                <td class="px-5 py-4 font-medium text-gray-900">{{ $a->nomor_surat }}</td>
                                <td class="px-5 py-4 text-gray-600">
                                    {{ $a->pengajuan?->jenisSurat?->nama_surat ?? '—' }}
                                    <div class="text-xs text-gray-400">{{ $a->pengajuan?->user?->nama ?? 'Arsip manual' }}</div>
                                </td>
                                <td class="px-5 py-4 text-gray-600">{{ $a->tanggal_surat?->format('d-m-Y') }}</td>
                                <td class="px-5 py-4">
                                    @if ($a->file_surat)
                                        <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">PDF</span>
                                    @else
                                        <span class="text-xs text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('admin.arsip.index', ['detail' => $a->id_arsip]) }}" class="inline-flex rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-gray-400">Belum ada arsip surat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($items->hasPages())<div class="border-t border-gray-100 px-5 py-3">{{ $items->links() }}</div>@endif
        </div>

        {{-- Detail arsip --}}
        <aside class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
            @if ($selected)
                <h2 class="font-semibold text-gray-900">Detail Arsip</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div><dt class="text-gray-500">Nomor Surat</dt><dd class="font-medium text-gray-900">{{ $selected->nomor_surat }}</dd></div>
                    <div><dt class="text-gray-500">Jenis Surat</dt><dd class="font-medium text-gray-900">{{ $selected->pengajuan?->jenisSurat?->nama_surat ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Nama Pemohon</dt><dd class="font-medium text-gray-900">{{ $selected->pengajuan?->user?->nama ?? 'Arsip manual' }}</dd></div>
                    <div><dt class="text-gray-500">Tanggal Surat</dt><dd class="font-medium text-gray-900">{{ $selected->tanggal_surat?->format('d-m-Y') }}</dd></div>
                    <div><dt class="text-gray-500">Berkas PDF</dt><dd class="font-medium {{ $selected->file_surat ? 'text-emerald-600' : 'text-gray-400' }}">{{ $selected->file_surat ? 'Tersedia' : 'Belum ada' }}</dd></div>
                </dl>

                <div class="mt-5 space-y-2">
                    {{-- Generate dari template --}}
                    <form method="POST" action="{{ route('admin.arsip.generate', $selected) }}">
                        @csrf @method('PUT')
                        <button type="submit" @disabled(! $selected->pengajuan)
                                class="w-full rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 disabled:cursor-not-allowed disabled:opacity-50">
                            {{ $selected->file_surat ? 'Generate Ulang dari Template' : 'Generate PDF dari Template' }}
                        </button>
                    </form>
                    @unless ($selected->pengajuan)
                        <p class="text-xs text-gray-400">Arsip manual: gunakan Unggah file (template butuh data pemohon).</p>
                    @endunless

                    {{-- Unggah file final --}}
                    <form method="POST" action="{{ route('admin.arsip.upload', $selected) }}" enctype="multipart/form-data" class="space-y-2">
                        @csrf
                        <input type="file" name="file_surat" required accept=".pdf"
                               class="block w-full rounded-lg border border-dashed border-gray-300 px-3 py-2 text-xs text-gray-600 file:mr-2 file:rounded file:border-0 file:bg-blue-50 file:px-2 file:py-1 file:text-xs file:font-semibold file:text-blue-700">
                        <button type="submit" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Unggah File Final (PDF)</button>
                    </form>

                    @if ($selected->file_surat)
                        <a href="{{ route('admin.arsip.download', $selected) }}" class="block w-full rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-center text-sm font-semibold text-emerald-700 hover:bg-emerald-100">Unduh / Preview PDF</a>
                    @endif

                    <div class="flex gap-2 pt-1">
                        <a href="{{ route('admin.arsip.edit', $selected) }}" class="flex-1 rounded-lg border border-gray-200 px-3 py-2 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">Edit</a>
                        <form method="POST" action="{{ route('admin.arsip.destroy', $selected) }}" class="flex-1" onsubmit="return confirm('Hapus arsip {{ $selected->nomor_surat }}?')">
                            @csrf @method('DELETE')
                            <button class="w-full rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">Hapus</button>
                        </form>
                    </div>
                </div>
            @else
                <p class="py-10 text-center text-sm text-gray-400">Pilih arsip untuk melihat detail.</p>
            @endif
        </aside>
    </div>
@endsection
