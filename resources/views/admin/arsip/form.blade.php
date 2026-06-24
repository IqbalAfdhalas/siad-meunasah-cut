@extends('layouts.app')

@php $editing = $arsip->exists; @endphp

@section('title', ($editing ? 'Edit' : 'Tambah') . ' Arsip · ' . config('app.name'))
@section('page-title', ($editing ? 'Edit' : 'Tambah') . ' Arsip Surat')
@section('page-subtitle', $editing ? 'Perbarui nomor & tanggal surat' : 'Arsip manual (tanpa pengajuan) — unggah file PDF setelah disimpan')

@section('content')
    @php
        $input = 'mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500';
    @endphp

    <div class="max-w-xl rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-inside list-disc space-y-1">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ $editing ? route('admin.arsip.update', $arsip) : route('admin.arsip.store') }}" class="space-y-4">
            @csrf
            @if ($editing) @method('PUT') @endif

            <div>
                <label for="nomor_surat" class="block text-sm font-medium text-gray-700">Nomor Surat</label>
                <input id="nomor_surat" name="nomor_surat" type="text" required value="{{ old('nomor_surat', $arsip->nomor_surat) }}" placeholder="001/MC/VI/2026" class="{{ $input }}">
            </div>
            <div>
                <label for="tanggal_surat" class="block text-sm font-medium text-gray-700">Tanggal Surat</label>
                <input id="tanggal_surat" name="tanggal_surat" type="date" required value="{{ old('tanggal_surat', $arsip->tanggal_surat?->format('Y-m-d')) }}" class="{{ $input }}">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">{{ $editing ? 'Simpan Perubahan' : 'Simpan' }}</button>
                <a href="{{ route('admin.arsip.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </div>
@endsection
