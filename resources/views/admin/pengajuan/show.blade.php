@extends('layouts.app')

@section('title', 'Verifikasi Pengajuan · ' . config('app.name'))
@section('page-title', 'Verifikasi & Pengajuan Surat')
@section('page-subtitle', 'Periksa data & berkas, tentukan deadline, lalu setujui atau minta perbaikan')

@section('content')
    @php
        $input = 'mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500';
    @endphp

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Detail pemohon & berkas --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-semibold text-gray-900">Detail Pemohon & Pengajuan</h2>
                    <x-status-badge :status="$pengajuan->status" />
                </div>
                <dl class="grid gap-4 sm:grid-cols-2 text-sm">
                    <div><dt class="text-gray-500">Nama</dt><dd class="font-medium text-gray-900">{{ $pengajuan->user->nama ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">NIK</dt><dd class="font-medium text-gray-900">{{ $pengajuan->user->nik ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Jenis Surat</dt><dd class="font-medium text-gray-900">{{ $pengajuan->jenisSurat->nama_surat ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Tanggal Pengajuan</dt><dd class="font-medium text-gray-900">{{ $pengajuan->tanggal_pengajuan?->format('d-m-Y') }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-gray-500">Keperluan</dt><dd class="text-gray-700">{{ $pengajuan->keperluan }}</dd></div>
                    @if ($pengajuan->keterangan)
                        <div class="sm:col-span-2"><dt class="text-gray-500">Keterangan</dt><dd class="text-gray-700">{{ $pengajuan->keterangan }}</dd></div>
                    @endif
                </dl>
            </div>

            <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="mb-3 font-semibold text-gray-900">Berkas Pendukung</h2>
                @if ($pengajuan->file_pendukung)
                    <div class="flex items-center justify-between rounded-lg border border-gray-100 px-4 py-3">
                        <span class="text-sm text-gray-700">{{ basename($pengajuan->file_pendukung) }}</span>
                        <a href="{{ route('admin.pengajuan.berkas', $pengajuan) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-blue-600 hover:bg-blue-50">Lihat / Unduh</a>
                    </div>
                @else
                    <p class="text-sm text-gray-400">Tidak ada berkas.</p>
                @endif
                <p class="mt-3 text-xs text-gray-400">Jika berkas tidak lengkap/kurang jelas, gunakan opsi <strong>Minta Perbaikan</strong> dan tuliskan catatan agar warga dapat memperbaiki.</p>
            </div>

            @if ($pengajuan->status === 'disetujui' && $pengajuan->arsip)
                <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-4 text-sm text-emerald-800">
                    Sudah disetujui — Arsip: <strong>{{ $pengajuan->arsip->nomor_surat }}</strong> ({{ $pengajuan->arsip->tanggal_surat?->format('d-m-Y') }}). Generate PDF surat tersedia pada Fase 3.
                </div>
            @endif
        </div>

        {{-- Keputusan admin --}}
        <aside class="space-y-6">
            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-gray-900">Keputusan Admin</h2>

                {{-- Setujui --}}
                <form method="POST" action="{{ route('admin.pengajuan.setujui', $pengajuan) }}" class="mt-4 space-y-3">
                    @csrf @method('PUT')
                    <div>
                        <label for="deadline" class="block text-sm font-medium text-gray-700">Deadline Penyelesaian</label>
                        <input id="deadline" name="deadline" type="date" required value="{{ old('deadline', $pengajuan->deadline?->format('Y-m-d')) }}" class="{{ $input }}">
                    </div>
                    <div>
                        <label for="nomor_surat" class="block text-sm font-medium text-gray-700">Nomor Surat</label>
                        <input id="nomor_surat" name="nomor_surat" type="text" required value="{{ old('nomor_surat', $nomorSaran) }}" class="{{ $input }}">
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">Setujui</button>
                </form>

                <div class="my-4 border-t border-gray-100"></div>

                {{-- Minta perbaikan --}}
                <form method="POST" action="{{ route('admin.pengajuan.perbaikan', $pengajuan) }}" class="space-y-3">
                    @csrf @method('PUT')
                    <div>
                        <label for="catatan_admin" class="block text-sm font-medium text-gray-700">Catatan Admin</label>
                        <textarea id="catatan_admin" name="catatan_admin" rows="3" placeholder="Contoh: Mohon unggah ulang KTP karena kurang jelas." class="{{ $input }}">{{ old('catatan_admin', $pengajuan->catatan_admin) }}</textarea>
                    </div>
                    <button type="submit" class="w-full rounded-lg border border-amber-300 bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-700 hover:bg-amber-100">Minta Perbaikan</button>
                </form>
            </div>

            <a href="{{ route('admin.pengajuan.index') }}" class="inline-flex rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">← Kembali</a>
        </aside>
    </div>
@endsection
