@extends('layouts.app')

@php $editing = $jenisSurat->exists; @endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Jenis Surat · ' . config('app.name'))
@section('page-title', ($editing ? 'Edit' : 'Tambah') . ' Jenis Surat')
@section('page-subtitle', 'Lengkapi nama surat dan keterangan/persyaratan')

@section('content')
    @php
        $input = 'mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500';
    @endphp

    <div class="max-w-2xl rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $editing ? route('admin.jenis-surat.update', $jenisSurat) : route('admin.jenis-surat.store') }}" class="space-y-4">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div>
                <label for="nama_surat" class="block text-sm font-medium text-gray-700">Nama Surat</label>
                <input id="nama_surat" name="nama_surat" type="text" required autofocus
                       value="{{ old('nama_surat', $jenisSurat->nama_surat) }}"
                       placeholder="Contoh: Surat Keterangan Domisili" class="{{ $input }}">
            </div>

            <div>
                <label for="keterangan" class="block text-sm font-medium text-gray-700">Keterangan / Persyaratan <span class="text-gray-400">(opsional)</span></label>
                <textarea id="keterangan" name="keterangan" rows="4"
                          placeholder="Mis. persyaratan: lampirkan KTP & KK" class="{{ $input }}">{{ old('keterangan', $jenisSurat->keterangan) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">
                    {{ $editing ? 'Simpan Perubahan' : 'Simpan' }}
                </button>
                <a href="{{ route('admin.jenis-surat.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
