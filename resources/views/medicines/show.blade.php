@extends('layouts.app')

@section('title', 'Detail Obat')

@section('content')
    <x-page-header :title="$medicine->nama_obat" :subtitle="'Kode '.$medicine->kode_obat.' · '.($medicine->category?->nama_kategori ?? 'Tanpa kategori')">
        <a href="{{ route('medicines.index') }}" class="btn-secondary">Kembali</a>
        @if (auth()->user()->isPemilik())
            <a href="{{ route('medicines.edit', $medicine) }}" class="btn-primary">Ubah Data</a>
        @endif
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card p-6 lg:col-span-2">
            <h2 class="text-sm font-bold text-slate-900">Informasi Obat</h2>

            <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kode Obat</dt>
                    <dd class="mt-1 font-mono text-slate-800">{{ $medicine->kode_obat }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jenis</dt>
                    <dd class="mt-1 text-slate-800">{{ ucfirst(str_replace('_', ' ', $medicine->jenis_obat)) }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kategori</dt>
                    <dd class="mt-1 text-slate-800">{{ $medicine->category?->nama_kategori ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pemasok</dt>
                    <dd class="mt-1 text-slate-800">{{ $medicine->supplier?->nama_pemasok ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Harga Beli</dt>
                    <dd class="mt-1 text-slate-800">Rp {{ number_format($medicine->harga_beli, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Harga Jual</dt>
                    <dd class="mt-1 font-semibold text-slate-900">Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }} / {{ $medicine->satuan }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Deskripsi</dt>
                    <dd class="mt-1 whitespace-pre-line text-slate-600">{{ $medicine->deskripsi ?: '-' }}</dd>
                </div>
            </dl>
        </div>

        <div class="space-y-6">
            <div id="stok" class="card p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold text-slate-900">Stok Saat Ini</h2>
                    @if ($medicine->isLowStock())
                        <x-badge tone="amber">Menipis</x-badge>
                    @else
                        <x-badge tone="emerald">Aman</x-badge>
                    @endif
                </div>

                <p class="mt-3 text-3xl font-bold text-slate-900">
                    {{ $medicine->stok }} <span class="text-sm font-medium text-slate-400">{{ $medicine->satuan }}</span>
                </p>
                <p class="mt-1 text-xs text-slate-500">Stok minimum: {{ $medicine->stok_minimum }}</p>

                <div class="mt-4 border-t border-slate-100 pt-4 text-xs text-slate-500">
                    <p>Kedaluwarsa: <span class="font-semibold {{ $medicine->isExpired() ? 'text-rose-600' : 'text-slate-700' }}">{{ $medicine->tanggal_kedaluwarsa?->format('d/m/Y') }}</span></p>
                    <p class="mt-1">Status: {{ $medicine->isExpired() ? 'Sudah kedaluwarsa' : ($medicine->isNearExpiry() ? 'Mendekati kedaluwarsa' : 'Masih jauh dari ED') }}</p>
                </div>

                <form method="POST" action="{{ route('medicines.stock', $medicine) }}" class="mt-4 border-t border-slate-100 pt-4">
                    @csrf
                    @method('PATCH')

                    <label for="stok" class="form-label">Perbarui stok</label>
                    <input id="stok" name="stok" type="number" min="0" value="{{ old('stok', $medicine->stok) }}"
                        class="form-input @error('stok') border-rose-400 @enderror" required>
                    <x-field-error name="stok" />
                    <button type="submit" class="btn-primary mt-3 w-full">Simpan Stok</button>
                </form>
            </div>

            @if (auth()->user()->isPemilik())
                <div class="card border-rose-200 p-6">
                    <h2 class="text-sm font-bold text-rose-700">Hapus Obat</h2>
                    <p class="mt-1 text-xs text-slate-500">Obat yang sudah dipakai pada transaksi tidak dapat dihapus.</p>
                    <form method="POST" action="{{ route('medicines.destroy', $medicine) }}" class="mt-3" onsubmit="return confirm('Hapus obat ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger w-full">Hapus Obat</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection
