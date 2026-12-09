@extends('layouts.app')

@section('title', 'Transaksi Baru')

@section('content')
    @php
        $medicineOptions = $medicines->map(fn ($m) => [
            'id' => (int) $m->id,
            'nama' => $m->nama_obat,
            'harga' => (int) $m->harga_jual,
            'satuan' => $m->satuan,
            'stok' => (int) $m->stok,
        ])->values();
    @endphp

    <x-page-header title="Transaksi Baru" subtitle="Catat penjualan obat untuk pelanggan.">
        <a href="{{ route('sales.index') }}" class="btn-secondary">Kembali</a>
    </x-page-header>

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <p class="font-semibold">Transaksi belum dapat disimpan:</p>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="sale-form" method="POST" action="{{ route('sales.store') }}" class="grid gap-6 xl:grid-cols-[1fr_360px]">
        @csrf

        <div class="space-y-6">
            <div class="card p-6">
                <h2 class="text-sm font-bold text-slate-900">Data Pembeli</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nama_pembeli" class="form-label">Nama Pembeli</label>
                        <input id="nama_pembeli" name="nama_pembeli" type="text" value="{{ old('nama_pembeli', 'Umum') }}"
                            class="form-input @error('nama_pembeli') border-rose-400 @enderror" placeholder="Umum">
                        <x-field-error name="nama_pembeli" />
                    </div>
                    <div>
                        <label for="catatan" class="form-label">Catatan</label>
                        <input id="catatan" name="catatan" type="text" value="{{ old('catatan') }}"
                            class="form-input" placeholder="Catatan transaksi (opsional)">
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-bold text-slate-900">Item Obat</h2>
                    <span class="text-xs text-slate-400">Stok berkurang otomatis saat disimpan</span>
                </div>

                <div class="mt-4 grid gap-3 sm:grid-cols-[1fr_110px_auto] sm:items-end">
                    <div>
                        <label for="medicine_id" class="form-label">Pilih Obat</label>
                        <select id="medicine_id" class="form-select">
                            <option value="">Pilih obat...</option>
                            @foreach ($medicines as $medicine)
                                <option value="{{ $medicine->id }}">
                                    {{ $medicine->nama_obat }} &mdash; Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }} (stok {{ $medicine->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="jumlah" class="form-label">Jumlah</label>
                        <input id="jumlah" type="number" min="1" value="1" class="form-input">
                    </div>
                    <button type="button" id="add-item" class="btn-secondary">Tambah</button>
                </div>

                <div id="cart-items"></div>

                <div class="mt-4 overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Obat</th>
                                <th class="px-4 py-3 font-semibold">Harga</th>
                                <th class="px-4 py-3 font-semibold">Qty</th>
                                <th class="px-4 py-3 font-semibold">Subtotal</th>
                                <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="cart-body" class="divide-y divide-slate-100">
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-slate-500">Pilih obat lalu klik Tambah.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <x-field-error name="items" />
            </div>
        </div>

        <aside class="card h-fit p-6">
            <h2 class="text-sm font-bold text-slate-900">Ringkasan Pembayaran</h2>

            <dl class="mt-4 space-y-3 text-sm">
                <div class="flex items-center justify-between">
                    <dt class="text-slate-500">Total belanja</dt>
                    <dd id="cart-total" class="font-semibold text-slate-900">Rp 0</dd>
                </div>
                <div>
                    <label for="jumlah_bayar" class="form-label">Jumlah Bayar</label>
                    <input id="jumlah_bayar" name="jumlah_bayar" type="number" min="0" value="{{ old('jumlah_bayar') }}"
                        class="form-input @error('jumlah_bayar') border-rose-400 @enderror" placeholder="0">
                    <x-field-error name="jumlah_bayar" />
                </div>
                <div class="flex items-center justify-between border-t border-slate-100 pt-3">
                    <dt class="text-slate-500">Kembalian</dt>
                    <dd id="cart-change" class="font-semibold text-emerald-700">Rp 0</dd>
                </div>
            </dl>

            <button type="submit" class="btn-primary mt-5 w-full">Simpan Transaksi</button>
        </aside>
    </form>

    @push('scripts')
        <script>
            (function () {
                const medicines = @json($medicineOptions);
                const oldItems = @json(old('items', []));

                const map = new Map(medicines.map((m) => [m.id, m]));
                const cart = new Map();

                const body = document.getElementById('cart-body');
                const hiddenBox = document.getElementById('cart-items');
                const totalEl = document.getElementById('cart-total');
                const changeEl = document.getElementById('cart-change');
                const payEl = document.getElementById('jumlah_bayar');
                const selectEl = document.getElementById('medicine_id');
                const qtyEl = document.getElementById('jumlah');

                const rupiah = (n) => 'Rp ' + (Number(n) || 0).toLocaleString('id-ID');

                function total() {
                    let sum = 0;
                    cart.forEach((qty, id) => { sum += map.get(id).harga * qty; });
                    return sum;
                }

                function syncHidden() {
                    hiddenBox.innerHTML = '';
                    let i = 0;
                    cart.forEach((qty, id) => {
                        hiddenBox.insertAdjacentHTML('beforeend',
                            `<input type="hidden" name="items[${i}][medicine_id]" value="${id}">` +
                            `<input type="hidden" name="items[${i}][jumlah]" value="${qty}">`);
                        i += 1;
                    });
                }

                function updateSummary() {
                    const sum = total();
                    totalEl.textContent = rupiah(sum);
                    const pay = parseInt(payEl.value || '0', 10);
                    changeEl.textContent = rupiah(Math.max(pay - sum, 0));
                    syncHidden();
                }

                function render() {
                    body.innerHTML = '';

                    if (cart.size === 0) {
                        body.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Pilih obat lalu klik Tambah.</td></tr>';
                        updateSummary();
                        return;
                    }

                    cart.forEach((qty, id) => {
                        const m = map.get(id);
                        const tr = document.createElement('tr');
                        tr.innerHTML =
                            `<td class="px-4 py-3"><p class="font-semibold text-slate-800">${m.nama}</p><p class="text-xs text-slate-400">sisa stok ${m.stok}</p></td>` +
                            `<td class="px-4 py-3 text-slate-600">${rupiah(m.harga)}</td>` +
                            `<td class="px-4 py-3"><input type="number" data-qty="${id}" min="1" max="${m.stok}" value="${qty}" class="form-input w-20"></td>` +
                            `<td class="px-4 py-3 font-medium text-slate-800" data-subtotal="${id}">${rupiah(m.harga * qty)}</td>` +
                            `<td class="px-4 py-3 text-right"><button type="button" data-remove="${id}" class="btn-danger btn-sm">Hapus</button></td>`;
                        body.appendChild(tr);
                    });

                    updateSummary();
                }

                document.getElementById('add-item').addEventListener('click', function () {
                    const id = parseInt(selectEl.value, 10);
                    if (!id || !map.has(id)) {
                        alert('Pilih obat terlebih dahulu.');
                        return;
                    }

                    const m = map.get(id);
                    const add = Math.max(parseInt(qtyEl.value || '1', 10), 1);
                    const current = cart.get(id) || 0;
                    const next = current + add;

                    if (next > m.stok) {
                        alert(`Stok ${m.nama} hanya ${m.stok}.`);
                        return;
                    }

                    cart.set(id, next);
                    selectEl.value = '';
                    qtyEl.value = '1';
                    render();
                });

                body.addEventListener('click', function (event) {
                    const id = event.target.getAttribute('data-remove');
                    if (id) {
                        cart.delete(parseInt(id, 10));
                        render();
                    }
                });

                body.addEventListener('input', function (event) {
                    const input = event.target.closest('input[data-qty]');
                    if (!input) {
                        return;
                    }

                    const id = parseInt(input.getAttribute('data-qty'), 10);
                    const m = map.get(id);
                    let qty = parseInt(input.value || '1', 10);

                    if (qty < 1) { qty = 1; }
                    if (qty > m.stok) {
                        qty = m.stok;
                        alert(`Stok ${m.nama} hanya ${m.stok}.`);
                    }

                    input.value = qty;
                    cart.set(id, qty);
                    const cell = body.querySelector(`[data-subtotal="${id}"]`);
                    if (cell) { cell.textContent = rupiah(m.harga * qty); }
                    updateSummary();
                });

                payEl.addEventListener('input', updateSummary);

                // Pulihkan keranjang saat validasi server gagal (old input).
                oldItems.forEach((item) => {
                    const id = parseInt(item.medicine_id, 10);
                    const qty = parseInt(item.jumlah, 10);
                    if (map.has(id) && qty > 0) {
                        cart.set(id, Math.min(qty, map.get(id).stok));
                    }
                });

                render();
            })();
        </script>
    @endpush
@endsection
