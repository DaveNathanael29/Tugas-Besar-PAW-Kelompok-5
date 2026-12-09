<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak Laporan Stok &middot; {{ config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; background: #f8fafc; color: #0f172a; font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; font-size: 12px; }
        .sheet { max-width: 900px; margin: 0 auto; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 28px; }
        .no-print { display: flex; justify-content: flex-end; gap: 8px; max-width: 900px; margin: 0 auto 12px; }
        .btn { padding: 8px 14px; border-radius: 8px; border: 1px solid #cbd5e1; background: #fff; color: #334155; text-decoration: none; font-size: 12px; font-weight: 600; cursor: pointer; }
        .btn-primary { background: #059669; border-color: #059669; color: #fff; }
        header { display: flex; justify-content: space-between; gap: 16px; border-bottom: 2px solid #059669; padding-bottom: 12px; }
        h1 { margin: 0; font-size: 18px; }
        .muted { color: #64748b; }
        .summary { display: flex; gap: 24px; flex-wrap: wrap; margin: 16px 0; }
        .summary div { min-width: 140px; }
        .summary span { display: block; color: #64748b; font-size: 11px; }
        .summary strong { display: block; margin-top: 2px; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #e2e8f0; padding: 7px 8px; text-align: left; }
        th { background: #f1f5f9; font-size: 11px; text-transform: uppercase; letter-spacing: .03em; }
        td.num, th.num { text-align: right; }
        tfoot td { font-weight: 700; background: #f8fafc; }
        .signature { display: flex; justify-content: space-between; margin-top: 40px; }
        .signature div { width: 200px; text-align: center; }
        .signature .line { margin-top: 56px; border-top: 1px solid #94a3b8; padding-top: 4px; }
        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none; }
            .sheet { border: 0; border-radius: 0; max-width: none; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <a href="{{ route('reports.stock') }}" class="btn">&larr; Kembali</a>
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="sheet">
        <header>
            <div>
                <h1>{{ config('app.name') }}</h1>
                <p class="muted" style="margin: 4px 0 0;">Laporan Stok Obat</p>
            </div>
            <div style="text-align: right;">
                <p class="muted" style="margin: 0;">Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
                <p class="muted" style="margin: 4px 0 0;">Filter: {{ request('status', 'Semua kondisi') }}</p>
            </div>
        </header>

        <div class="summary">
            <div><span>Total Jenis Obat</span><strong>{{ $summary['total_obat'] }}</strong></div>
            <div><span>Nilai Persediaan</span><strong>Rp {{ number_format($summary['nilai_stok'], 0, ',', '.') }}</strong></div>
            <div><span>Stok Menipis</span><strong>{{ $summary['stok_menipis'] }}</strong></div>
            <div><span>Mendekati Kedaluwarsa</span><strong>{{ $summary['mendekati_ed'] }}</strong></div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Obat</th>
                    <th>Kategori</th>
                    <th class="num">Stok</th>
                    <th class="num">Harga Beli</th>
                    <th class="num">Nilai Stok</th>
                    <th>Kedaluwarsa</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($medicines as $medicine)
                    <tr>
                        <td>{{ $medicine->kode_obat }}</td>
                        <td>{{ $medicine->nama_obat }}</td>
                        <td>{{ $medicine->category?->nama_kategori ?? '-' }}</td>
                        <td class="num">{{ $medicine->stok }}</td>
                        <td class="num">Rp {{ number_format($medicine->harga_beli, 0, ',', '.') }}</td>
                        <td class="num">Rp {{ number_format($medicine->stok * $medicine->harga_beli, 0, ',', '.') }}</td>
                        <td>{{ $medicine->tanggal_kedaluwarsa?->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #64748b; padding: 24px;">
                            Belum ada data stok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="signature">
            <div>
                <p>Mengetahui, Pemilik</p>
                <div class="line">(______________________)</div>
            </div>
            <div>
                <p>Staf Apotek</p>
                <div class="line">(______________________)</div>
            </div>
        </div>
    </div>
</body>
</html>
