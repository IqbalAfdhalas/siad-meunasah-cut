@extends('layouts.app')

@php $editing = $informasi->exists; @endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Informasi · ' . config('app.name'))
@section('page-title', ($editing ? 'Edit' : 'Tambah') . ' Informasi Desa')
@section('page-subtitle', 'Lengkapi konten lalu Simpan Draf atau Publish')

@section('content')
    @php
        $input = 'mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500';
    @endphp

    <div class="max-w-3xl rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-1">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ $editing ? route('admin.informasi.update', $informasi) : route('admin.informasi.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div>
                <label for="judul" class="block text-sm font-medium text-gray-700">Judul</label>
                <input id="judul" name="judul" type="text" required value="{{ old('judul', $informasi->judul) }}" class="{{ $input }}">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="kategori" class="block text-sm font-medium text-gray-700">Kategori</label>
                    <select id="kategori" name="kategori" class="{{ $input }}">
                        @foreach (['berita' => 'Berita', 'pengumuman' => 'Pengumuman', 'kegiatan' => 'Kegiatan', 'dokumentasi' => 'Dokumentasi'] as $k => $lbl)
                            <option value="{{ $k }}" @selected(old('kategori', $informasi->kategori) === $k)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="tanggal_publikasi" class="block text-sm font-medium text-gray-700">Tanggal Publikasi</label>
                    <input id="tanggal_publikasi" name="tanggal_publikasi" type="date" required value="{{ old('tanggal_publikasi', optional($informasi->tanggal_publikasi)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="{{ $input }}">
                </div>
            </div>

            <div>
                <label for="isi" class="block text-sm font-medium text-gray-700">Isi</label>
                <textarea id="isi" name="isi" rows="8" required class="{{ $input }}">{{ old('isi', $informasi->isi) }}</textarea>
            </div>

            <div>
                <label for="gambar" class="block text-sm font-medium text-gray-700">Gambar Cover <span class="text-gray-400">(opsional, maks 2 MB)</span></label>
                @if ($editing && $informasi->gambar)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($informasi->gambar) }}" alt="cover" class="mt-2 h-28 rounded-lg object-cover">
                @endif
                <input id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,.webp"
                       class="mt-1 block w-full rounded-lg border border-dashed border-gray-300 px-3 py-2 text-sm text-gray-600 file:mr-3 file:rounded file:border-0 file:bg-blue-50 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-blue-700">
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="pendaftaran_dibuka" value="1" @checked(old('pendaftaran_dibuka', $informasi->pendaftaran_dibuka)) class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                Buka pendaftaran (khusus kategori kegiatan)
            </label>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" name="action" value="publish" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">Publish</button>
                <button type="submit" name="action" value="draf" class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Simpan Draf</button>
                <a href="{{ route('admin.informasi.index') }}" class="rounded-lg px-4 py-2 text-sm font-semibold text-gray-500 hover:text-gray-700">Batal</a>
            </div>
        </form>
    </div>
@endsection
