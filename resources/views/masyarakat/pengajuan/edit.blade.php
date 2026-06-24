@extends('layouts.app')

@section('title', 'Perbaiki Pengajuan · ' . config('app.name'))
@section('page-title', 'Perbaiki Pengajuan')
@section('page-subtitle', 'Perbaiki sesuai catatan admin, lalu kirim ulang')

@section('content')
    @php
        $input = 'mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500';
    @endphp

    <div class="max-w-2xl space-y-4">
        @if ($pengajuan->catatan_admin)
            <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                <p class="text-sm font-semibold text-red-700">Catatan Admin</p>
                <p class="mt-1 text-sm text-red-700">{{ $pengajuan->catatan_admin }}</p>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('pengajuan.update', $pengajuan) }}" enctype="multipart/form-data"
              class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="id_jenis_surat" class="block text-sm font-medium text-gray-700">Jenis Surat</label>
                <select id="id_jenis_surat" name="id_jenis_surat" required class="{{ $input }}">
                    @foreach ($jenis as $j)
                        <option value="{{ $j->id_jenis_surat }}" @selected(old('id_jenis_surat', $pengajuan->id_jenis_surat) == $j->id_jenis_surat)>{{ $j->nama_surat }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="keperluan" class="block text-sm font-medium text-gray-700">Keperluan</label>
                <input id="keperluan" name="keperluan" type="text" required value="{{ old('keperluan', $pengajuan->keperluan) }}" class="{{ $input }}">
            </div>

            <div>
                <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan Tambahan <span class="text-gray-400">(opsional)</span></label>
                <textarea id="keterangan" name="keterangan" rows="3" class="{{ $input }}">{{ old('keterangan', $pengajuan->keterangan) }}</textarea>
            </div>

            <div>
                <label for="file_pendukung" class="block text-sm font-medium text-gray-700">Ganti Berkas Pendukung <span class="text-gray-400">(kosongkan bila tidak diubah)</span></label>
                <input id="file_pendukung" name="file_pendukung" type="file" accept=".pdf,.jpg,.jpeg,.png"
                       class="mt-1 block w-full rounded-lg border border-dashed border-gray-300 px-3 py-3 text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
                <p class="mt-1 text-xs text-gray-400">Berkas saat ini akan dipertahankan jika tidak diunggah ulang. Format: PDF/JPG/PNG, maks 5 MB.</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('pengajuan.index', ['detail' => $pengajuan->id_pengajuan_surat]) }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">Kirim Ulang</button>
            </div>
        </form>
    </div>
@endsection
