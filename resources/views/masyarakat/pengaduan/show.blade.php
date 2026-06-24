@extends('layouts.app')

@section('title', 'Detail Pengaduan · ' . config('app.name'))
@section('page-title', 'Detail Pengaduan')
@section('page-subtitle', 'Rincian pengaduan, foto bukti, dan status tindak lanjut')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Rincian & foto --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-semibold text-gray-900">{{ $pengaduan->judul }}</h2>
                    <x-status-badge :status="$pengaduan->status" />
                </div>
                <dl class="grid gap-4 text-sm">
                    <div><dt class="text-gray-500">Keterangan</dt><dd class="text-gray-700">{{ $pengaduan->keterangan }}</dd></div>
                    <div><dt class="text-gray-500">Tanggal Pengaduan</dt><dd class="font-medium text-gray-900">{{ $pengaduan->tanggal_pengaduan?->format('d-m-Y H:i') }}</dd></div>
                </dl>
            </div>

            <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                <h2 class="mb-3 font-semibold text-gray-900">Foto Bukti</h2>
                @if ($pengaduan->lampiran->isNotEmpty())
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach ($pengaduan->lampiran as $lmp)
                            <a href="{{ route('pengaduan.lampiran', [$pengaduan, $lmp]) }}" target="_blank" class="block">
                                <img src="{{ route('pengaduan.lampiran', [$pengaduan, $lmp]) }}" alt="Foto bukti" class="h-32 w-full rounded-lg border border-gray-100 object-cover">
                            </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-400">Tidak ada foto.</p>
                @endif
            </div>
        </div>

        {{-- Riwayat status (sederhana) --}}
        <aside class="space-y-6">
            <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-gray-900">Status</h2>
                <div class="mt-3"><x-status-badge :status="$pengaduan->status" /></div>
                <dl class="mt-4 space-y-2 text-xs text-gray-500">
                    <div class="flex justify-between"><dt>Dibuat</dt><dd>{{ $pengaduan->created_at?->format('d-m-Y H:i') }}</dd></div>
                    <div class="flex justify-between"><dt>Diperbarui</dt><dd>{{ $pengaduan->updated_at?->format('d-m-Y H:i') }}</dd></div>
                </dl>
                <p class="mt-4 border-t border-gray-100 pt-3 text-xs text-gray-400">
                    @if ($pengaduan->status === 'selesai')
                        Pengaduan sudah ditindaklanjuti & selesai.
                    @elseif ($pengaduan->status === 'diproses')
                        Pengaduan sedang diproses oleh admin desa.
                    @else
                        Pengaduan terkirim. Admin desa akan menindaklanjuti.
                    @endif
                </p>
            </div>

            <a href="{{ route('pengaduan.index') }}" class="inline-flex rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">← Kembali</a>
        </aside>
    </div>
@endsection
