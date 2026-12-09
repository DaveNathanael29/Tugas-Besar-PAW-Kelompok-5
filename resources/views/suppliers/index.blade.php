@extends('layouts.app')

@section('title', 'Pemasok')

@section('content')
    <x-page-header title="Pemasok" subtitle="Kelola data pemasok / supplier obat.">
        <a href="{{ route('suppliers.create') }}" class="btn-primary">+ Tambah Pemasok</a>
    </x-page-header>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Kode</th>
                        <th class="px-5 py-3 font-semibold">Nama Pemasok</th>
                        <th class="px-5 py-3 font-semibold">Kontak</th>
                        <th class="px-5 py-3 font-semibold">Telepon</th>
                        <th class="px-5 py-3 font-semibold">Obat</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($suppliers as $supplier)
                        <tr class="hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-3 font-mono text-xs text-slate-500">{{ $supplier->kode_pemasok }}</td>
                            <td class="px-5 py-3">
                                <p class="font-semibold text-slate-800">{{ $supplier->nama_pemasok }}</p>
                                <p class="max-w-xs truncate text-xs text-slate-400">{{ $supplier->alamat ?: '-' }}</p>
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $supplier->kontak_person ?: '-' }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $supplier->telepon ?: '-' }}</td>
                            <td class="px-5 py-3"><x-badge tone="sky">{{ $supplier->medicines_count }} obat</x-badge></td>
                            <td class="whitespace-nowrap px-5 py-3 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('suppliers.edit', $supplier) }}" class="btn-secondary btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}" onsubmit="return confirm('Hapus pemasok {{ $supplier->nama_pemasok }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-6">
                                <x-empty-state title="Belum ada pemasok" message="Tambahkan pemasok agar data obat lebih lengkap." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($suppliers->hasPages())
            <div class="border-t border-slate-200 px-5 py-3">{{ $suppliers->links() }}</div>
        @endif
    </div>
@endsection
