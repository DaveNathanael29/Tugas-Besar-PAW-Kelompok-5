@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
    <x-page-header title="Laporan Penjualan" subtitle="Rekap transaksi penjualan per periode.">
        <a href="{{ route('reports.sales.export', request()->only(['from', 'to', 'status'])) }}" class="btn-secondary">Export CSV</a>
        <a href="{{ route('reports.sales.print', request()->only(['from', 'to', 'status'])) }}" target="_blank" class="btn-primary">Cetak PDF</a>
    </x-page-header>

    <form method="GET" action="{{ route('reports.sales') }}" class="card mb-4 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4">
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
            <button type="submit" class="btn-primary w-full">Tampilkan</button>
            <a href="{{ route('reports.sales') }}" class="btn-secondary">Reset</a>
        </div>
    </form>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Transaksi" :value="$summary['transaksi']" tone="emerald" />
        <x-stat-card label="Total Item Terjual" :value="$summary['item']" tone="sky" />
        <x-stat-card label="Total Pendapatan" :value="'Rp '.number_format($summary['pendapatan'], 0, ',', '.')" tone="amber" />
        <x-stat-card label="Rata-rata / Transaksi" :value="'Rp '.number_format($summary['rata_rata'], 0, ',', '.')" tone="slate" />
    </div>

    <div class="card mt-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Kode</th>
                        <th class="px-5 py-3 font-semibold">Tanggal</th>
                        <th class="px-5 py-3 font-semibold">Kasir</th>
                        <th class="px-5 py-3 font-semibold">Item</th>
                        <th class="px-5 py-3 font-semibold">Total</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sales as $sale)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3 font-mono text-xs text-slate-600">{{ $sale->kode_transaksi }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $sale->tanggal_transaksi?->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $sale->user?->name ?? '-' }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $sale->items->count() }}</td>
                            <td class="px-5 py-3 font-semibold text-slate-800">Rp {{ number_format($sale->total_harga, 0, ',', '.') }}</td>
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
                            <td colspan="6" class="px-5 py-6">
                                <x-empty-state title="Belum ada data laporan"
                                    message="Tidak ada transaksi penjualan pada periode/filter ini." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
