@props(['status' => 'menunggu', 'label' => null])

@php
    $map = [
        'menunggu' => ['Menunggu', 'bg-amber-50 text-amber-700 ring-amber-600/20'],
        'disetujui' => ['Disetujui', 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
        'selesai' => ['Selesai', 'bg-emerald-50 text-emerald-700 ring-emerald-600/20'],
        'perlu_perbaikan' => ['Perlu Perbaikan', 'bg-red-50 text-red-700 ring-red-600/20'],
    ];
    [$default, $cls] = $map[$status] ?? ['—', 'bg-gray-100 text-gray-600 ring-gray-500/20'];
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $cls }}">
    {{ $label ?? $default }}
</span>
