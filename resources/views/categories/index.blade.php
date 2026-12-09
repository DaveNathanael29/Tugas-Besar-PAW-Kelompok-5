@extends('layouts.app')

@section('title', 'Kategori Obat')

@section('content')
    <x-page-header title="Kategori Obat" subtitle="Kelompokkan obat berdasarkan kategori.">
        <a href="{{ route('categories.create') }}" class="btn-primary">+ Tambah Kategori</a>
    </x-page-header>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama Kategori</th>
                        <th class="px-5 py-3 font-semibold">Slug</th>
                        <th class="px-5 py-3 font-semibold">Jumlah Obat</th>
                        <th class="px-5 py-3 font-semibold">Deskripsi</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3 font-semibold text-slate-800">{{ $category->nama_kategori }}</td>
                            <td class="px-5 py-3 font-mono text-xs text-slate-500">{{ $category->slug }}</td>
                            <td class="px-5 py-3">
                                <x-badge tone="emerald">{{ $category->medicines_count }} obat</x-badge>
                            </td>
                            <td class="max-w-xs truncate px-5 py-3 text-slate-600">{{ $category->deskripsi ?: '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('categories.edit', $category) }}" class="btn-secondary btn-sm">Ubah</a>
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori {{ $category->nama_kategori }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-6">
                                <x-empty-state title="Belum ada kategori" message="Tambahkan kategori pertama untuk mulai mengelompokkan obat." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="border-t border-slate-200 px-5 py-3">{{ $categories->links() }}</div>
        @endif
    </div>
@endsection
