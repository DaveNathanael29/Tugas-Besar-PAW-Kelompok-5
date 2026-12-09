<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk') &middot; {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans text-slate-800 antialiased">
    <div class="flex min-h-full">
        <div class="hidden w-1/2 flex-col justify-between bg-gradient-to-br from-emerald-700 via-emerald-800 to-slate-900 p-12 text-white lg:flex">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/15 text-sm font-black">RF</span>
                <span>
                    <span class="block text-sm font-bold">Apotek Rizqina Farma</span>
                    <span class="block text-xs text-emerald-200">Sistem Stok &amp; Penjualan</span>
                </span>
            </a>

            <div class="max-w-md">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-300">Sistem Informasi Apotek</p>
                <h1 class="mt-4 text-3xl font-bold leading-tight">Kelola stok dan penjualan apotek dalam satu tempat.</h1>
                <p class="mt-4 text-sm leading-relaxed text-emerald-100/80">
                    Stok berkurang otomatis saat penjualan, obat mendekati kedaluwarsa terpantau,
                    dan laporan harian siap dilihat pemilik kapan saja.
                </p>
                <ul class="mt-8 space-y-3 text-sm text-emerald-50/90">
                    <li class="flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span> Dua peran: Pemilik &amp; Staf</li>
                    <li class="flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span> Peringatan stok menipis &amp; kedaluwarsa</li>
                    <li class="flex items-center gap-3"><span class="h-1.5 w-1.5 rounded-full bg-emerald-300"></span> Laporan penjualan &amp; export</li>
                </ul>
            </div>

            <p class="text-xs text-emerald-200/60">&copy; {{ date('Y') }} Apotek Rizqina Farma</p>
        </div>

        <div class="flex w-full items-center justify-center px-4 py-10 lg:w-1/2">
            <div class="w-full max-w-md">
                <div class="mb-6 flex items-center gap-3 lg:hidden">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-600 text-sm font-black text-white">RF</span>
                    <div>
                        <p class="text-sm font-bold text-slate-900">Apotek Rizqina Farma</p>
                        <p class="text-xs text-slate-500">Sistem Stok &amp; Penjualan</p>
                    </div>
                </div>

                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
