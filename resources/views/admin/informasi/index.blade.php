@extends('layouts.app')

@section('title', 'Kelola Informasi · ' . config('app.name'))
@section('page-title', 'Kelola Informasi Desa')
@section('page-subtitle', 'Publikasikan berita, pengumuman, kegiatan, dan dokumentasi desa')

@section('content')
    <form method="GET" class="mb-4 flex flex-wrap items-center gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
        <select name="kategori" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <option value="">Semua Kategori</option>
            @foreach (['berita', 'pengumuman', 'kegiatan', 'dokumentasi'] as $k)
                <option value="{{ $k }}" @selected(request('kategori') === $k)>{{ ucfirst($k) }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="terbit" @selected(request('status') === 'terbit')>Terbit</option>
            <option value="draf" @selected(request('status') === 'draf')>Draf</option>
        </select>
        <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">Filter</button>
        <a href="{{ route('admin.informasi.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Reset</a>
        <a href="{{ route('admin.informasi.create') }}" class="ml-auto rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">+ Tambah Informasi</a>
    </form>

    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                    <tr class="border-b border-gray-100">
                        <th class="px-5 py-3 font-medium">Judul</th>
                        <th class="px-5 py-3 font-medium">Kategori</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Tanggal</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($items as $i)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-900">{{ $i->judul }}</div>
                                @if ($i->kategori === 'kegiatan')
                                    <div class="text-xs text-gray-400">Pendaftaran: {{ $i->pendaftaran_dibuka ? 'dibuka' : 'ditutup' }} · {{ $i->pendaftaran_count }} pendaftar</div>
                                @endif
                            </td>
                            <td class="px-5 py-4 capitalize text-gray-600">{{ $i->kategori }}</td>
                            <td class="px-5 py-4">
                                @if ($i->status === 'terbit')
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">Terbit</span>
                                @else
                                    <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-600 ring-1 ring-inset ring-gray-500/20">Draf</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-gray-600">{{ $i->tanggal_publikasi?->format('d-m-Y') }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    @if ($i->kategori === 'kegiatan')
                                        <a href="{{ route('admin.informasi.pendaftar', $i) }}" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-semibold text-blue-600 hover:bg-blue-50">Pendaftar</a>
                                    @endif
                                    <a href="{{ route('admin.informasi.edit', $i) }}" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Edit</a>
                                    <form method="POST" action="{{ route('admin.informasi.destroy', $i) }}" onsubmit="return confirm('Hapus informasi ini?')">
                                        @csrf @method('DELETE')
                                        <button class="rounded-lg border border-red-200 px-2.5 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-sm text-gray-400">Belum ada informasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($items->hasPages())<div class="border-t border-gray-100 px-5 py-3">{{ $items->links() }}</div>@endif
    </div>
@endsection
