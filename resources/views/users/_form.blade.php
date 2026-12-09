@php
    $isEdit = $user->exists;
@endphp

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="name" class="form-label">Nama Lengkap <span class="text-rose-500">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
            class="form-input @error('name') border-rose-400 @enderror" placeholder="Nama pengguna" required>
        <x-field-error name="name" />
    </div>

    <div>
        <label for="email" class="form-label">Email <span class="text-rose-500">*</span></label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
            class="form-input @error('email') border-rose-400 @enderror" placeholder="nama@rizqinafarma.test" required>
        <x-field-error name="email" />
    </div>

    <div>
        <label for="role" class="form-label">Peran <span class="text-rose-500">*</span></label>
        <select id="role" name="role" class="form-select @error('role') border-rose-400 @enderror" required>
            <option value="{{ \App\Models\User::ROLE_STAF }}" @selected(old('role', $user->role ?: \App\Models\User::ROLE_STAF) === \App\Models\User::ROLE_STAF)>Staf</option>
            <option value="{{ \App\Models\User::ROLE_PEMILIK }}" @selected(old('role', $user->role) === \App\Models\User::ROLE_PEMILIK)>Pemilik</option>
        </select>
        <x-field-error name="role" />
    </div>

    <div>
        <label for="telepon" class="form-label">Telepon</label>
        <input id="telepon" name="telepon" type="text" value="{{ old('telepon', $user->telepon) }}"
            class="form-input @error('telepon') border-rose-400 @enderror" placeholder="08xxxxxxxxxx">
        <x-field-error name="telepon" />
    </div>

    <div>
        <label for="password" class="form-label">Password {{ $isEdit ? '(opsional)' : '' }} @if (! $isEdit)<span class="text-rose-500">*</span>@endif</label>
        <input id="password" name="password" type="password" {{ $isEdit ? '' : 'required' }}
            class="form-input @error('password') border-rose-400 @enderror"
            placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 6 karakter' }}">
        <x-field-error name="password" />
    </div>

    <div>
        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password"
            class="form-input" placeholder="Ulangi password">
    </div>

    <div class="sm:col-span-2">
        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true))
                class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
            Akun aktif (dapat login)
        </label>
    </div>
</div>
