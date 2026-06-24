@extends(auth()->check() ? 'layouts.app' : 'layouts.public')

@section('title', 'Informasi & Kegiatan Desa · ' . config('app.name'))
@section('page-title', 'Informasi & Kegiatan Desa')
@section('page-subtitle', 'Berita, pengumuman, kegiatan, dan dokumentasi Desa Meunasah Cut')

@section('content')
    @guest
        <h1 class="text-2xl font-bold text-gray-900">Informasi &amp; Kegiatan Desa</h1>
        <p class="mt-1 text-gray-500">Berita, pengumuman, kegiatan, dan dokumentasi Desa Meunasah Cut.</p>
    @endguest

    {{-- Filter kategori + cari --}}
    @php($kat = request('kategori'))
    <div class="mt-6 mb-5 flex flex-wrap items-center gap-2">
        @php($tabs = ['' => 'Semua', 'pengumuman' => 'Pengumuman', 'kegiatan' => 'Kegiatan', 'dokumentasi' => 'Dokumentasi', 'berita' => 'Berita'])
        @foreach ($tabs as $key => $label)
            <a href="{{ route('informasi.index', array_filter(['kategori' => $key, 'cari' => request('cari')])) }}"
               class="rounded-full px-3 py-1.5 text-sm font-medium {{ (string) $kat === (string) $key ? 'bg-blue-600 text-white' : 'bg-white text-gray-600 ring-1 ring-gray-200 hover:bg-gray-50' }}">{{ $label }}</a>
        @endforeach
        <form method="GET" class="ml-auto flex items-center gap-2">
            @if ($kat)<input type="hidden" name="kategori" value="{{ $kat }}">@endif
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari judul…"
                   class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            <button class="rounded-lg bg-blue-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-blue-500">Cari</button>
        </form>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($items as $item)
            <article class="flex flex-col overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
                <div class="aspect-[16/9] w-full bg-gray-100">
                    @if ($item->gambar)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->gambar) }}" alt="{{ $item->judul }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full w-full items-center justify-center text-gray-300">
                            <span class="text-4xl font-bold">{{ strtoupper(substr($item->kategori, 0, 1)) }}</span>
                        </div>
                    @endif
                </div>
                <div class="flex flex-1 flex-col p-5">
                    <div class="mb-2 flex items-center gap-2">
                        <span class="rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold capitalize text-blue-700">{{ $item->kategori }}</span>
                        @if ($item->kategori === 'kegiatan' && $item->pendaftaran_dibuka)
                            <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Pendaftaran Dibuka</span>
                        @endif
                    </div>
                    <h2 class="font-semibold text-gray-900">{{ $item->judul }}</h2>
                    <p class="mt-1 text-xs text-gray-400">{{ $item->tanggal_publikasi?->translatedFormat('d F Y') }}</p>
                    <p class="mt-2 flex-1 text-sm text-gray-600">{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 110) }}</p>
                    <a href="{{ route('informasi.show', $item) }}" class="mt-4 inline-flex w-max text-sm font-semibold text-blue-600 hover:underline">Baca Detail →</a>
                </div>
            </article>
        @empty
            <p class="col-span-full rounded-xl border border-gray-100 bg-white px-5 py-10 text-center text-sm text-gray-400">Belum ada informasi.</p>
        @endforelse
    </div>

    <div class="mt-6">{{ $items->links() }}</div>
@endsection
