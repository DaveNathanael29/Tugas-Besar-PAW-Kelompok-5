@extends('layouts.app')

@section('title', 'Laporan Stok')

@section('content')
    <x-page-header title="Laporan Stok" subtitle="Kondisi stok, nilai persediaan, dan peringatan kedaluwarsa.">
        <a href="{{ route('reports.stock.export', request()->only(['category_id', 'status', 'sort'])) }}" class="btn-secondary">Export CSV</a>
        <a href="{{ route('reports.stock.print', request()->only(['category_id', 'status', 'sort'])) }}" target="_blank" class="btn-primary">Cetak PDF</a>
    </x-page-header>

    <form method="GET" action="{{ route('reports.stock') }}" class="card mb-4 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <label for="category_id" class="form-label">Kategori</label>
            <select id="category_id" name="category_id" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="status" class="form-label">Kondisi</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua kondisi</option>
                <option value="menipis" @selected(request('status') === 'menipis')>Stok menipis</option>
                <option value="ed" @selected(request('status') === 'ed')>Mendekati kedaluwarsa</option>
            </select>
        </div>
        <div>
            <label for="sort" class="form-label">Urutkan</label>
            <select id="sort" name="sort" class="form-select">
                <option value="nama" @selected(request('sort', 'nama') === 'nama')>Nama obat</option>
                <option value="stok" @selected(request('sort') === 'stok')>Stok tersedikit</option>
                <option value="ed" @selected(request('sort') === 'ed')>Kedaluwarsa terdekat</option>
            </select>
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="btn-primary w-full">Tampilkan</button>
            <a href="{{ route('reports.stock') }}" class="btn-secondary">Reset</a>
        </div>
    </form>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Total Jenis Obat" :value="$summary['total_obat']" tone="emerald" />
        <x-stat-card label="Nilai Persediaan" :value="'Rp '.number_format($summary['nilai_stok'], 0, ',', '.')" tone="sky" />
        <x-stat-card label="Stok Menipis" :value="$summary['stok_menipis']" tone="amber" />
        <x-stat-card label="Mendekati Kedaluwarsa" :value="$summary['mendekati_ed']" tone="rose" />
    </div>

    <div class="card mt-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Kode</th>
                        <th class="px-5 py-3 font-semibold">Nama Obat</th>
                        <th class="px-5 py-3 font-semibold">Kategori</th>
                        <th class="px-5 py-3 font-semibold">Stok</th>
                        <th class="px-5 py-3 font-semibold">Harga Beli</th>
                        <th class="px-5 py-3 font-semibold">Nilai Stok</th>
                        <th class="px-5 py-3 font-semibold">Kedaluwarsa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($medicines as $medicine)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-5 py-3 font-mono text-xs text-slate-600">{{ $medicine->kode_obat }}</td>
                            <td class="px-5 py-3 font-semibold text-slate-800">{{ $medicine->nama_obat }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $medicine->category?->nama_kategori ?? '-' }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $medicine->stok }}</td>
                            <td class="px-5 py-3 text-slate-600">Rp {{ number_format($medicine->harga_beli, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 font-semibold text-slate-800">Rp {{ number_format($medicine->stok * $medicine->harga_beli, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $medicine->tanggal_kedaluwarsa?->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-6">
                                <x-empty-state title="Belum ada data laporan"
                                    message="Tidak ada obat yang cocok dengan filter yang dipilih." />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
