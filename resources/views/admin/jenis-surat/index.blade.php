@extends('layouts.app')

@section('title', 'Jenis Surat · ' . config('app.name'))
@section('page-title', 'Jenis Surat')
@section('page-subtitle', 'Kelola daftar jenis surat yang dapat diajukan warga')

@section('content')
    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <h2 class="font-semibold text-gray-900">Daftar Jenis Surat</h2>
            <a href="{{ route('admin.jenis-surat.create') }}"
               class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500">
                + Tambah Jenis Surat
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                    <tr class="border-b border-gray-100">
                        <th class="px-5 py-3 font-medium">Nama Surat</th>
                        <th class="px-5 py-3 font-medium">Keterangan / Persyaratan</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-5 py-4 font-medium text-gray-900">{{ $item->nama_surat }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ $item->keterangan ?: '—' }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.jenis-surat.edit', $item) }}"
                                       class="inline-flex rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Edit</a>
                                    <form method="POST" action="{{ route('admin.jenis-surat.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus jenis surat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-10 text-center text-sm text-gray-400">Belum ada jenis surat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="border-t border-gray-100 px-5 py-3">{{ $items->links() }}</div>
        @endif
    </div>
@endsection
