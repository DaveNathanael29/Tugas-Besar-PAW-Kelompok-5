<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') &middot; {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full font-sans text-slate-800 antialiased">
    <div id="sidebar-overlay" class="fixed inset-0 z-20 hidden bg-slate-900/60 backdrop-blur-sm lg:hidden"></div>

    @include('partials.sidebar')

    <div class="lg:pl-64">
        @include('partials.topbar')

        <main class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
            @include('partials.flash')
            @yield('content')
        </main>

        <footer class="mx-auto w-full max-w-7xl px-4 pb-8 text-xs text-slate-400 sm:px-6 lg:px-8">
            &copy; {{ date('Y') }} {{ config('app.name') }} &mdash; Sistem Informasi Pengelolaan Stok &amp; Penjualan
        </footer>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');

            const openSidebar = () => {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            };

            const closeSidebar = () => {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            };

            document.querySelectorAll('[data-sidebar-toggle]').forEach((button) => {
                button.addEventListener('click', openSidebar);
            });

            document.querySelectorAll('[data-sidebar-close]').forEach((button) => {
                button.addEventListener('click', closeSidebar);
            });

            overlay?.addEventListener('click', closeSidebar);

            document.querySelectorAll('#sidebar a').forEach((link) => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 1024) {
                        closeSidebar();
                    }
                });
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
