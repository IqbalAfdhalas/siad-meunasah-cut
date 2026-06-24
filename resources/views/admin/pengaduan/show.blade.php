@extends('layouts.app')

@section('title', 'Tindak Lanjut Pengaduan · ' . config('app.name'))
@section('page-title', 'Tindak Lanjut Pengaduan')
@section('page-subtitle', 'Periksa keterangan & bukti foto, lalu perbarui status pengaduan')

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
        {{-- Detail pengirim & bukti --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-semibold text-gray-900">Detail Pengaduan</h2>
                    <x-status-badge :status="$pengaduan->status" />
                </div>
                <dl class="grid gap-4 sm:grid-cols-2 text-sm">
                    <div><dt class="text-gray-500">Pengirim</dt><dd class="font-medium text-gray-900">{{ $pengaduan->user->nama ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">NIK</dt><dd class="font-medium text-gray-900">{{ $pengaduan->user->nik ?? '—' }}</dd></div>
                    <div><dt class="text-gray-500">Tanggal Pengaduan</dt><dd class="font-medium text-gray-900">{{ $pengaduan->tanggal_pengaduan?->format('d-m-Y H:i') }}</dd></div>
                    <div><dt class="text-gray-500">Judul</dt><dd class="font-medium text-gray-900">{{ $pengaduan->judul }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-gray-500">Keterangan</dt><dd class="text-gray-700">{{ $pengaduan->keterangan }}</dd></div>
                </dl>
            </div>

            <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="mb-3 font-semibold text-gray-900">Foto Bukti</h2>
                @if ($pengaduan->lampiran->isNotEmpty())
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach ($pengaduan->lampiran as $lmp)
                            <a href="{{ route('admin.pengaduan.lampiran', [$pengaduan, $lmp]) }}" target="_blank" class="block">
                                <img src="{{ route('admin.pengaduan.lampiran', [$pengaduan, $lmp]) }}" alt="Foto bukti" class="h-32 w-full rounded-lg border border-gray-100 object-cover">
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-400">Tidak ada lampiran.</p>
                @endif
            </div>
        </div>

        {{-- Ubah status --}}
        <aside class="space-y-6">
            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-gray-900">Ubah Status</h2>
                <form method="POST" action="{{ route('admin.pengaduan.status', $pengaduan) }}" class="mt-4 space-y-3">
                    @csrf @method('PUT')
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700">Status Baru</label>
                        <select id="status" name="status" required class="{{ $input }}">
                            <option value="diproses" @selected($pengaduan->status === 'diproses')>Diproses</option>
                            <option value="selesai" @selected($pengaduan->status === 'selesai')>Selesai</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">Simpan Status</button>
                </form>
                <p class="mt-4 border-t border-gray-100 pt-3 text-xs text-gray-400">
                    Alur status: <span class="font-medium text-blue-600">Dikirim</span> → <span class="font-medium text-cyan-600">Diproses</span> → <span class="font-medium text-emerald-600">Selesai</span>.
                </p>
            </div>

            <a href="{{ route('admin.pengaduan.index') }}" class="inline-flex rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">← Kembali</a>
        </aside>
    </div>
@endsection
