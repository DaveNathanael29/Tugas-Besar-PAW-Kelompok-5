@extends('layouts.app')

@section('title', 'Data Obat')

@section('content')
    <x-page-header title="Data Obat" subtitle="Kelola data obat, harga, stok, dan tanggal kedaluwarsa.">
        @if (auth()->user()->isPemilik())
            <a href="{{ route('medicines.create') }}" class="btn-primary">+ Tambah Obat</a>
        @endif
    </x-page-header>

    <form method="GET" action="{{ route('medicines.index') }}" class="card mb-4 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <label for="q" class="form-label">Cari obat</label>
            <input id="q" name="q" type="text" value="{{ request('q') }}" class="form-input" placeholder="Nama atau kode obat">
        </div>
        <div>
            <label for="category_id" class="form-label">Kategori</label>
            <select id="category_id" name="category_id" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="sort" class="form-label">Urutkan</label>
            <select id="sort" name="sort" class="form-select">
                <option value="">Nama (A-Z)</option>
                <option value="stok_asc" @selected(request('sort') === 'stok_asc')>Stok tersedikit</option>
                <option value="stok_desc" @selected(request('sort') === 'stok_desc')>Stok terbanyak</option>
                <option value="ed_asc" @selected(request('sort') === 'ed_asc')>Kedaluwarsa terdekat</option>
                <option value="harga_desc" @selected(request('sort') === 'harga_desc')>Harga tertinggi</option>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="btn-primary w-full">Terapkan</button>
            <a href="{{ route('medicines.index') }}" class="btn-secondary">Reset</a>
        </div>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Kode</th>
                        <th class="px-5 py-3 font-semibold">Nama Obat</th>
                        <th class="px-5 py-3 font-semibold">Kategori</th>
                        <th class="px-5 py-3 font-semibold">Harga Jual</th>
                        <th class="px-5 py-3 font-semibold">Stok</th>
                        <th class="px-5 py-3 font-semibold">Kedaluwarsa</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($medicines as $medicine)
                        <tr class="align-top hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-3 font-mono text-xs text-slate-500">{{ $medicine->kode_obat }}</td>
                            <td class="px-5 py-3">
                                <a href="{{ route('medicines.show', $medicine) }}" class="font-semibold text-slate-800 hover:text-emerald-700">
                                    {{ $medicine->nama_obat }}
                                </a>
                                <p class="text-xs text-slate-400">{{ ucfirst(str_replace('_', ' ', $medicine->jenis_obat)) }} &middot; {{ $medicine->satuan }}</p>
                            </td>
                            <td class="px-5 py-3 text-slate-600">{{ $medicine->category?->nama_kategori ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 font-medium text-slate-800">Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                @if ($medicine->isLowStock())
                                    <x-badge tone="amber">{{ $medicine->stok }} (menipis)</x-badge>
                                @else
                                    <x-badge tone="emerald">{{ $medicine->stok }}</x-badge>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3">
                                <span class="{{ $medicine->isExpired() ? 'font-semibold text-rose-600' : 'text-slate-600' }}">
                                    {{ $medicine->tanggal_kedaluwarsa?->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('medicines.show', $medicine) }}" class="btn-secondary btn-sm">Detail</a>
                                    <a href="{{ route('medicines.show', $medicine) }}#stok" class="btn-secondary btn-sm">Stok</a>

                                    @if (auth()->user()->isPemilik())
                                        <a href="{{ route('medicines.edit', $medicine) }}" class="btn-secondary btn-sm">Ubah</a>
                                        <form method="POST" action="{{ route('medicines.destroy', $medicine) }}" onsubmit="return confirm('Hapus obat {{ $medicine->nama_obat }}?')">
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
                            <td colspan="7" class="px-5 py-6">
                                <x-empty-state title="Belum ada data obat" message="Tambahkan obat pertama melalui tombol Tambah Obat." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($medicines->hasPages())
            <div class="border-t border-slate-200 px-5 py-3">
                {{ $medicines->links() }}
            </div>
        @endif
    </div>
@endsection
