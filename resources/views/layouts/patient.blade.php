<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('Area Pasien')) — Klinik Pratama UNUSA</title>
    <script>
        try {
            const theme = localStorage.getItem('klik-theme');
            document.documentElement.classList.toggle('dark', theme ? theme === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches);
        } catch (_) {}
    </script>

    <!-- Google Fonts: Plus Jakarta Sans, Inter, Instrument Serif -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Inter:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-color: #f4f9f7;
            color: #1e2f2b;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        html.dark body {
            background-color: #183a34;
            color: #f4faf8;
        }

        html.dark main :is(.bg-\[\#1a2d1d\], .dark\:bg-\[\#1a2d1d\]) {
            background-color: #224d44 !important;
            border-color: rgba(167, 243, 208, 0.22) !important;
        }
        html.dark main :is(.bg-forest, .dark\:bg-forest, .dark\:bg-forest\/70) {
            background-color: #183a34 !important;
        }

        .mobile-panel { max-height: 0; overflow: hidden; transition: max-height 0.35s cubic-bezier(0.4, 0, 0.2, 1); }
        .mobile-panel.is-open { max-height: 640px; }
    </style>
    @stack('head')
</head>
<body class="selection:bg-sprout selection:text-forest min-h-screen flex flex-col bg-bone text-onyx dark:bg-forest dark:text-bone transition-colors duration-300">

    <!-- ========================================================
         FLOATING PILL NAVBAR PASIEN (REFERENSI LANDING PAGE)
         ======================================================== -->
    <header class="absolute top-0 left-0 right-0 z-40 max-w-[1240px] mx-auto px-3 sm:px-4 pt-3.5 sm:pt-5">
        <nav class="w-full rounded-[22px] sm:rounded-[28px] bg-[#1e4d43]/95 border border-emerald-200/25 backdrop-blur-2xl px-3.5 sm:px-6 py-2.5 sm:py-3 flex items-center justify-between gap-2 shadow-[0_8px_32px_rgba(0,0,0,0.22)]">

            <!-- Brand Logo -->
            <a href="{{ route('member.dashboard') }}" class="flex items-center gap-2 sm:gap-2.5 group shrink-0 min-w-0">
                <x-clinic-logo iconClass="size-8 sm:size-9 text-sprout group-hover:scale-105 transition-transform shrink-0" />
                <div class="flex items-center gap-2 min-w-0">
                    <span class="sm:hidden font-display font-black text-white text-xs tracking-tight whitespace-nowrap">KLIK UNUSA</span>
                    <span class="hidden sm:inline font-display font-black text-white text-xs sm:text-sm tracking-tight whitespace-nowrap">KLINIK PRATAMA UNUSA</span>
                    <span class="hidden xl:inline-flex text-[10px] font-mono px-2 py-0.5 rounded-full bg-sprout text-forest font-bold whitespace-nowrap">
                        {{ __('AREA PASIEN') }}
                    </span>
                </div>
            </a>

            <!-- Desktop Menu Pasien -->
            <div class="hidden lg:flex items-center gap-2 text-sm font-semibold text-white">
                <a href="{{ route('member.dashboard') }}" class="rounded-full px-4 py-1.5 transition-all {{ request()->routeIs('member.dashboard') ? 'bg-sprout text-forest font-extrabold shadow-[0_0_16px_rgba(104,239,63,0.35)]' : 'text-white hover:bg-white/10 hover:text-sprout' }}">
                    {{ __('Dashboard') }}
                </a>
                <a href="{{ route('member.screening.history') }}" class="rounded-full px-4 py-1.5 transition-all {{ request()->routeIs('member.screening*') ? 'bg-sprout text-forest font-extrabold shadow-[0_0_16px_rgba(104,239,63,0.35)]' : 'text-white hover:bg-white/10 hover:text-sprout' }}">
                    {{ __('Riwayat Skrining') }}
                </a>
                <a href="{{ route('member.reviews') }}" class="rounded-full px-4 py-1.5 transition-all {{ request()->routeIs('member.reviews*') ? 'bg-sprout text-forest font-extrabold shadow-[0_0_16px_rgba(104,239,63,0.35)]' : 'text-white hover:bg-white/10 hover:text-sprout' }}">
                    {{ __('Ulasan Pelayanan') }}
                </a>
            </div>

            <!-- Right Controls: Language Switcher + Theme Toggle + Profile + Mobile Toggle -->
            <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                <!-- Language Switcher (Desktop/Tablet) -->
                <form method="POST" action="{{ route('locale.update') }}" class="hidden sm:inline-flex items-center rounded-full bg-moss/50 border border-fern/30 p-0.5 text-[11px] font-bold">
                    @csrf
                    <button
                        type="submit"
                        name="locale"
                        value="id"
                        class="rounded-full px-2.5 py-1 transition-colors cursor-pointer {{ app()->getLocale() === 'id' ? 'bg-sprout text-forest font-extrabold shadow-xs' : 'text-white/80 hover:text-white' }}"
                        aria-label="Bahasa Indonesia"
                    >ID</button>
                    <button
                        type="submit"
                        name="locale"
                        value="en"
                        class="rounded-full px-2.5 py-1 transition-colors cursor-pointer {{ app()->getLocale() === 'en' ? 'bg-sprout text-forest font-extrabold shadow-xs' : 'text-white/80 hover:text-white' }}"
                        aria-label="English"
                    >EN</button>
                </form>

                <!-- Light / Dark Mode Toggle (1 icon per mode) -->
                <button
                    type="button"
                    onclick="togglePatientTheme()"
                    class="size-9 rounded-full bg-moss/50 border border-fern/30 flex items-center justify-center text-white hover:bg-moss hover:text-sprout transition-colors cursor-pointer"
                    aria-label="Ganti tema terang/gelap"
                    title="Ganti tema terang / gelap"
                >
                    <span class="hidden dark:inline-flex text-amber-300">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                        </svg>
                    </span>
                    <span class="inline-flex dark:hidden">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                        </svg>
                    </span>
                </button>

                <!-- Identitas Pasien & Kontrol (Desktop) -->
                <div class="hidden sm:flex items-center gap-2">
                    <div class="hidden md:flex items-center rounded-[28px] bg-sprout px-4 py-2 shadow-[0_0_20px_rgba(104,239,63,0.35)]">
                        <strong class="text-xs font-extrabold text-forest max-w-[140px] truncate">{{ auth()->user()->name }}</strong>
                    </div>

                    <!-- Tombol Setting Profil (Ikon Gear) -->
                    <a
                        href="{{ route('member.profile') }}"
                        title="{{ __('Setting Profil') }}"
                        aria-label="{{ __('Setting Profil') }}"
                        class="size-9 rounded-full {{ request()->routeIs('member.profile*') ? 'bg-sprout text-forest border-sprout' : 'bg-moss/50 text-white hover:bg-moss hover:text-sprout border-fern/30' }} border flex items-center justify-center transition-colors"
                    >
                        <x-icon name="settings" class="size-4" />
                    </a>

                    <!-- Tombol Logout (Membuka Pop-Up Konfirmasi) -->
                    <button
                        type="button"
                        onclick="window.dispatchEvent(new CustomEvent('open-logout-modal'))"
                        title="{{ __('Keluar / Logout') }}"
                        aria-label="{{ __('Keluar / Logout') }}"
                        class="size-9 rounded-full bg-moss/50 border border-fern/30 flex items-center justify-center text-rose-300 hover:bg-rose-500/20 hover:text-rose-200 hover:border-rose-400/50 transition-colors cursor-pointer"
                    >
                        <x-icon name="log-out" class="size-4" />
                    </button>
                </div>

                <!-- Hamburger (Mobile & Tablet) -->
                <button type="button" id="patientMobileToggle" class="lg:hidden size-9 rounded-full bg-moss/50 border border-fern/30 flex items-center justify-center text-white hover:bg-moss transition-colors cursor-pointer" aria-label="Toggle Menu">
                    <svg id="patientHamburgerIcon" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg id="patientCloseIcon" class="size-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </nav>

        <!-- Mobile Menu Panel -->
        <div id="patientMobilePanel" class="mobile-panel lg:hidden mt-2 rounded-[22px] bg-[#1b5e2d]/95 border border-emerald-200/30 backdrop-blur-2xl shadow-[0_12px_40px_rgba(0,0,0,0.45)] px-4 py-0">
            <div class="py-4 space-y-1.5 border-b border-emerald-200/20">
                <div class="mb-2 flex items-center justify-between gap-2 px-2 sm:hidden">
                    <span class="rounded-full bg-sprout px-3.5 py-1.5 text-xs font-extrabold text-forest truncate max-w-[180px]">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('locale.update') }}" class="inline-flex items-center rounded-full bg-moss/50 border border-fern/30 p-0.5 text-[11px] font-bold shrink-0">
                        @csrf
                        <button type="submit" name="locale" value="id" class="rounded-full px-2.5 py-1 transition-colors cursor-pointer {{ app()->getLocale() === 'id' ? 'bg-sprout text-forest font-extrabold' : 'text-white/80' }}">ID</button>
                        <button type="submit" name="locale" value="en" class="rounded-full px-2.5 py-1 transition-colors cursor-pointer {{ app()->getLocale() === 'en' ? 'bg-sprout text-forest font-extrabold' : 'text-white/80' }}">EN</button>
                    </form>
                </div>
                <a href="{{ route('member.dashboard') }}" class="block px-4 py-2.5 text-sm sm:text-base font-semibold {{ request()->routeIs('member.dashboard') ? 'bg-sprout text-forest font-extrabold shadow-[0_0_16px_rgba(104,239,63,0.3)]' : 'text-white hover:text-sprout hover:bg-white/10' }} rounded-full transition-all">{{ __('Dashboard') }}</a>
                <a href="{{ route('member.screening.history') }}" class="block px-4 py-2.5 text-sm sm:text-base font-semibold {{ request()->routeIs('member.screening*') ? 'bg-sprout text-forest font-extrabold shadow-[0_0_16px_rgba(104,239,63,0.3)]' : 'text-white hover:text-sprout hover:bg-white/10' }} rounded-full transition-all">{{ __('Riwayat Skrining') }}</a>
                <a href="{{ route('member.reviews') }}" class="block px-4 py-2.5 text-sm sm:text-base font-semibold {{ request()->routeIs('member.reviews*') ? 'bg-sprout text-forest font-extrabold shadow-[0_0_16px_rgba(104,239,63,0.3)]' : 'text-white hover:text-sprout hover:bg-white/10' }} rounded-full transition-all">{{ __('Ulasan Pelayanan') }}</a>
            </div>
            <div class="py-3 flex items-center gap-2 sm:hidden">
                <a href="{{ route('member.profile') }}" class="flex-1 inline-flex items-center justify-center gap-2 rounded-full bg-moss/60 border border-fern/30 px-4 py-2.5 text-xs font-bold text-white hover:bg-moss transition">
                    <x-icon name="settings" class="size-4" />
                    <span>{{ __('Setting Profil') }}</span>
                </a>
                <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-logout-modal'))" class="flex-1 inline-flex items-center justify-center gap-2 rounded-full bg-rose-500/20 border border-rose-400/40 px-4 py-2.5 text-xs font-bold text-rose-200 hover:bg-rose-500/30 transition cursor-pointer">
                    <x-icon name="log-out" class="size-4" />
                    <span>{{ __('Keluar / Logout') }}</span>
                </button>
            </div>
        </div>
    </header>

    <script>
        const pToggle = document.getElementById('patientMobileToggle');
        const pPanel = document.getElementById('patientMobilePanel');
        const pHam = document.getElementById('patientHamburgerIcon');
        const pClose = document.getElementById('patientCloseIcon');

        pToggle?.addEventListener('click', () => {
            const isOpen = pPanel.classList.toggle('is-open');
            pHam.classList.toggle('hidden', isOpen);
            pClose.classList.toggle('hidden', !isOpen);
        });

        function togglePatientTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            try {
                localStorage.setItem('klik-theme', isDark ? 'dark' : 'light');
            } catch (_) {}
        }
    </script>

    <!-- ========================================================
         KONTEN UTAMA AREA PASIEN
         ======================================================== -->
    <main class="flex-1 pt-24 sm:pt-28 lg:pt-32 pb-14 sm:pb-16">
        <div class="max-w-[1240px] mx-auto px-3 sm:px-4">
            @yield('content')
        </div>
    </main>

    {{-- Pop-Up Skrining Otomatis (Hanya 1x setelah login) --}}
    @if (auth()->user()->role === 'member' && session()->pull('show_login_screening_popup'))
        <div
            x-data="{ showScreeningModal: true }"
            x-show="showScreeningModal"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-3 backdrop-blur-sm sm:p-6"
            role="dialog"
            aria-modal="true"
            aria-labelledby="screeningModalTitle"
        >
            <div class="relative max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-[28px] border border-onyx/15 dark:border-fern/25 bg-bone dark:bg-[#1a2d1d] p-5 shadow-2xl sm:p-7">
                <div class="mb-5 flex items-start justify-between gap-4 border-b border-onyx/10 dark:border-fern/20 pb-4">
                    <div class="flex items-center gap-3">
                        <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-sprout/20 text-verdant dark:text-sprout">
                            <x-icon name="heart-pulse" class="size-6" />
                        </span>
                        <div>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-sproutWash dark:bg-moss px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-verdant dark:text-sprout">
                                {{ __('Skrining Sesi Masuk') }}
                            </span>
                            <h2 id="screeningModalTitle" class="mt-1 text-lg font-display font-black tracking-tight text-onyx dark:text-white sm:text-xl">
                                {{ __('Skrining Keluhan Pasien') }}
                            </h2>
                        </div>
                    </div>
                    <button
                        type="button"
                        @click="showScreeningModal = false"
                        class="rounded-xl p-2 text-sage hover:bg-onyx/5 dark:hover:bg-white/10 hover:text-onyx dark:hover:text-white transition cursor-pointer"
                        aria-label="Tutup pop-up skrining"
                    >
                        <x-icon name="x" class="size-5" />
                    </button>
                </div>

                @include('member.partials.screening-form', ['isModal' => true])
            </div>
        </div>
    @endif

    {{-- Pop-Up Konfirmasi Logout --}}
    <div
        x-data="{ showLogoutModal: false }"
        @open-logout-modal.window="showLogoutModal = true"
        @keydown.escape.window="showLogoutModal = false"
        x-show="showLogoutModal"
        x-cloak
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="logoutModalTitle"
    >
        <div
            @click.outside="showLogoutModal = false"
            x-transition
            class="w-full max-w-md rounded-[28px] border border-onyx/15 dark:border-fern/25 bg-bone dark:bg-[#1a2d1d] p-6 sm:p-7 shadow-2xl text-center"
        >
            <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-rose-100 text-rose-600 dark:bg-rose-950/60 dark:text-rose-300">
                <x-icon name="log-out" class="size-7" />
            </span>

            <h2 id="logoutModalTitle" class="mt-4 text-xl font-display font-black text-onyx dark:text-white">
                {{ __('Konfirmasi Logout') }}
            </h2>
            <p class="mt-2 text-sm text-onyx/75 dark:text-fern">
                {{ __('Apakah Anda yakin untuk logout dari akun pasien ini?') }}
            </p>

            <div class="mt-6 flex flex-col-reverse sm:flex-row items-center justify-center gap-3">
                <button
                    type="button"
                    @click="showLogoutModal = false"
                    class="w-full sm:w-auto rounded-2xl border border-onyx/15 dark:border-fern/25 px-6 py-3 text-xs font-bold text-onyx dark:text-bone hover:border-sprout transition cursor-pointer"
                >
                    {{ __('Batal') }}
                </button>
                <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                    @csrf
                    <button
                        type="submit"
                        class="w-full rounded-2xl bg-rose-600 hover:bg-rose-700 px-6 py-3 text-xs font-extrabold text-white shadow-md transition cursor-pointer"
                    >
                        {{ __('Ya, Logout') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <x-toast />
    @stack('scripts')
</body>
</html>
