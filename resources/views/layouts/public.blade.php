<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Katalog Obat') &middot; {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col font-sans text-slate-800 antialiased">
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex h-16 w-full max-w-6xl items-center gap-3 px-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-sm font-black text-white">RF</span>
                <span class="leading-tight">
                    <span class="block text-sm font-bold text-slate-900">Apotek Rizqina Farma</span>
                    <span class="block text-[11px] text-slate-500">Katalog Obat Bebas</span>
                </span>
            </a>

            <nav class="ml-auto flex items-center gap-2">
                <a href="{{ route('home') }}" class="hidden rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 sm:inline-flex">
                    Katalog
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary btn-sm">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-primary btn-sm">Masuk</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex w-full max-w-6xl flex-col gap-2 px-4 py-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-6">
            <p>&copy; {{ date('Y') }} Apotek Rizqina Farma. Semua harga dalam Rupiah.</p>
            <p>Halaman publik &mdash; hanya menampilkan obat bebas &amp; bebas terbatas.</p>
        </div>
    </footer>
</body>
</html>
