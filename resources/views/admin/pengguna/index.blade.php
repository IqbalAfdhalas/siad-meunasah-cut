@extends('layouts.app')

@section('title', 'Data Pengguna · ' . config('app.name'))
@section('page-title', 'Manajemen Pengguna')
@section('page-subtitle', 'Kelola akun masyarakat & admin: role, status, dan reset password')

@section('content')
    {{-- Filter --}}
    <form method="GET" class="mb-4 flex flex-wrap items-center gap-3 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama / NIK / username / email"
               class="min-w-56 flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
        <select name="role" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <option value="">Semua Role</option>
            <option value="masyarakat" @selected(request('role') === 'masyarakat')>Masyarakat</option>
            <option value="admin" @selected(request('role') === 'admin')>Admin</option>
        </select>
        <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">Cari</button>
        <a href="{{ route('admin.pengguna.index') }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Reset</a>
    </form>

    <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
            <h2 class="font-semibold text-gray-900">Daftar Pengguna</h2>
            <a href="{{ route('admin.pengguna.create') }}" class="inline-flex rounded-lg bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500">+ Tambah Pengguna</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left text-xs uppercase tracking-wider text-gray-500">
                    <tr class="border-b border-gray-100">
                        <th class="px-5 py-3 font-medium">Nama</th>
                        <th class="px-5 py-3 font-medium">Username / NIK</th>
                        <th class="px-5 py-3 font-medium">Role</th>
                        <th class="px-5 py-3 font-medium">Status</th>
                        <th class="px-5 py-3 font-medium">Terakhir Login</th>
                        <th class="px-5 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($items as $u)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-900">{{ $u->nama }}</div>
                                <div class="text-xs text-gray-500">{{ $u->email }}</div>
                            </td>
                            <td class="px-5 py-4 text-gray-600">{{ $u->username ?: $u->nik }}</td>
                            <td class="px-5 py-4">
                                @if ($u->role === 'admin')
                                    <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700 ring-1 ring-inset ring-indigo-600/20">Admin</span>
                                @else
                                    <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-600 ring-1 ring-inset ring-gray-500/20">Masyarakat</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @if ($u->aktif)
                                    <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">Aktif</span>
                                @else
                                    <span class="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/20">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-gray-600">{{ $u->last_login_at?->format('d-m-Y H:i') ?? 'Belum pernah' }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.pengguna.edit', $u) }}" class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-semibold text-gray-700 hover:bg-gray-50">Edit</a>
                                    <form method="POST" action="{{ route('admin.pengguna.reset', $u) }}" onsubmit="return confirm('Reset password {{ $u->nama }} ke default?')">
                                        @csrf @method('PUT')
                                        <button class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-semibold text-blue-600 hover:bg-blue-50">Reset</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.pengguna.toggle', $u) }}">
                                        @csrf @method('PUT')
                                        <button class="rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-semibold {{ $u->aktif ? 'text-amber-600 hover:bg-amber-50' : 'text-emerald-600 hover:bg-emerald-50' }}">
                                            {{ $u->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna {{ $u->nama }}?')">
                                        @csrf @method('DELETE')
                                        <button class="rounded-lg border border-red-200 px-2.5 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-sm text-gray-400">Tidak ada pengguna ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($items->hasPages())
            <div class="border-t border-gray-100 px-5 py-3">{{ $items->links() }}</div>
        @endif
    </div>
@endsection
