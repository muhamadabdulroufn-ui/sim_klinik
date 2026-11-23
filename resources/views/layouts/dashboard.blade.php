<!doctype html>
<html lang="{{ app()->getLocale() }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — KLIK UNUSA</title>
    <script>
        try {
            const theme = localStorage.getItem('klik-theme');
            document.documentElement.classList.toggle('dark', theme ? theme === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches);
        } catch (_) {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#f4f8f7] font-sans text-slate-800 antialiased dark:bg-slate-950 dark:text-slate-100" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen">
        <button x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" aria-label="Tutup menu"></button>
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed inset-y-0 left-0 z-50 flex w-[272px] flex-col bg-[#073f3d] px-5 py-6 text-white transition-transform duration-200">
            <a href="{{ route('home') }}" class="flex items-center gap-3 px-2">
                <span class="grid size-11 place-items-center rounded-2xl bg-white/10 text-[#79d4c6]"><x-icon name="heart-pulse" class="size-6" /></span>
                <span><strong class="block text-lg font-extrabold tracking-tight">KLIK UNUSA</strong><small class="text-xs text-white/60">Klinik Pratama</small></span>
            </a>
            <p class="mb-3 mt-10 px-3 text-[10px] font-bold uppercase tracking-[.2em] text-white/40">Menu utama</p>
            <nav class="flex flex-col gap-1">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="dashboard-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}"><x-icon name="home" /> Ringkasan</a>
                    <a href="{{ route('admin.content.edit') }}" class="dashboard-link {{ request()->routeIs('admin.content.*') ? 'is-active' : '' }}"><x-icon name="building" /> Konten Utama</a>
                    <a href="{{ route('admin.services.index') }}" class="dashboard-link {{ request()->routeIs('admin.services.*') ? 'is-active' : '' }}"><x-icon name="heart-pulse" /> Layanan</a>
                    <a href="{{ route('admin.facilities.index') }}" class="dashboard-link {{ request()->routeIs('admin.facilities.*') ? 'is-active' : '' }}"><x-icon name="building" /> Fasilitas</a>
                    <a href="{{ route('admin.opening-hours.edit') }}" class="dashboard-link {{ request()->routeIs('admin.opening-hours.*') ? 'is-active' : '' }}"><x-icon name="clock-3" /> Jam Pelayanan</a>
                    <a href="{{ route('admin.promos.index') }}" class="dashboard-link {{ request()->routeIs('admin.promos.*') ? 'is-active' : '' }}"><x-icon name="megaphone" /> Promo & Banner</a>
                    @if (auth()->user()->role === 'super_admin')
                        <a href="{{ route('admin.accounts.index') }}" class="dashboard-link {{ request()->routeIs('admin.accounts.*') ? 'is-active' : '' }}"><x-icon name="users" /> Kelola Akun</a>
                        <a href="{{ route('admin.settings.edit') }}" class="dashboard-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}"><x-icon name="settings" /> Konfigurasi</a>
                    @endif
                @else
                    <a href="{{ route('doctor.dashboard') }}" class="dashboard-link {{ request()->routeIs('doctor.dashboard') ? 'is-active' : '' }}"><x-icon name="home" /> Ringkasan</a>
                    <a href="{{ route('doctor.queues.index') }}" class="dashboard-link {{ request()->routeIs('doctor.queues.*') ? 'is-active' : '' }}"><x-icon name="list-ordered" /> Antrean Pasien</a>
                    <a href="{{ route('doctor.records.index') }}" class="dashboard-link {{ request()->routeIs('doctor.records.*') ? 'is-active' : '' }}"><x-icon name="clipboard-heart" /> Rekam Medis</a>
                    <a href="{{ route('doctor.schedules.index') }}" class="dashboard-link {{ request()->routeIs('doctor.schedules.*') ? 'is-active' : '' }}"><x-icon name="calendar" /> Jadwal Praktik</a>
                    <a href="{{ route('doctor.reports.index') }}" class="dashboard-link {{ request()->routeIs('doctor.reports.*') ? 'is-active' : '' }}"><x-icon name="bar-chart" /> Laporan & Ekspor</a>
                @endif
            </nav>
            <div class="mt-auto rounded-2xl border border-white/10 bg-white/[.06] p-4">
                <p class="font-bold">{{ auth()->user()->name }}</p>
                <p class="mt-1 text-xs capitalize text-white/55">{{ str_replace('_', ' ', auth()->user()->role) }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button class="flex items-center gap-2 text-sm font-semibold text-white/80 hover:text-white"><x-icon name="log-out" class="size-4" /> Keluar</button>
                </form>
            </div>
        </aside>

        <div class="lg:pl-[272px]">
            <header class="sticky top-0 z-30 flex min-h-[76px] items-center justify-between gap-4 border-b border-slate-200/80 bg-white/85 px-4 backdrop-blur-xl dark:border-slate-800 dark:bg-slate-900/85 sm:px-8">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = !sidebarOpen" class="rounded-xl p-2 hover:bg-slate-100 dark:hover:bg-slate-800 lg:hidden" aria-label="Buka menu"><x-icon name="menu" /></button>
                    <div><h1 class="text-lg font-extrabold tracking-tight sm:text-xl">@yield('title', 'Ringkasan')</h1><p class="hidden text-xs text-slate-500 sm:block">@yield('description', 'Panel pengelolaan KLIK Pratama UNUSA')</p></div>
                </div>
                <div class="flex items-center gap-2">
                    <button @click="$store.theme.toggle()" class="rounded-xl border border-slate-200 p-2.5 hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800" aria-label="Ganti tema">
                        <x-icon name="sun" class="hidden dark:block" /><x-icon name="moon" class="dark:hidden" />
                    </button>
                    <a href="{{ route('home') }}" class="hidden rounded-xl border border-[#0f8a7e]/20 px-4 py-2.5 text-sm font-bold text-[#0f8a7e] hover:bg-[#0f8a7e]/5 sm:inline-flex">Lihat Website <x-icon name="arrow-up-right" class="ml-2 size-4" /></a>
                </div>
            </header>
            <main class="mx-auto max-w-7xl px-4 py-6 sm:px-8 sm:py-8">
                @yield('content')
            </main>
        </div>
    </div>
    <x-toast />
</body>
</html>
