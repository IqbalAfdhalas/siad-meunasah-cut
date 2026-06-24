@extends('layouts.app')

@section('title', 'Pendaftar Kegiatan · ' . config('app.name'))
@section('page-title', 'Pendaftar Kegiatan')
@section('page-subtitle', $informasi->judul)

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.informasi.index') }}" class="text-sm font-medium text-blue-600 hover:underline">← Kembali ke Kelola Informasi</a>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <h2 class="font-semibold text-gray-900">Daftar Pendaftar</h2>
            <span class="text-xs text-gray-400">Total: {{ $informasi->pendaftaran->count() }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                    <tr class="border-b border-gray-100">
                        <th class="px-5 py-3 font-medium">Nama</th>
                        <th class="px-5 py-3 font-medium">NIK</th>
                        <th class="px-5 py-3 font-medium">No. HP</th>
                        <th class="px-5 py-3 font-medium">Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($informasi->pendaftaran as $d)
                        <tr>
                            <td class="px-5 py-4 font-medium text-gray-900">{{ $d->user?->nama ?? '—' }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ $d->user?->nik ?? '—' }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ $d->user?->no_hp ?? '—' }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ $d->tanggal_daftar?->format('d-m-Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-sm text-gray-400">Belum ada pendaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
