@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <x-page-header title="Dashboard"
        subtitle="Ringkasan operasional Apotek Rizqina Farma hari ini.">
        <a href="{{ route('sales.create') }}" class="btn-primary">+ Transaksi Baru</a>
    </x-page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Penjualan Hari Ini" :value="'Rp '.number_format($totalToday, 0, ',', '.')" tone="emerald" :hint="now()->format('d/m/Y')" />
        <x-stat-card label="Transaksi Hari Ini" :value="$countToday.' transaksi'" tone="sky" hint="Status selesai" />
        <x-stat-card label="Stok Menipis" :value="$lowStockCount.' obat'" tone="amber" hint="Stok &le; stok minimum" />
        <x-stat-card label="Mendekati Kedaluwarsa" :value="$nearExpiryCount.' obat'" tone="rose" hint="Dalam 30 hari ke depan" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 class="text-sm font-bold text-slate-900">Transaksi Terbaru</h2>
                <a href="{{ route('sales.index') }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800">Lihat semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Kode</th>
                            <th class="px-5 py-3 font-semibold">Pembeli</th>
                            <th class="px-5 py-3 font-semibold">Total</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentSales as $sale)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3">
                                    <a href="{{ route('sales.show', $sale) }}" class="font-semibold text-emerald-700 hover:text-emerald-800">
                                        {{ $sale->kode_transaksi }}
                                    </a>
                                    <p class="text-xs text-slate-400">{{ $sale->tanggal_transaksi?->format('d/m/Y H:i') }}</p>
                                </td>
                                <td class="px-5 py-3 text-slate-600">{{ $sale->nama_pembeli }}</td>
                                <td class="px-5 py-3 font-medium text-slate-800">Rp {{ number_format($sale->total_harga, 0, ',', '.') }}</td>
                                <td class="px-5 py-3">
                                    @if ($sale->isCompleted())
                                        <x-badge tone="emerald">Selesai</x-badge>
                                    @else
                                        <x-badge tone="rose">Dibatalkan</x-badge>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-sm text-slate-500">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                <h2 class="text-sm font-bold text-slate-900">Stok Menipis</h2>
                <a href="{{ route('medicines.index') }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800">Kelola obat</a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($lowStock as $medicine)
                    <div class="flex items-center gap-3 px-5 py-3">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $medicine->nama_obat }}</p>
                            <p class="text-xs text-slate-400">{{ $medicine->category?->nama_kategori ?? '-' }} &middot; min. {{ $medicine->stok_minimum }}</p>
                        </div>
                        <x-badge tone="amber">{{ $medicine->stok }} tersisa</x-badge>
                    </div>
                @empty
                    <p class="px-5 py-8 text-center text-sm text-slate-500">Semua stok aman.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card mt-6 overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <h2 class="text-sm font-bold text-slate-900">Obat Mendekati Kedaluwarsa (&le; 30 hari)</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama Obat</th>
                        <th class="px-5 py-3 font-semibold">Kategori</th>
                        <th class="px-5 py-3 font-semibold">Stok</th>
                        <th class="px-5 py-3 font-semibold">Kedaluwarsa</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($nearExpiry as $medicine)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3 font-semibold text-slate-800">{{ $medicine->nama_obat }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $medicine->category?->nama_kategori ?? '-' }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $medicine->stok }} {{ $medicine->satuan }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $medicine->tanggal_kedaluwarsa?->format('d/m/Y') }}</td>
                            <td class="px-5 py-3">
                                @if ($medicine->isExpired())
                                    <x-badge tone="rose">Kedaluwarsa</x-badge>
                                @else
                                    <x-badge tone="amber">Segera ED</x-badge>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada obat mendekati kedaluwarsa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
