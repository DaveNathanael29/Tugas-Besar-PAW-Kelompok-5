@extends('layouts.public')

@section('title', $medicine->nama_obat)

@section('content')
    <div class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6">
        <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('home') }}" class="font-medium text-emerald-700 hover:underline">Katalog</a>
            <span aria-hidden="true">/</span>
            <span class="text-slate-700">{{ $medicine->nama_obat }}</span>
        </nav>

        <div class="grid gap-6 lg:grid-cols-3">
            <article class="card p-6 sm:p-8 lg:col-span-2">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">
                            {{ $medicine->category?->nama_kategori ?? 'Tanpa kategori' }}
                        </p>
                        <h1 class="mt-1 text-2xl font-bold leading-tight text-slate-900 sm:text-3xl">
                            {{ $medicine->nama_obat }}
                        </h1>
                    </div>
                    <x-badge :tone="$medicine->jenis_obat === \App\Models\Medicine::JENIS_BEBAS ? 'emerald' : 'sky'">
                        {{ $medicine->jenis_obat === \App\Models\Medicine::JENIS_BEBAS ? 'Bebas' : 'Bebas Terbatas' }}
                    </x-badge>
                </div>

                <div class="mt-6 border-y border-slate-100 py-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Harga</p>
                    <p class="mt-1 text-3xl font-bold text-slate-900">
                        Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }}
                        <span class="text-sm font-medium text-slate-400">/ {{ $medicine->satuan }}</span>
                    </p>
                </div>

                <dl class="mt-6 grid gap-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kategori</dt>
                        <dd class="mt-1 font-medium text-slate-800">{{ $medicine->category?->nama_kategori ?? 'Tanpa kategori' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Satuan</dt>
                        <dd class="mt-1 font-medium text-slate-800">{{ $medicine->satuan }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Golongan Obat</dt>
                        <dd class="mt-1 font-medium text-slate-800">
                            {{ $medicine->jenis_obat === \App\Models\Medicine::JENIS_BEBAS ? 'Obat Bebas' : 'Obat Bebas Terbatas' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-wider text-slate-400">Kedaluwarsa (ED)</dt>
                        <dd class="mt-1 font-medium text-slate-800">{{ $medicine->tanggal_kedaluwarsa?->format('m/Y') ?? '-' }}</dd>
                    </div>
                </dl>

                <div class="mt-6 border-t border-slate-100 pt-6">
                    <h2 class="text-sm font-bold text-slate-900">Deskripsi</h2>
                    <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                        {{ $medicine->deskripsi ?: 'Belum ada deskripsi untuk obat ini.' }}
                    </p>
                </div>
            </article>

            <aside class="space-y-4">
                <div class="card p-6">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-sm font-bold text-slate-900">Status Stok</h2>
                        @if ($medicine->stok <= 0)
                            <x-badge tone="rose">Habis</x-badge>
                        @elseif ($medicine->isLowStock())
                            <x-badge tone="amber">Menipis</x-badge>
                        @else
                            <x-badge tone="emerald">Tersedia</x-badge>
                        @endif
                    </div>

                    <p class="mt-4 text-2xl font-bold text-slate-900">
                        @if ($medicine->stok <= 0)
                            Stok Habis
                        @elseif ($medicine->isLowStock())
                            Stok Menipis
                        @else
                            Stok Tersedia
                        @endif
                    </p>

                    <p class="mt-1 text-sm text-slate-500">
                        @if ($medicine->stok <= 0)
                            Saat ini sedang tidak tersedia. Silakan hubungi apotek untuk informasi ketersediaan berikutnya.
                        @elseif ($medicine->isLowStock())
                            Sisa {{ $medicine->stok }} {{ $medicine->satuan }}. Segera kunjungi apotek sebelum kehabisan.
                        @else
                            Tersedia {{ $medicine->stok }} {{ $medicine->satuan }} di apotek.
                        @endif
                    </p>

                    <div class="mt-5 border-t border-slate-100 pt-4 text-xs leading-relaxed text-slate-500">
                        Informasi stok diperbarui oleh staf Apotek Rizqina Farma. Untuk pembelian, silakan kunjungi apotek secara langsung.
                    </div>

                    <a href="{{ route('home') }}" class="btn-secondary mt-5 w-full">Kembali ke Katalog</a>
                </div>
            </aside>
        </div>
    </div>
@endsection
