@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
    <x-page-header title="Pengguna" subtitle="Kelola akun Pemilik dan Staf apotek.">
        <a href="{{ route('users.create') }}" class="btn-primary">+ Tambah Pengguna</a>
    </x-page-header>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama</th>
                        <th class="px-5 py-3 font-semibold">Email</th>
                        <th class="px-5 py-3 font-semibold">Peran</th>
                        <th class="px-5 py-3 font-semibold">Telepon</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3">
                                <p class="font-semibold text-slate-800">{{ $user->name }}</p>
                                @if ($user->id === auth()->id())
                                    <p class="text-xs text-slate-400">Akun Anda</p>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $user->email }}</td>
                            <td class="px-5 py-3">
                                @if ($user->isPemilik())
                                    <x-badge tone="emerald">Pemilik</x-badge>
                                @else
                                    <x-badge tone="sky">Staf</x-badge>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $user->telepon ?: '-' }}</td>
                            <td class="px-5 py-3">
                                @if ($user->is_active)
                                    <x-badge tone="emerald">Aktif</x-badge>
                                @else
                                    <x-badge tone="slate">Nonaktif</x-badge>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('users.edit', $user) }}" class="btn-secondary btn-sm">Ubah</a>
                                    @if ($user->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ $user->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-6">
                                <x-empty-state title="Belum ada pengguna" message="Tambahkan akun staf agar dapat mencatat transaksi." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="border-t border-slate-200 px-5 py-3">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
