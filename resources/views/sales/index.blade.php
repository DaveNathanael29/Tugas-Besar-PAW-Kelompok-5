@extends('layouts.app')

@section('title', 'Penjualan')

@section('content')
    <x-page-header title="Penjualan" subtitle="Riwayat transaksi penjualan harian apotek.">
        <a href="{{ route('sales.create') }}" class="btn-primary">+ Transaksi Baru</a>
    </x-page-header>

    <form method="GET" action="{{ route('sales.index') }}" class="card mb-4 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <label for="from" class="form-label">Dari tanggal</label>
            <input id="from" name="from" type="date" value="{{ request('from') }}" class="form-input">
        </div>
        <div>
            <label for="to" class="form-label">Sampai tanggal</label>
            <input id="to" name="to" type="date" value="{{ request('to') }}" class="form-input">
        </div>
        <div>
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="{{ \App\Models\Sale::STATUS_SELESAI }}" @selected(request('status') === \App\Models\Sale::STATUS_SELESAI)>Selesai</option>
                <option value="{{ \App\Models\Sale::STATUS_DIBATALKAN }}" @selected(request('status') === \App\Models\Sale::STATUS_DIBATALKAN)>Dibatalkan</option>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="btn-primary w-full">Terapkan</button>
            <a href="{{ route('sales.index') }}" class="btn-secondary">Reset</a>
        </div>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Kode</th>
                        <th class="px-5 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold">Pembeli</th>
                        <th class="px-5 py-3 font-semibold">Kasir</th>
                        <th class="px-5 py-3 font-semibold">Item</th>
                        <th class="px-5 py-3 font-semibold">Total</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sales as $sale)
                        <tr class="hover:bg-slate-50/70">
                            <td class="whitespace-nowrap px-5 py-3">
                                <a href="{{ route('sales.show', $sale) }}" class="font-mono text-xs font-semibold text-emerald-700 hover:text-emerald-800">
                                    {{ $sale->kode_transaksi }}
                                </a>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-slate-600">{{ $sale->tanggal_transaksi?->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-3 text-slate-800">{{ $sale->nama_pembeli }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $sale->user?->name ?? '-' }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $sale->items_count }} item</td>
                            <td class="whitespace-nowrap px-5 py-3 font-semibold text-slate-800">Rp {{ number_format($sale->total_harga, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                @if ($sale->isCompleted())
                                    <x-badge tone="emerald">Selesai</x-badge>
                                @else
                                    <x-badge tone="rose">Dibatalkan</x-badge>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-right">
                                <a href="{{ route('sales.show', $sale) }}" class="btn-secondary btn-sm">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-6">
                                <x-empty-state title="Belum ada transaksi" message="Transaksi penjualan pertama akan muncul di sini." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($sales->hasPages())
            <div class="border-t border-slate-200 px-5 py-3">{{ $sales->links() }}</div>
        @endif
    </div>
@endsection
