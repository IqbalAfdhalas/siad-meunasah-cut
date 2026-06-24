@extends('layouts.app')

@section('title', 'Notifikasi · ' . config('app.name'))
@section('page-title', 'Notifikasi')
@section('page-subtitle', 'Pemberitahuan status pengajuan & pengaduan Anda')

@section('content')
    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <h2 class="font-semibold text-gray-900">
                Daftar Notifikasi
                @if ($belumDibaca > 0)
                    <span class="ml-2 inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/20">
                        {{ $belumDibaca }} belum dibaca
                    </span>
                @endif
            </h2>
            @if ($belumDibaca > 0)
                <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
                    @csrf @method('PUT')
                    <button class="rounded-lg border border-gray-200 px-3 py-2 text-sm font-semibold text-blue-600 hover:bg-blue-50">Tandai semua dibaca</button>
                </form>
            @endif
        </div>

        <ul class="divide-y divide-gray-100">
            @forelse ($items as $n)
                <li class="flex items-start gap-3 px-5 py-4 {{ $n->dibaca ? '' : 'bg-blue-50/40' }}">
                    <span class="mt-1.5 inline-block h-2 w-2 shrink-0 rounded-full {{ $n->dibaca ? 'bg-transparent' : 'bg-blue-500' }}"></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm {{ $n->dibaca ? 'text-gray-600' : 'font-semibold text-gray-900' }}">{{ $n->pesan }}</p>
                        <p class="mt-0.5 text-xs text-gray-400" title="{{ $n->tanggal?->format('d-m-Y H:i') }}">{{ $n->tanggal?->diffForHumans() }}</p>
                    </div>
                    @unless ($n->dibaca)
                        <form method="POST" action="{{ route('notifikasi.baca', $n) }}">
                            @csrf @method('PUT')
                            <button class="shrink-0 rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-semibold text-blue-600 hover:bg-blue-50">Tandai dibaca</button>
                        </form>
                    @endunless
                </li>
            @empty
                <li class="px-5 py-12 text-center text-sm text-gray-400">Belum ada notifikasi.</li>
            @endforelse
        </ul>

        @if ($items->hasPages())
            <div class="border-t border-gray-100 px-5 py-3">{{ $items->links() }}</div>
        @endif
    </div>
@endsection
