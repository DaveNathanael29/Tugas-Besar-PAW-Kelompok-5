<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="kode_pemasok" class="form-label">Kode Pemasok <span class="text-rose-500">*</span></label>
        <input id="kode_pemasok" name="kode_pemasok" type="text" value="{{ old('kode_pemasok', $supplier->kode_pemasok) }}"
            class="form-input font-mono uppercase @error('kode_pemasok') border-rose-400 @enderror" placeholder="SUP-001" required>
        <x-field-error name="kode_pemasok" />
    </div>

    <div>
        <label for="nama_pemasok" class="form-label">Nama Pemasok <span class="text-rose-500">*</span></label>
        <input id="nama_pemasok" name="nama_pemasok" type="text" value="{{ old('nama_pemasok', $supplier->nama_pemasok) }}"
            class="form-input @error('nama_pemasok') border-rose-400 @enderror" placeholder="PT Kimia Farma" required>
        <x-field-error name="nama_pemasok" />
    </div>

    <div>
        <label for="kontak_person" class="form-label">Kontak Person</label>
        <input id="kontak_person" name="kontak_person" type="text" value="{{ old('kontak_person', $supplier->kontak_person) }}"
            class="form-input @error('kontak_person') border-rose-400 @enderror" placeholder="Nama PIC">
        <x-field-error name="kontak_person" />
    </div>

    <div>
        <label for="telepon" class="form-label">Telepon</label>
        <input id="telepon" name="telepon" type="text" value="{{ old('telepon', $supplier->telepon) }}"
            class="form-input @error('telepon') border-rose-400 @enderror" placeholder="021-xxxxxxx">
        <x-field-error name="telepon" />
    </div>

    <div class="sm:col-span-2">
        <label for="alamat" class="form-label">Alamat</label>
        <textarea id="alamat" name="alamat" rows="3" class="form-textarea @error('alamat') border-rose-400 @enderror"
            placeholder="Alamat pemasok (opsional)">{{ old('alamat', $supplier->alamat) }}</textarea>
        <x-field-error name="alamat" />
    </div>
</div>
