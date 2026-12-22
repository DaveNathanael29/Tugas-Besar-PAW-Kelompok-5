@extends('layouts.public')

@section('title', 'Katalog Obat Bebas')

@section('content')
    <section class="bg-gradient-to-br from-emerald-700 via-emerald-800 to-slate-900 text-white">
        <div class="mx-auto w-full max-w-6xl px-4 py-14 sm:px-6 sm:py-16">
            <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-emerald-200 ring-1 ring-inset ring-white/15">
                Katalog Publik &middot; Tanpa Login
            </span>
            <h1 class="mt-4 max-w-2xl text-3xl font-bold leading-tight sm:text-4xl">
                Cek ketersediaan obat bebas di Apotek Rizqina Farma
            </h1>
            <p class="mt-3 max-w-xl text-sm leading-relaxed text-emerald-100/85 sm:text-base">
                Halaman ini menampilkan obat bebas dan bebas terbatas beserta harga serta stok terkini.
                Untuk pembelian, silakan kunjungi apotek atau hubungi staf kami.
            </p>

            <div class="mt-6 flex flex-wrap items-center gap-3 text-xs text-emerald-100/80">
                <span class="inline-flex items-center gap-2 rounded-lg bg-white/10 px-3 py-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                    {{ $medicines->count() }} obat ditampilkan
                </span>
                <span class="inline-flex items-center gap-2 rounded-lg bg-white/10 px-3 py-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span>
                    Stok diperbarui oleh staf
                </span>
            </div>
        </div>
    </section>

    <div class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6">
        <form method="GET" action="{{ route('home') }}" class="card grid gap-3 p-4 sm:grid-cols-[1fr_220px_auto] sm:items-end">
            <div>
                <label for="q" class="form-label">Cari obat</label>
                <input id="q" name="q" type="text" value="{{ request('q') }}" class="form-input" placeholder="Nama obat, mis. Paracetamol">
            </div>
            <div>
                <label for="kategori" class="form-label">Kategori</label>
                <select id="kategori" name="kategori" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('kategori') == $category->id)>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn-primary">Cari</button>
        </form>

        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($medicines as $medicine)
                <article class="card flex flex-col p-5 transition hover:border-emerald-200 hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-600">
                                {{ $medicine->category?->nama_kategori ?? 'Tanpa kategori' }}
                            </p>
                            <h2 class="mt-1 text-base font-bold leading-snug text-slate-900">
                                <a href="{{ route('catalog.show', $medicine) }}" class="transition hover:text-emerald-700">
                                    {{ $medicine->nama_obat }}
                                </a>
                            </h2>
                        </div>
                        <x-badge :tone="$medicine->jenis_obat === \App\Models\Medicine::JENIS_BEBAS ? 'emerald' : 'sky'">
                            {{ $medicine->jenis_obat === \App\Models\Medicine::JENIS_BEBAS ? 'Bebas' : 'Bebas Terbatas' }}
                        </x-badge>
                    </div>

                    <p class="mt-3 text-xl font-bold text-slate-900">
                        Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }}
                        <span class="text-xs font-medium text-slate-400">/ {{ $medicine->satuan }}</span>
                    </p>

                    @if ($medicine->deskripsi)
                        <p class="mt-2 line-clamp-2 text-sm text-slate-500">{{ $medicine->deskripsi }}</p>
                    @endif

                    <div class="mt-auto pt-4">
                        <div class="flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                            <span class="text-slate-500">ED {{ $medicine->tanggal_kedaluwarsa?->format('m/Y') }}</span>
                            @if ($medicine->stok <= 0)
                                <span class="font-semibold text-rose-600">Habis</span>
                            @elseif ($medicine->isLowStock())
                                <span class="font-semibold text-amber-600">Menipis ({{ $medicine->stok }})</span>
                            @else
                                <span class="font-semibold text-emerald-700">Tersedia ({{ $medicine->stok }})</span>
                            @endif
                        </div>

                        <a href="{{ route('catalog.show', $medicine) }}" class="btn-secondary btn-sm mt-3 w-full">
                            Lihat Detail
                        </a>
                    </div>
                </article>
            @empty
                <div class="sm:col-span-2 lg:col-span-3">
                    <x-empty-state title="Belum ada obat publik" message="Data obat bebas akan tampil di sini setelah ditambahkan oleh pemilik." />
                </div>
            @endforelse
        </div>
    </div>
@endsection
