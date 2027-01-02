    <!-- ========================================================
         NAVBAR FLOATING PILL (28px RADIUS) + DROPDOWN + MOBILE MENU
         ======================================================== -->
    <header class="absolute top-0 left-0 right-0 z-50 max-w-[1240px] mx-auto px-3 sm:px-4 pt-3.5 sm:pt-5">
        <nav class="w-full rounded-[22px] sm:rounded-[28px] bg-[#1e4d43]/95 border border-emerald-200/25 backdrop-blur-2xl px-3.5 sm:px-5 lg:px-6 py-2.5 sm:py-3.5 flex items-center justify-between gap-2 shadow-[0_8px_32px_rgba(0,0,0,0.22)]">
            
            <!-- Logo Brand + Pill Code -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-2.5 group shrink-0 min-w-0">
                <x-clinic-logo iconClass="size-8 sm:size-9 text-sprout group-hover:scale-105 transition-transform shrink-0" />
                <div class="flex items-center gap-2 min-w-0">
                    <span class="sm:hidden font-display font-black text-white text-xs tracking-tight whitespace-nowrap">KLIK UNUSA</span>
                    <span class="hidden sm:inline font-display font-black text-white text-xs sm:text-sm tracking-tight whitespace-nowrap">KLINIK PRATAMA UNUSA</span>
                    <span class="hidden xl:inline-flex text-[10px] font-mono px-2 py-0.5 rounded-full bg-sprout text-forest font-bold whitespace-nowrap">
                        BPJS 0217B166
                    </span>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <div class="hidden lg:flex items-center gap-1 xl:gap-1.5 text-xs xl:text-sm font-semibold text-white">
                <a href="{{ route('home') }}" class="rounded-full px-2.5 xl:px-3.5 py-1.5 transition-all whitespace-nowrap {{ request()->routeIs('home', 'public.promo') ? 'bg-sprout text-forest font-extrabold shadow-[0_0_16px_rgba(104,239,63,0.35)]' : 'text-white hover:bg-white/10 hover:text-sprout' }}">{{ __('Promo') }}</a>
                <a href="{{ route('public.layanan') }}" class="rounded-full px-2.5 xl:px-3.5 py-1.5 transition-all whitespace-nowrap {{ request()->routeIs('public.layanan') ? 'bg-sprout text-forest font-extrabold shadow-[0_0_16px_rgba(104,239,63,0.35)]' : 'text-white hover:bg-white/10 hover:text-sprout' }}">{{ __('Layanan') }}</a>
                <a href="{{ route('public.fasilitas') }}" class="rounded-full px-2.5 xl:px-3.5 py-1.5 transition-all whitespace-nowrap {{ request()->routeIs('public.fasilitas') ? 'bg-sprout text-forest font-extrabold shadow-[0_0_16px_rgba(104,239,63,0.35)]' : 'text-white hover:bg-white/10 hover:text-sprout' }}">{{ __('Fasilitas') }}</a>
                <a href="{{ route('public.kalkulator') }}" class="rounded-full px-2.5 xl:px-3.5 py-1.5 transition-all whitespace-nowrap {{ request()->routeIs('public.kalkulator') ? 'bg-sprout text-forest font-extrabold shadow-[0_0_16px_rgba(104,239,63,0.35)]' : 'text-white hover:bg-white/10 hover:text-sprout' }}">{{ __('Kalkulator') }}</a>

                <!-- Dropdown: Tentang Kami (Paling Kanan / Sebelah Tombol Masuk) -->
                <div class="nav-dropdown-trigger relative">
                    <button type="button" class="flex items-center gap-1 rounded-full px-2.5 xl:px-3.5 py-1.5 transition-all whitespace-nowrap {{ request()->routeIs('public.profil', 'public.video', 'public.struktur', 'public.jam-layanan', 'public.letak-kami', 'public.ulasan') ? 'bg-sprout text-forest font-extrabold shadow-[0_0_16px_rgba(104,239,63,0.35)]' : 'text-white hover:bg-white/10 hover:text-sprout' }} cursor-pointer">
                        <span>{{ __('Tentang Kami') }}</span>
                        <svg class="nav-chevron size-3.5 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="nav-dropdown absolute top-full right-0 pt-3 w-52">
                        <div class="rounded-2xl bg-[#1b5e2d] border border-emerald-200/30 shadow-[0_12px_32px_rgba(0,0,0,0.45)] backdrop-blur-2xl overflow-hidden py-1.5">
                            <a href="{{ route('public.profil') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm {{ request()->routeIs('public.profil') ? 'text-sprout font-bold bg-white/10' : 'text-white hover:text-sprout hover:bg-white/10' }} transition-colors">
                                <span class="size-1.5 rounded-full {{ request()->routeIs('public.profil') ? 'bg-sprout' : 'bg-white/70' }}"></span>
                                {{ __('Visi & Misi') }}
                            </a>
                            <a href="{{ route('public.video') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm {{ request()->routeIs('public.video') ? 'text-sprout font-bold bg-white/10' : 'text-white hover:text-sprout hover:bg-white/10' }} transition-colors">
                                <span class="size-1.5 rounded-full {{ request()->routeIs('public.video') ? 'bg-sprout' : 'bg-white/70' }}"></span>
                                {{ __('Video Profil') }}
                            </a>
                            <a href="{{ route('public.struktur') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm {{ request()->routeIs('public.struktur') ? 'text-sprout font-bold bg-white/10' : 'text-white hover:text-sprout hover:bg-white/10' }} transition-colors">
                                <span class="size-1.5 rounded-full {{ request()->routeIs('public.struktur') ? 'bg-sprout' : 'bg-white/70' }}"></span>
                                {{ __('Organisasi') }}
                            </a>
                            <a href="{{ route('public.jam-layanan') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm {{ request()->routeIs('public.jam-layanan') ? 'text-sprout font-bold bg-white/10' : 'text-white hover:text-sprout hover:bg-white/10' }} transition-colors">
                                <span class="size-1.5 rounded-full {{ request()->routeIs('public.jam-layanan') ? 'bg-sprout' : 'bg-white/70' }}"></span>
                                {{ __('Jam Layanan') }}
                            </a>
                            <a href="{{ route('public.letak-kami') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm {{ request()->routeIs('public.letak-kami') ? 'text-sprout font-bold bg-white/10' : 'text-white hover:text-sprout hover:bg-white/10' }} transition-colors">
                                <span class="size-1.5 rounded-full {{ request()->routeIs('public.letak-kami') ? 'bg-sprout' : 'bg-white/70' }}"></span>
                                {{ __('Letak Kami') }}
                            </a>
                            <a href="{{ route('public.ulasan') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm {{ request()->routeIs('public.ulasan') ? 'text-sprout font-bold bg-white/10' : 'text-white hover:text-sprout hover:bg-white/10' }} transition-colors">
                                <span class="size-1.5 rounded-full {{ request()->routeIs('public.ulasan') ? 'bg-sprout' : 'bg-white/70' }}"></span>
                                {{ __('Ulasan') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons + Language Switcher + Theme Toggle + Hamburger -->
            <div class="flex items-center gap-2 shrink-0">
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

                <!-- Light / Dark Mode Toggle -->
                <button
                    type="button"
                    id="publicThemeToggle"
                    onclick="togglePublicTheme()"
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
                @auth
                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'super_admin')
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex text-xs font-bold bg-moss hover:bg-sprout hover:text-forest text-bone px-3.5 xl:px-4 py-2 rounded-[28px] transition-all border border-fern/30 whitespace-nowrap">
                            {{ __('Dashboard Admin') }}
                        </a>
                    @elseif(auth()->user()->role === 'dokter')
                        <a href="{{ route('doctor.dashboard') }}" class="hidden sm:inline-flex text-xs font-bold bg-moss hover:bg-sprout hover:text-forest text-bone px-3.5 xl:px-4 py-2 rounded-[28px] transition-all border border-fern/30 whitespace-nowrap">
                            {{ __('Dashboard Dokter') }}
                        </a>
                    @else
                        <a href="{{ route('member.dashboard') }}" class="hidden sm:inline-flex text-xs font-bold bg-moss hover:bg-sprout hover:text-forest text-bone px-3.5 xl:px-4 py-2 rounded-[28px] transition-all border border-fern/30 whitespace-nowrap">
                            {{ __('Dashboard Pasien') }}
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex text-xs font-semibold text-white/90 hover:text-white px-3 xl:px-3.5 py-1.5 rounded-full border border-white/30 hover:border-white transition-colors whitespace-nowrap">
                        {{ __('Masuk') }}
                    </a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex text-xs font-bold bg-sprout hover:bg-sprout/90 text-forest px-3.5 xl:px-5 py-2 rounded-[28px] transition-transform hover:scale-105 active:scale-95 shadow-[0_0_20px_rgba(104,239,63,0.35)] whitespace-nowrap">
                        {{ __('Daftar Pasien') }}
                    </a>
                @endauth

                <!-- Hamburger (Mobile) -->
                <button type="button" id="mobileMenuToggle" class="lg:hidden size-9 rounded-full bg-moss/50 border border-fern/30 flex items-center justify-center text-white hover:bg-moss transition-colors cursor-pointer" aria-label="Toggle Menu">
                    <svg id="hamburgerIcon" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg id="closeIcon" class="size-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </nav>

        <!-- Mobile Menu Panel -->
        <div id="mobileMenuPanel" class="mobile-panel lg:hidden mt-2 rounded-[22px] bg-[#1b5e2d]/95 border border-emerald-200/30 backdrop-blur-2xl shadow-[0_12px_40px_rgba(0,0,0,0.45)] px-4 sm:px-5 py-0">
            <div class="py-4 space-y-1 border-b border-emerald-200/20">
                <div class="mb-2 flex items-center justify-between gap-2 px-2 sm:hidden">
                    <span class="text-[11px] font-mono font-bold text-sprout uppercase tracking-wider">{{ __('Bahasa') }}</span>
                    <form method="POST" action="{{ route('locale.update') }}" class="inline-flex items-center rounded-full bg-moss/50 border border-fern/30 p-0.5 text-[11px] font-bold">
                        @csrf
                        <button type="submit" name="locale" value="id" class="rounded-full px-2.5 py-1 transition-colors cursor-pointer {{ app()->getLocale() === 'id' ? 'bg-sprout text-forest font-extrabold' : 'text-white/80' }}">ID</button>
                        <button type="submit" name="locale" value="en" class="rounded-full px-2.5 py-1 transition-colors cursor-pointer {{ app()->getLocale() === 'en' ? 'bg-sprout text-forest font-extrabold' : 'text-white/80' }}">EN</button>
                    </form>
                </div>
                <a href="{{ route('home') }}" class="block px-3 py-2.5 text-base font-semibold {{ request()->routeIs('home', 'public.promo') ? 'bg-sprout text-forest font-extrabold rounded-full' : 'text-white hover:text-sprout hover:bg-white/10 rounded-xl' }} transition-colors" onclick="closeMobileMenu()">{{ __('Promo') }}</a>
                <a href="{{ route('public.layanan') }}" class="block px-3 py-2.5 text-base font-semibold {{ request()->routeIs('public.layanan') ? 'bg-sprout text-forest font-extrabold rounded-full' : 'text-white hover:text-sprout hover:bg-white/10 rounded-xl' }} transition-colors" onclick="closeMobileMenu()">{{ __('Layanan') }}</a>
                <a href="{{ route('public.fasilitas') }}" class="block px-3 py-2.5 text-base font-semibold {{ request()->routeIs('public.fasilitas') ? 'bg-sprout text-forest font-extrabold rounded-full' : 'text-white hover:text-sprout hover:bg-white/10 rounded-xl' }} transition-colors" onclick="closeMobileMenu()">{{ __('Fasilitas') }}</a>
                <a href="{{ route('public.kalkulator') }}" class="block px-3 py-2.5 text-base font-semibold {{ request()->routeIs('public.kalkulator') ? 'bg-sprout text-forest font-extrabold rounded-full' : 'text-white hover:text-sprout hover:bg-white/10 rounded-xl' }} transition-colors" onclick="closeMobileMenu()">{{ __('Kalkulator') }}</a>

                <!-- Mobile Dropdown: Tentang Kami -->
                <div>
                    <button type="button" onclick="toggleMobileSub(this)" class="w-full flex items-center justify-between px-3 py-2.5 text-base font-semibold {{ request()->routeIs('public.profil', 'public.video', 'public.struktur', 'public.jam-layanan', 'public.letak-kami', 'public.ulasan') ? 'text-sprout bg-white/10' : 'text-white hover:text-sprout hover:bg-white/10' }} rounded-xl transition-colors cursor-pointer">
                        <span>{{ __('Tentang Kami') }}</span>
                        <svg class="nav-chevron size-4 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div class="mobile-sub pl-4">
                        <a href="{{ route('public.profil') }}" class="block px-3 py-2 text-sm font-medium {{ request()->routeIs('public.profil') ? 'text-sprout font-bold' : 'text-white/90 hover:text-sprout' }} transition-colors" onclick="closeMobileMenu()">{{ __('Visi & Misi') }}</a>
                        <a href="{{ route('public.video') }}" class="block px-3 py-2 text-sm font-medium {{ request()->routeIs('public.video') ? 'text-sprout font-bold' : 'text-white/90 hover:text-sprout' }} transition-colors" onclick="closeMobileMenu()">{{ __('Video Profil') }}</a>
                        <a href="{{ route('public.struktur') }}" class="block px-3 py-2 text-sm font-medium {{ request()->routeIs('public.struktur') ? 'text-sprout font-bold' : 'text-white/90 hover:text-sprout' }} transition-colors" onclick="closeMobileMenu()">{{ __('Organisasi') }}</a>
                        <a href="{{ route('public.jam-layanan') }}" class="block px-3 py-2 text-sm font-medium {{ request()->routeIs('public.jam-layanan') ? 'text-sprout font-bold' : 'text-white/90 hover:text-sprout' }} transition-colors" onclick="closeMobileMenu()">{{ __('Jam Layanan') }}</a>
                        <a href="{{ route('public.letak-kami') }}" class="block px-3 py-2 text-sm font-medium {{ request()->routeIs('public.letak-kami') ? 'text-sprout font-bold' : 'text-white/90 hover:text-sprout' }} transition-colors" onclick="closeMobileMenu()">{{ __('Letak Kami') }}</a>
                        <a href="{{ route('public.ulasan') }}" class="block px-3 py-2 text-sm font-medium {{ request()->routeIs('public.ulasan') ? 'text-sprout font-bold' : 'text-white/90 hover:text-sprout' }} transition-colors" onclick="closeMobileMenu()">{{ __('Ulasan') }}</a>
                    </div>
                </div>
            </div>
            @auth
            <div class="py-4 sm:hidden">
                @if(auth()->user()->role === 'admin' || auth()->user()->role === 'super_admin')
                    <a href="{{ route('admin.dashboard') }}" class="block w-full text-center text-xs font-extrabold bg-sprout text-forest px-4 py-2.5 rounded-full">{{ __('Dashboard Admin') }}</a>
                @elseif(auth()->user()->role === 'dokter')
                    <a href="{{ route('doctor.dashboard') }}" class="block w-full text-center text-xs font-extrabold bg-sprout text-forest px-4 py-2.5 rounded-full">{{ __('Dashboard Dokter') }}</a>
                @else
                    <a href="{{ route('member.dashboard') }}" class="block w-full text-center text-xs font-extrabold bg-sprout text-forest px-4 py-2.5 rounded-full">{{ __('Dashboard Pasien') }}</a>
                @endif
            </div>
            @else
            <div class="py-4 flex items-center gap-2">
                <a href="{{ route('login') }}" class="flex-1 text-center text-xs font-semibold text-white/90 hover:text-white px-3.5 py-2.5 rounded-full border border-white/30 hover:border-white transition-colors">
                    {{ __('Masuk') }}
                </a>
                <a href="{{ route('register') }}" class="flex-1 text-center text-xs font-bold bg-sprout hover:bg-sprout/90 text-forest px-4 py-2.5 rounded-[28px] transition-transform hover:scale-105 shadow-[0_0_20px_rgba(104,239,63,0.35)]">
                    {{ __('Daftar Pasien') }}
                </a>
            </div>
            @endauth
        </div>
    </header>

    <script>
        // Mobile menu toggle
        const mobileToggle = document.getElementById('mobileMenuToggle');
        const mobilePanel = document.getElementById('mobileMenuPanel');
        const hamburgerIcon = document.getElementById('hamburgerIcon');
        const closeIcon = document.getElementById('closeIcon');
        
        mobileToggle?.addEventListener('click', () => {
            const isOpen = mobilePanel.classList.toggle('is-open');
            hamburgerIcon.classList.toggle('hidden', isOpen);
            closeIcon.classList.toggle('hidden', !isOpen);
        });

        function closeMobileMenu() {
            mobilePanel?.classList.remove('is-open');
            hamburgerIcon?.classList.remove('hidden');
            closeIcon?.classList.add('hidden');
        }

        function toggleMobileSub(btn) {
            const sub = btn.nextElementSibling;
            const chevron = btn.querySelector('.nav-chevron');
            sub.classList.toggle('is-open');
            chevron.style.transform = sub.classList.contains('is-open') ? 'rotate(180deg)' : '';
        }

        function togglePublicTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            try {
                localStorage.setItem('klik-theme', isDark ? 'dark' : 'light');
            } catch (_) {}
        }
    </script>
