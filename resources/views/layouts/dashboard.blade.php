<!doctype html>
<html lang="{{ app()->getLocale() }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — KLIK UNUSA</title>
    <script>
        try {
            const theme = localStorage.getItem('klik-theme') || @json(auth()->user()?->preferred_theme ?? 'light');
            document.documentElement.classList.toggle('dark', theme === 'dark');
        } catch (_) {}
        try {
            document.documentElement.classList.toggle('sidebar-collapsed', localStorage.getItem('klik-sidebar-collapsed') === 'true');
        } catch (_) {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-authenticated="{{ auth()->check() ? '1' : '0' }}" class="min-h-full bg-[#f3f6f8] font-sans text-slate-800 antialiased dark:bg-slate-950 dark:text-slate-100" x-data="dashboardLayout" x-effect="document.documentElement.classList.toggle('sidebar-collapsed', sidebarCollapsed)">
    <div class="dashboard-ui min-h-screen">
        <button x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" aria-label="{{ __('Tutup menu') }}"></button>
    <aside id="dashboard-sidebar" :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', sidebarCollapsed ? 'w-[250px] px-4 lg:w-14 lg:px-1.5' : 'w-[250px] px-4']" class="fixed inset-y-0 left-0 z-50 flex w-[250px] flex-col overflow-y-auto border-r border-slate-200 bg-white px-4 py-6 text-slate-800 transition-none dark:border-slate-800 dark:bg-slate-900 dark:text-white">
        <a href="{{ route('home') }}" aria-label="KLIK UNUSA" :title="sidebarCollapsed ? $el.getAttribute('aria-label') : null" :class="sidebarCollapsed ? 'justify-center px-0' : 'gap-3 px-2'" class="dashboard-brand flex items-center gap-3 px-2">
            <span :class="sidebarCollapsed ? 'size-9' : 'size-11'" class="dashboard-brand-icon grid size-11 shrink-0 place-items-center rounded-xl bg-[#0f8a7e] text-white"><x-icon name="heart-pulse" class="size-6" /></span>
            <span x-show="!sidebarCollapsed" class="dashboard-brand-label"><strong class="block text-[13px] font-semibold tracking-[.06em]">KLIK UNUSA</strong><small class="text-[11px] text-slate-500 dark:text-slate-400">{{ __('Klinik Pratama') }}</small></span>
            </a>
        <p x-show="!sidebarCollapsed" class="sidebar-section-heading mb-3 mt-9 px-3 text-[9px] font-semibold uppercase tracking-[.1em] text-slate-400 dark:text-slate-500">{{ __('Menu') }}</p>
        <nav class="flex flex-col gap-1" aria-label="{{ __('Navigasi dashboard') }}">
                @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" aria-label="{{ __('Dashboard') }}" :title="sidebarCollapsed ? $el.getAttribute('aria-label') : null" :class="sidebarCollapsed ? 'is-collapsed' : ''" class="dashboard-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}"><x-icon name="home" /> {{ __('Dashboard') }}</a>
                <p x-show="!sidebarCollapsed" class="sidebar-section-heading mb-2 mt-6 px-3 text-[9px] font-semibold uppercase tracking-[.1em] text-slate-400 dark:text-slate-500">{{ __('Operasional') }}</p>
                <a href="{{ route('admin.content.edit') }}" aria-label="{{ __('Konten Klinik') }}" :title="sidebarCollapsed ? $el.getAttribute('aria-label') : null" :class="sidebarCollapsed ? 'is-collapsed' : ''" class="dashboard-link {{ request()->routeIs('admin.content.*') ? 'is-active' : '' }}"><x-icon name="building" /> {{ __('Konten Klinik') }}</a>
                <a href="{{ route('admin.services.index') }}" aria-label="{{ __('Layanan Medis') }}" :title="sidebarCollapsed ? $el.getAttribute('aria-label') : null" :class="sidebarCollapsed ? 'is-collapsed' : ''" class="dashboard-link {{ request()->routeIs('admin.services.*') ? 'is-active' : '' }}"><x-icon name="heart-pulse" /> {{ __('Layanan Medis') }}</a>
                <a href="{{ route('admin.facilities.index') }}" aria-label="{{ __('Fasilitas') }}" :title="sidebarCollapsed ? $el.getAttribute('aria-label') : null" :class="sidebarCollapsed ? 'is-collapsed' : ''" class="dashboard-link {{ request()->routeIs('admin.facilities.*') ? 'is-active' : '' }}"><x-icon name="building" /> {{ __('Fasilitas') }}</a>
                <a href="{{ route('admin.opening-hours.edit') }}" aria-label="{{ __('Jam Pelayanan') }}" :title="sidebarCollapsed ? $el.getAttribute('aria-label') : null" :class="sidebarCollapsed ? 'is-collapsed' : ''" class="dashboard-link {{ request()->routeIs('admin.opening-hours.*') ? 'is-active' : '' }}"><x-icon name="clock-3" /> {{ __('Jam Pelayanan') }}</a>
                <a href="{{ route('admin.promos.index') }}" aria-label="{{ __('Promo & Banner') }}" :title="sidebarCollapsed ? $el.getAttribute('aria-label') : null" :class="sidebarCollapsed ? 'is-collapsed' : ''" class="dashboard-link {{ request()->routeIs('admin.promos.*') ? 'is-active' : '' }}"><x-icon name="megaphone" /> {{ __('Promo & Banner') }}</a>
                    @if (auth()->user()->role === 'super_admin')
                    <p x-show="!sidebarCollapsed" class="sidebar-section-heading mb-2 mt-6 px-3 text-[9px] font-semibold uppercase tracking-[.1em] text-slate-400 dark:text-slate-500">{{ __('Administrasi') }}</p>
                    <a href="{{ route('admin.accounts.index') }}" aria-label="{{ __('Kelola Akun') }}" :title="sidebarCollapsed ? $el.getAttribute('aria-label') : null" :class="sidebarCollapsed ? 'is-collapsed' : ''" class="dashboard-link {{ request()->routeIs('admin.accounts.*') ? 'is-active' : '' }}"><x-icon name="users" /> {{ __('Kelola Akun') }}</a>
                    <a href="{{ route('admin.settings.edit') }}" aria-label="{{ __('Konfigurasi Sistem') }}" :title="sidebarCollapsed ? $el.getAttribute('aria-label') : null" :class="sidebarCollapsed ? 'is-collapsed' : ''" class="dashboard-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}"><x-icon name="settings" /> {{ __('Konfigurasi Sistem') }}</a>
                    @endif
                @else
                <a href="{{ route('doctor.dashboard') }}" aria-label="{{ __('Dashboard') }}" :title="sidebarCollapsed ? $el.getAttribute('aria-label') : null" :class="sidebarCollapsed ? 'is-collapsed' : ''" class="dashboard-link {{ request()->routeIs('doctor.dashboard') ? 'is-active' : '' }}"><x-icon name="home" /> {{ __('Dashboard') }}</a>
                <p x-show="!sidebarCollapsed" class="sidebar-section-heading mb-2 mt-6 px-3 text-[9px] font-semibold uppercase tracking-[.1em] text-slate-400 dark:text-slate-500">{{ __('Layanan dokter') }}</p>
                <a href="{{ route('doctor.records.index') }}" aria-label="{{ __('Rekam Medis') }}" :title="sidebarCollapsed ? $el.getAttribute('aria-label') : null" :class="sidebarCollapsed ? 'is-collapsed' : ''" class="dashboard-link {{ request()->routeIs('doctor.records.*') ? 'is-active' : '' }}"><x-icon name="clipboard-heart" /> {{ __('Rekam Medis') }}</a>
                <a href="{{ route('doctor.schedules.index') }}" aria-label="{{ __('Jadwal Praktik') }}" :title="sidebarCollapsed ? $el.getAttribute('aria-label') : null" :class="sidebarCollapsed ? 'is-collapsed' : ''" class="dashboard-link {{ request()->routeIs('doctor.schedules.*') ? 'is-active' : '' }}"><x-icon name="calendar" /> {{ __('Jadwal Praktik') }}</a>
                <a href="{{ route('doctor.reports.index') }}" aria-label="{{ __('Laporan Pasien') }}" :title="sidebarCollapsed ? $el.getAttribute('aria-label') : null" :class="sidebarCollapsed ? 'is-collapsed' : ''" class="dashboard-link {{ request()->routeIs('doctor.reports.*') ? 'is-active' : '' }}"><x-icon name="bar-chart" /> {{ __('Laporan Pasien') }}</a>
                @endif
            </nav>
        <div class="mt-auto border-t border-slate-200 pt-4 dark:border-slate-800">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button aria-label="{{ __('Keluar') }}" :title="sidebarCollapsed ? $el.getAttribute('aria-label') : null" class="flex min-h-11 w-full items-center justify-center gap-2 rounded-lg border border-rose-200 px-3 text-sm font-semibold text-rose-600 transition hover:bg-rose-50 dark:border-rose-900 dark:hover:bg-rose-950/40">
                    <x-icon name="log-out" class="size-4" /><span x-show="!sidebarCollapsed" class="dashboard-logout-label">{{ __('Keluar') }}</span>
                </button>
            </form>
        </div>
        </aside>

    <div id="dashboard-content" :class="sidebarCollapsed ? 'lg:pl-14' : 'lg:pl-[250px]'" class="lg:pl-[250px]">
        <header class="flex min-h-[76px] items-center justify-between gap-2 bg-[#35ad94] px-4 text-white sm:gap-3 sm:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button
                    @click="toggleSidebar()"
                    :aria-expanded="(window.matchMedia('(min-width: 1024px)').matches ? !sidebarCollapsed : sidebarOpen).toString()"
                    :aria-label="(window.matchMedia('(min-width: 1024px)').matches ? !sidebarCollapsed : sidebarOpen) ? $el.dataset.labelOpen : $el.dataset.labelClosed"
                    aria-controls="dashboard-sidebar"
                    data-label-open="{{ __('Tutup menu') }}"
                    data-label-closed="{{ __('Buka menu') }}"
                    class="grid size-11 shrink-0 place-items-center rounded-lg transition hover:bg-white/15 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
                >
                    <span x-show="window.matchMedia('(min-width: 1024px)').matches ? sidebarCollapsed : !sidebarOpen" x-cloak><x-icon name="menu" /></span>
                    <span x-show="window.matchMedia('(min-width: 1024px)').matches ? !sidebarCollapsed : sidebarOpen" x-cloak><x-icon name="x" /></span>
                </button>
                <p class="hidden text-sm font-semibold text-white/90 lg:block">{{ __('Sistem Informasi Klinik') }}</p>
                </div>
            <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                <span class="hidden text-[13px] font-semibold sm:block">{{ __('Hai, :name', ['name' => auth()->user()->name]) }}</span>
                <nav class="flex items-center rounded-full bg-white/10 p-1" aria-label="{{ __('Bahasa') }}">
                    <a href="{{ route('lang.switch', 'id') }}" @class(['rounded-full px-2.5 py-1 text-[11px] font-semibold transition', 'bg-white text-[#0f766e]' => app()->getLocale() === 'id', 'text-white/80 hover:bg-white/10' => app()->getLocale() !== 'id']) @if (app()->getLocale() === 'id') aria-current="true" @endif title="Bahasa Indonesia">ID</a>
                    <a href="{{ route('lang.switch', 'en') }}" @class(['rounded-full px-2.5 py-1 text-[11px] font-semibold transition', 'bg-white text-[#0f766e]' => app()->getLocale() === 'en', 'text-white/80 hover:bg-white/10' => app()->getLocale() !== 'en']) @if (app()->getLocale() === 'en') aria-current="true" @endif title="English">EN</a>
                </nav>
                <button @click="$store.theme.toggle()" class="grid size-11 shrink-0 place-items-center text-white transition-opacity hover:opacity-75 focus-visible:rounded-full focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" aria-label="{{ __('Ganti tema') }}" title="{{ __('Ganti tema') }}">
                    <x-icon name="sun" class="hidden dark:block" /><x-icon name="moon" class="dark:hidden" />
                </button>
                <a href="{{ route('home') }}" class="grid size-10 place-items-center rounded-full bg-white/15 text-[13px] font-semibold" aria-label="{{ __('Kembali ke website utama') }}">{{ mb_substr(auth()->user()->name, 0, 1) }}</a>
                </div>
            </header>
        <main class="mx-auto min-h-[calc(100vh-76px)] min-w-0 max-w-[1600px] px-4 pb-8 sm:px-7 lg:px-8" id="main-content">
            <div class="relative -mt-4 rounded-xl border border-slate-100 bg-white px-5 py-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:px-6">
                <h1 class="text-xl font-semibold text-[#23364d] dark:text-white">@yield('title', 'Dashboard')</h1>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">@yield('description', __('Panel pengelolaan KLIK Pratama UNUSA'))</p>
            </div>
            <div class="py-6 sm:py-7">
                @yield('content')
            </div>
            <footer class="flex flex-col gap-2 border-t border-slate-200 py-5 text-xs text-slate-500 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ now()->year }} KLIK UNUSA <span class="px-1">•</span> {{ __('Klinik Pratama UNUSA') }}</p>
                <a href="{{ route('home') }}" class="font-semibold text-[#0f8a7e] hover:text-[#073f3d]">{{ __('Lihat website klinik') }} <x-icon name="arrow-up-right" class="ml-1 inline size-3.5" /></a>
            </footer>
        </main>
        </div>
    </div>
    <x-toast />
</body>
</html>
