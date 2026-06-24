@extends(auth()->check() ? 'layouts.app' : 'layouts.public')

@section('title', $informasi->judul . ' · ' . config('app.name'))
@section('page-title', 'Detail Informasi')

@section('content')
    <article class="mx-auto max-w-3xl">
        <a href="{{ route('informasi.index') }}" class="text-sm font-medium text-blue-600 hover:underline">← Kembali ke Informasi</a>

        <div class="mt-4 overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
            @if ($informasi->gambar)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($informasi->gambar) }}" alt="{{ $informasi->judul }}" class="max-h-80 w-full object-cover">
            @endif
            <div class="p-6">
                <div class="mb-3 flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold capitalize text-blue-700">{{ $informasi->kategori }}</span>
                    @if ($informasi->kategori === 'kegiatan')
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $informasi->pendaftaran_dibuka ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $informasi->pendaftaran_dibuka ? 'Pendaftaran Dibuka' : 'Pendaftaran Ditutup' }}
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl font-bold text-gray-900">{{ $informasi->judul }}</h1>
                <p class="mt-1 text-sm text-gray-400">
                    {{ $informasi->tanggal_publikasi?->translatedFormat('d F Y') }}
                    @if ($informasi->penulis) · {{ $informasi->penulis->nama }} @endif
                </p>

                <div class="prose prose-sm mt-5 max-w-none whitespace-pre-line text-gray-700">{{ $informasi->isi }}</div>

                {{-- Pendaftaran kegiatan (FR-13) --}}
                @if ($informasi->kategori === 'kegiatan' && $informasi->pendaftaran_dibuka)
                    <div class="mt-6 rounded-lg border border-gray-100 bg-gray-50 p-4">
                        @auth
                            @if (auth()->user()->isMasyarakat())
                                @if ($sudahDaftar)
                                    <p class="text-sm font-medium text-emerald-700">✓ Anda sudah terdaftar untuk kegiatan ini.</p>
                                @else
                                    <form method="POST" action="{{ route('kegiatan.daftar', $informasi) }}">
                                        @csrf
                                        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">Daftar Sekarang</button>
                                    </form>
                                @endif
                            @else
                                <p class="text-sm text-gray-500">Pendaftaran ditujukan untuk akun masyarakat.</p>
                            @endif
                        @else
                            <p class="text-sm text-gray-600">Silakan <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">login</a> untuk mendaftar kegiatan ini.</p>
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </article>
@endsection
