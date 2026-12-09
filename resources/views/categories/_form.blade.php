<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="nama_kategori" class="form-label">Nama Kategori <span class="text-rose-500">*</span></label>
        <input id="nama_kategori" name="nama_kategori" type="text" value="{{ old('nama_kategori', $category->nama_kategori) }}"
            class="form-input @error('nama_kategori') border-rose-400 @enderror" placeholder="Analgesik" required>
        <x-field-error name="nama_kategori" />
    </div>

    <div>
        <label for="slug" class="form-label">Slug <span class="text-rose-500">*</span></label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $category->slug) }}"
            class="form-input font-mono @error('slug') border-rose-400 @enderror" placeholder="analgesik" required>
        <p class="mt-1 text-xs text-slate-400">Contoh: obat-keras, vitamin-suplemen.</p>
        <x-field-error name="slug" />
    </div>

    <div class="sm:col-span-2">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" class="form-textarea @error('deskripsi') border-rose-400 @enderror"
            placeholder="Keterangan kategori (opsional)">{{ old('deskripsi', $category->deskripsi) }}</textarea>
        <x-field-error name="deskripsi" />
    </div>
</div>
