@php
    $isEdit = $medicine->exists;
@endphp

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="kode_obat" class="form-label">Kode Obat <span class="text-rose-500">*</span></label>
        <input id="kode_obat" name="kode_obat" type="text" value="{{ old('kode_obat', $medicine->kode_obat) }}"
            class="form-input font-mono uppercase @error('kode_obat') border-rose-400 @enderror" placeholder="OBT-001" required>
        <x-field-error name="kode_obat" />
    </div>

    <div>
        <label for="nama_obat" class="form-label">Nama Obat <span class="text-rose-500">*</span></label>
        <input id="nama_obat" name="nama_obat" type="text" value="{{ old('nama_obat', $medicine->nama_obat) }}"
            class="form-input @error('nama_obat') border-rose-400 @enderror" placeholder="Paracetamol 500 mg" required>
        <x-field-error name="nama_obat" />
    </div>

    <div>
        <label for="category_id" class="form-label">Kategori <span class="text-rose-500">*</span></label>
        <select id="category_id" name="category_id" class="form-select @error('category_id') border-rose-400 @enderror" required>
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $medicine->category_id) == $category->id)>
                    {{ $category->nama_kategori }}
                </option>
            @endforeach
        </select>
        <x-field-error name="category_id" />
    </div>

    <div>
        <label for="supplier_id" class="form-label">Pemasok</label>
        <select id="supplier_id" name="supplier_id" class="form-select @error('supplier_id') border-rose-400 @enderror">
            <option value="">Tanpa pemasok</option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected(old('supplier_id', $medicine->supplier_id) == $supplier->id)>
                    {{ $supplier->nama_pemasok }}
                </option>
            @endforeach
        </select>
        <x-field-error name="supplier_id" />
    </div>

    <div>
        <label for="jenis_obat" class="form-label">Jenis Obat <span class="text-rose-500">*</span></label>
        <select id="jenis_obat" name="jenis_obat" class="form-select" required>
            @foreach ([
                \App\Models\Medicine::JENIS_BEBAS => 'Bebas',
                \App\Models\Medicine::JENIS_BEBAS_TERBATAS => 'Bebas Terbatas',
                \App\Models\Medicine::JENIS_KERAS => 'Keras',
            ] as $value => $label)
                <option value="{{ $value }}" @selected(old('jenis_obat', $medicine->jenis_obat ?: \App\Models\Medicine::JENIS_BEBAS) === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        <x-field-error name="jenis_obat" />
    </div>

    <div>
        <label for="satuan" class="form-label">Satuan <span class="text-rose-500">*</span></label>
        <input id="satuan" name="satuan" type="text" value="{{ old('satuan', $medicine->satuan ?: 'Strip') }}"
            class="form-input @error('satuan') border-rose-400 @enderror" placeholder="Strip / Botol / Tube" required>
        <x-field-error name="satuan" />
    </div>

    <div>
        <label for="harga_beli" class="form-label">Harga Beli (Rp)</label>
        <input id="harga_beli" name="harga_beli" type="number" min="0" value="{{ old('harga_beli', $medicine->harga_beli ?? 0) }}"
            class="form-input @error('harga_beli') border-rose-400 @enderror">
        <x-field-error name="harga_beli" />
    </div>

    <div>
        <label for="harga_jual" class="form-label">Harga Jual (Rp) <span class="text-rose-500">*</span></label>
        <input id="harga_jual" name="harga_jual" type="number" min="0" value="{{ old('harga_jual', $medicine->harga_jual) }}"
            class="form-input @error('harga_jual') border-rose-400 @enderror" required>
        <x-field-error name="harga_jual" />
    </div>

    <div>
        <label for="stok" class="form-label">Stok <span class="text-rose-500">*</span></label>
        <input id="stok" name="stok" type="number" min="0" value="{{ old('stok', $medicine->stok ?? 0) }}"
            class="form-input @error('stok') border-rose-400 @enderror" required>
        <p class="mt-1 text-xs text-slate-400">Tidak boleh minus.</p>
        <x-field-error name="stok" />
    </div>

    <div>
        <label for="stok_minimum" class="form-label">Stok Minimum <span class="text-rose-500">*</span></label>
        <input id="stok_minimum" name="stok_minimum" type="number" min="0" value="{{ old('stok_minimum', $medicine->stok_minimum ?? 10) }}"
            class="form-input @error('stok_minimum') border-rose-400 @enderror" required>
        <p class="mt-1 text-xs text-slate-400">Batas peringatan stok menipis.</p>
        <x-field-error name="stok_minimum" />
    </div>

    <div>
        <label for="tanggal_kedaluwarsa" class="form-label">Tanggal Kedaluwarsa <span class="text-rose-500">*</span></label>
        <input id="tanggal_kedaluwarsa" name="tanggal_kedaluwarsa" type="date"
            value="{{ old('tanggal_kedaluwarsa', $medicine->tanggal_kedaluwarsa?->format('Y-m-d')) }}"
            class="form-input @error('tanggal_kedaluwarsa') border-rose-400 @enderror" required>
        <x-field-error name="tanggal_kedaluwarsa" />
    </div>

    <div class="sm:col-span-2">
        <label for="deskripsi" class="form-label">Deskripsi / Indikasi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" class="form-textarea @error('deskripsi') border-rose-400 @enderror"
            placeholder="Keterangan singkat obat (opsional)">{{ old('deskripsi', $medicine->deskripsi) }}</textarea>
        <x-field-error name="deskripsi" />
    </div>
</div>
