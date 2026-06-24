@extends('layouts.app')

@section('title', 'Unduh Surat · ' . config('app.name'))
@section('page-title', 'Surat Selesai & Siap Diunduh')
@section('page-subtitle', 'Unduh surat yang sudah disetujui dalam format PDF')

@section('content')
    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
        <div class="border-b border-gray-100 px-5 py-4"><h2 class="font-semibold text-gray-900">Daftar Surat Disetujui</h2></div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                    <tr class="border-b border-gray-100">
                        <th class="px-5 py-3 font-medium">Nomor Surat</th>
                        <th class="px-5 py-3 font-medium">Jenis Surat</th>
                        <th class="px-5 py-3 font-medium">Tanggal</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($items as $p)
                        <tr>
                            <td class="px-5 py-4 font-medium text-gray-900">{{ $p->arsip?->nomor_surat ?? '—' }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ $p->jenisSurat?->nama_surat ?? '—' }}</td>
                            <td class="px-5 py-4 text-gray-600">{{ $p->arsip?->tanggal_surat?->format('d-m-Y') ?? $p->tanggal_pengajuan?->format('d-m-Y') }}</td>
                            <td class="px-5 py-4 text-right">
                                @if ($p->arsip && $p->arsip->file_surat)
                                    <a href="{{ route('unduh.download', $p->arsip) }}" class="inline-flex rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-500">Download PDF</a>
                                @else
                                    <span class="text-xs text-gray-400">Surat sedang disiapkan admin</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-sm text-gray-400">Belum ada surat yang disetujui.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($items->hasPages())<div class="border-t border-gray-100 px-5 py-3">{{ $items->links() }}</div>@endif
    </div>
@endsection
