@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <x-page-header title="Profil Saya" subtitle="Informasi akun yang sedang login dan pengaturan keamanan password." />

    <div class="grid gap-6 lg:grid-cols-5">
        <section class="card p-6 lg:col-span-2">
            <div class="flex items-center gap-4 border-b border-slate-200 pb-5">
                <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-lg font-black text-white">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </span>
                <div class="min-w-0">
                    <h2 class="truncate text-base font-bold text-slate-900">{{ $user->name }}</h2>
                    <div class="mt-1 flex flex-wrap items-center gap-2">
                        @if ($user->isPemilik())
                            <x-badge tone="emerald">Pemilik</x-badge>
                        @else
                            <x-badge tone="sky">Staf</x-badge>
                        @endif

                        @if ($user->is_active)
                            <x-badge tone="emerald">Aktif</x-badge>
                        @else
                            <x-badge tone="rose">Nonaktif</x-badge>
                        @endif
                    </div>
                </div>
            </div>

            <dl class="mt-5 space-y-4 text-sm">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Nama Lengkap</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $user->name }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Email</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $user->email }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Peran</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ ucfirst($user->role) }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wider text-slate-400">Nomor Telepon</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $user->telepon ?: '-' }}</dd>
                </div>
            </dl>

            <p class="mt-6 rounded-xl bg-slate-50 px-4 py-3 text-xs text-slate-500">
                Perubahan data identitas akun (nama, email, peran, atau nomor telepon) hanya dapat dilakukan oleh Pemilik melalui menu Pengguna.
            </p>
        </section>

        <section class="card p-6 lg:col-span-3">
            <div class="border-b border-slate-200 pb-4">
                <h2 class="text-base font-bold text-slate-900">Ganti Password</h2>
                <p class="mt-1 text-sm text-slate-500">Gunakan password minimal 8 karakter yang sulit ditebak.</p>
            </div>

            <form method="POST" action="{{ route('profile.password') }}" class="mt-5 space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="current_password" class="form-label">Password Saat Ini <span class="text-rose-500">*</span></label>
                    <input id="current_password" name="current_password" type="password"
                        autocomplete="current-password"
                        class="form-input @error('current_password') border-rose-400 @enderror"
                        placeholder="Masukkan password saat ini" required>
                    <x-field-error name="current_password" />
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="password" class="form-label">Password Baru <span class="text-rose-500">*</span></label>
                        <input id="password" name="password" type="password"
                            autocomplete="new-password" minlength="8"
                            class="form-input @error('password') border-rose-400 @enderror"
                            placeholder="Minimal 8 karakter" required>
                        <x-field-error name="password" />
                    </div>

                    <div>
                        <label for="password_confirmation" class="form-label">Konfirmasi Password Baru <span class="text-rose-500">*</span></label>
                        <input id="password_confirmation" name="password_confirmation" type="password"
                            autocomplete="new-password" minlength="8"
                            class="form-input @error('password_confirmation') border-rose-400 @enderror"
                            placeholder="Ulangi password baru" required>
                        <x-field-error name="password_confirmation" />
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-200 pt-5">
                    <a href="{{ route('dashboard') }}" class="btn-secondary">Kembali</a>
                    <button type="submit" class="btn-primary">Simpan Password</button>
                </div>
            </form>
        </section>
    </div>
@endsection
