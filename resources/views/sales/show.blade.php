@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
    <x-page-header :title="$sale->kode_transaksi"
        :subtitle="'Transaksi tanggal '.$sale->tanggal_transaksi?->format('d/m/Y H:i')">
        <a href="{{ route('sales.index') }}" class="btn-secondary">Kembali</a>
        @if ($sale->isCompleted())
            <form method="POST" action="{{ route('sales.cancel', $sale) }}" onsubmit="return confirm('Batalkan transaksi ini? Stok akan dikembalikan.')">
                @csrf
                <button type="submit" class="btn-danger">Batalkan Transaksi</button>
            </form>
        @endif
    </x-page-header>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="card p-6 lg:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Item Transaksi</h2>
                @if ($sale->isCompleted())
                    <x-badge tone="emerald">Selesai</x-badge>
                @else
                    <x-badge tone="rose">Dibatalkan</x-badge>
                @endif
            </div>

            <div class="mt-4 overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Obat</th>
                            <th class="px-4 py-3 font-semibold">Harga Satuan</th>
                            <th class="px-4 py-3 font-semibold">Qty</th>
                            <th class="px-4 py-3 text-right font-semibold">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($sale->items as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-slate-800">{{ $item->medicine?->nama_obat ?? 'Obat dihapus' }}</p>
                                    <p class="text-xs text-slate-400">{{ $item->medicine?->kode_obat }}</p>
                                </td>
                                <td class="px-4 py-3 text-slate-600">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ $item->jumlah }}</td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-sm text-slate-500">Tidak ada item pada transaksi ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-6">
                <h2 class="text-sm font-bold text-slate-900">Informasi Transaksi</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Pembeli</dt>
                        <dd class="font-medium text-slate-800">{{ $sale->nama_pembeli }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Kasir</dt>
                        <dd class="font-medium text-slate-800">{{ $sale->user?->name ?? '-' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Total</dt>
                        <dd class="font-semibold text-slate-900">Rp {{ number_format($sale->total_harga, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-slate-500">Jumlah Bayar</dt>
                        <dd class="font-medium text-slate-800">Rp {{ number_format($sale->jumlah_bayar, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3 border-t border-slate-100 pt-3">
                        <dt class="text-slate-500">Kembalian</dt>
                        <dd class="font-semibold text-emerald-700">Rp {{ number_format($sale->kembalian, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                @if ($sale->catatan)
                    <div class="mt-4 border-t border-slate-100 pt-3">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Catatan</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $sale->catatan }}</p>
                    </div>
                @endif

                @if ($sale->isCancelled() && $sale->cancelled_at)
                    <p class="mt-4 rounded-lg bg-rose-50 px-3 py-2 text-xs text-rose-700">
                        Dibatalkan pada {{ $sale->cancelled_at->format('d/m/Y H:i') }}.
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection
