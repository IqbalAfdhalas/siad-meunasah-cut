@extends('layouts.app')

@section('title', 'Buat Pengaduan · ' . config('app.name'))
@section('page-title', 'Form Pengaduan')
@section('page-subtitle', 'Sampaikan keluhan disertai bukti foto agar dapat ditindaklanjuti sekretaris desa')

@section('content')
    @php
        $input = 'mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500';
        $ro = 'mt-1 block w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-500';
    @endphp

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pengaduan.store') }}" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-3">
        @csrf

        {{-- Form utama --}}
        <div class="lg:col-span-2 rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
            <h2 class="mb-4 font-semibold text-gray-900">Data Pengaduan</h2>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700">NIK</label>
                    <input type="text" value="{{ auth()->user()->nik }}" class="{{ $ro }}" disabled>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" value="{{ auth()->user()->nama }}" class="{{ $ro }}" disabled>
                </div>
            </div>

            <div class="mt-4">
                <label for="judul" class="block text-sm font-medium text-gray-700">Judul Pengaduan</label>
                <input id="judul" name="judul" type="text" required value="{{ old('judul') }}"
                       placeholder="Contoh: Jalan rusak di Dusun A" class="{{ $input }}">
            </div>

            <div class="mt-4">
                <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="4" required
                          placeholder="Jelaskan keluhan Anda selengkap mungkin (lokasi, waktu, dampak)" class="{{ $input }}">{{ old('keterangan') }}</textarea>
            </div>

            <div class="mt-4">
                <label for="file_foto" class="block text-sm font-medium text-gray-700">Foto Bukti</label>
                <input id="file_foto" name="file_foto[]" type="file" required multiple accept=".jpg,.jpeg,.png"
                       class="mt-1 block w-full rounded-lg border border-dashed border-gray-300 px-3 py-3 text-sm text-gray-600 file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
                <p class="mt-1 text-xs text-gray-400">Format JPG/PNG, maks 2 MB per foto. Minimal 1, maksimal 5 foto.</p>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3">
                <a href="{{ route('pengaduan.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">Kirim Pengaduan</button>
            </div>
        </div>

        {{-- Panduan --}}
        <aside class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-gray-900">Panduan Pengaduan</h2>
            <ol class="mt-4 space-y-4">
                @foreach (['Tulis judul singkat & jelas yang mewakili keluhan.', 'Uraikan keterangan: lokasi, waktu kejadian, dan dampaknya.', 'Lampirkan minimal satu foto bukti yang jelas.', 'Kirim — admin desa akan menindaklanjuti & memperbarui status.'] as $i => $step)
                    <li class="flex gap-3">
                        <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-50 text-xs font-bold text-blue-700">{{ $i + 1 }}</span>
                        <span class="text-sm text-gray-600">{{ $step }}</span>
                    </li>
                @endforeach
            </ol>
            <div class="mt-5 rounded-lg bg-gray-50 p-3 text-xs text-gray-500">
                <p class="font-semibold text-gray-700">Status setelah kirim</p>
                <p class="mt-1">Pengaduan akan berstatus <span class="font-medium text-blue-600">Dikirim</span>, lalu <span class="font-medium text-cyan-600">Diproses</span> dan <span class="font-medium text-emerald-600">Selesai</span> seiring tindak lanjut admin.</p>
            </div>
        </aside>
    </form>
@endsection
