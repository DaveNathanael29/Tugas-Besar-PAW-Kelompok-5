@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Selamat datang kembali</p>
            <h1 class="mt-2 text-2xl font-bold text-slate-900">Masuk ke akun Anda</h1>
            <p class="mt-1 text-sm text-slate-500">Gunakan akun Pemilik atau Staf Apotek Rizqina Farma.</p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="form-label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    class="form-input @error('email') border-rose-400 focus:border-rose-500 focus:ring-rose-500/30 @enderror"
                    placeholder="nama@rizqinafarma.test">
                <x-field-error name="email" />
            </div>

            <div>
                <label for="password" class="form-label">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                    class="form-input @error('password') border-rose-400 focus:border-rose-500 focus:ring-rose-500/30 @enderror"
                    placeholder="Masukkan password">
                <x-field-error name="password" />
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                Ingat saya
            </label>

            <button type="submit" class="btn-primary w-full">Masuk</button>
        </form>

        <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4">
            <p class="text-xs font-semibold text-slate-700">Akun demo (seeder)</p>
            <div class="mt-2 space-y-1.5 text-xs text-slate-600">
                <p><span class="font-medium text-slate-800">Pemilik:</span> pemilik@rizqinafarma.test / pemilik123</p>
                <p><span class="font-medium text-slate-800">Staf:</span> staf@rizqinafarma.test / staf123</p>
                <p><span class="font-medium text-slate-800">Staf 2:</span> staf2@rizqinafarma.test / staf123</p>
            </div>
        </div>

        <div class="mt-5 text-center">
            <a href="{{ route('home') }}" class="text-sm font-medium text-slate-500 transition hover:text-emerald-700">
                &larr; Kembali ke katalog obat
            </a>
        </div>
    </div>
@endsection
