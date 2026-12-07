@extends('layouts.app')

@section('title', 'Dashboard Pasien 3D — KLIK UNUSA')

@push('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,500;0,9..40,700;1,9..40,500&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    @vite(['resources/js/screening-3d.js'])
@endpush

@section('content')
<div class="min-h-screen bg-[#F2F3F5] text-[#111111] transition-colors duration-300 dark:bg-slate-950 dark:text-slate-100 relative overflow-x-hidden" style="background-image: radial-gradient(circle at 12% 10%, rgba(251, 244, 228, 0.95) 0%, rgba(242, 243, 245, 0) 42%), radial-gradient(circle at 88% 85%, rgba(220, 238, 235, 0.85) 0%, rgba(242, 243, 245, 0) 45%);" x-data="member3dDashboard()">
    {{-- FULL-SCREEN 3D BACKGROUND (ALWAYS VISIBLE ACROSS ALL 4 TABS) --}}
    <div id="screening3dCanvas" class="fixed inset-0 z-0 cursor-grab active:cursor-grabbing"></div>

    {{-- Loading Progress Overlay --}}
    <div x-show="!sceneReady" x-transition.opacity class="fixed inset-0 z-30 flex flex-col items-center justify-center bg-[#F2F3F5]/85 backdrop-blur-md">
        <div class="w-72 rounded-3xl bg-white/95 p-6 text-center shadow-xl border border-white">
            <div class="mx-auto mb-3 grid size-12 place-items-center rounded-2xl bg-teal-50 text-[#0f8a7e]">
                <x-icon name="heart-pulse" class="size-6 animate-pulse" />
            </div>
            <p class="text-sm font-extrabold text-slate-900" x-text="loadLabel"></p>
            <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-[#0f8a7e] transition-all duration-300" :style="`width: ${loadPercent}%`"></div>
            </div>
            <p class="mt-2 text-xs font-bold text-slate-500" x-text="`${loadPercent}%`"></p>
        </div>
    </div>

    <div class="pointer-events-none relative z-10 mx-auto flex min-h-screen w-full flex-col justify-between gap-4 px-4 py-4 sm:px-6 lg:px-10 sm:py-6">
        {{-- TOP PILL NAVIGATION BAR (COMPACT MOBILE + DRAWER, FULL DESKTOP) --}}
        <header class="pointer-events-auto relative z-30 flex items-center justify-between gap-2 sm:gap-3">
            <a href="{{ route('home') }}" class="flex min-h-[44px] items-center gap-2 rounded-full bg-white/90 px-2.5 min-[430px]:px-3.5 py-1.5 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/90 dark:border-slate-800">
                <span class="grid size-8 shrink-0 place-items-center rounded-full bg-[#0f8a7e] text-white">
                    <x-icon name="heart-pulse" class="size-4" />
                </span>
                <span class="hidden min-[430px]:inline text-sm font-extrabold tracking-tight text-slate-900 dark:text-white">KLIK UNUSA</span>
            </a>

            {{-- Center Pill Tabs (Desktop >= 1024px) --}}
            <nav class="hidden lg:flex items-center gap-1 rounded-full bg-white/85 p-1.5 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/85 dark:border-slate-800">
                <button type="button" @click="switchTab('3d')"
                    :class="activeTab === '3d' ? 'bg-slate-900 text-white shadow-sm dark:bg-[#0f8a7e]' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'"
                    class="rounded-full px-4 py-2 text-xs font-bold transition cursor-pointer">
                    Dashboard 3D
                </button>
                <button type="button" @click="switchTab('history')"
                    :class="activeTab === 'history' ? 'bg-slate-900 text-white shadow-sm dark:bg-[#0f8a7e]' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'"
                    class="rounded-full px-4 py-2 text-xs font-bold transition cursor-pointer">
                    Riwayat
                </button>
                <button type="button" @click="switchTab('reviews')"
                    :class="activeTab === 'reviews' ? 'bg-slate-900 text-white shadow-sm dark:bg-[#0f8a7e]' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'"
                    class="rounded-full px-4 py-2 text-xs font-bold transition cursor-pointer">
                    Ulasan
                </button>
            </nav>

            {{-- Right Actions --}}
            <div class="flex items-center gap-1.5 sm:gap-2">
                <button type="button" @click="$store.theme.toggle()" title="Ganti Tema Gelap / Terang"
                    class="inline-flex size-11 lg:size-10 items-center justify-center rounded-full bg-white/90 text-slate-700 shadow-sm backdrop-blur-xl border border-white transition hover:bg-white dark:bg-slate-900/90 dark:border-slate-800 dark:text-slate-200 dark:hover:bg-slate-800 cursor-pointer" aria-label="Ganti Tema">
                    <x-icon name="sun" class="hidden size-4 text-amber-400 dark:block" />
                    <x-icon name="moon" class="size-4 text-slate-700 dark:hidden" />
                </button>
                <a href="{{ route('lang.switch', app()->getLocale() === 'id' ? 'en' : 'id') }}" title="Ganti Bahasa"
                   class="inline-flex min-h-[44px] lg:h-10 items-center gap-1 rounded-full bg-white/90 px-2.5 sm:px-3 text-xs font-extrabold uppercase text-slate-700 shadow-sm backdrop-blur-xl border border-white transition hover:bg-white dark:bg-slate-900/90 dark:border-slate-800 dark:text-slate-200 dark:hover:bg-slate-800">
                    <x-icon name="globe" class="size-3.5 text-[#0f8a7e]" />
                    <span>{{ strtoupper(app()->getLocale()) }}</span>
                </a>
                <button type="button" @click="resetCamera()" class="inline-flex min-h-[44px] min-w-[44px] lg:min-h-10 items-center justify-center gap-1.5 rounded-full bg-white/90 px-3 lg:px-3.5 text-xs font-bold text-slate-700 shadow-sm backdrop-blur-xl border border-white transition hover:bg-white dark:bg-slate-900/90 dark:border-slate-800 dark:text-slate-200 dark:hover:bg-slate-800 cursor-pointer" aria-label="Reset Kamera">
                    <x-icon name="scan-heart" class="size-4 text-[#0f8a7e]" />
                    <span class="hidden sm:inline">Reset Kamera</span>
                </button>
                <div class="hidden sm:flex min-h-[44px] lg:min-h-10 items-center gap-2 rounded-full bg-white/90 py-1.5 pl-1.5 pr-3.5 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/90 dark:border-slate-800">
                    <span class="grid size-7 place-items-center rounded-full bg-teal-100 text-xs font-extrabold text-[#0f8a7e]">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ auth()->user()->name }}</span>
                </div>
                {{-- Mobile/Tablet Hamburger Button (>= 44x44px) --}}
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" :aria-expanded="mobileMenuOpen" aria-label="Menu navigasi"
                    class="inline-flex size-11 items-center justify-center rounded-full bg-white/90 text-slate-800 shadow-sm backdrop-blur-xl border border-white transition hover:bg-white dark:bg-slate-900/90 dark:border-slate-800 dark:text-slate-100 lg:hidden cursor-pointer">
                    <x-icon name="menu" x-show="!mobileMenuOpen" class="size-5" />
                    <x-icon name="x" x-show="mobileMenuOpen" x-cloak class="size-5" />
                </button>
            </div>

            {{-- Mobile/Tablet Drawer Menu --}}
            <div x-show="mobileMenuOpen" x-cloak x-transition @click.outside="mobileMenuOpen = false"
                 class="absolute right-0 top-14 z-40 w-full max-w-xs rounded-3xl border border-white/80 bg-white/95 p-3 shadow-2xl backdrop-blur-xl dark:border-slate-800 dark:bg-slate-900/95 lg:hidden">
                <div class="mb-2 flex items-center gap-2.5 rounded-2xl bg-slate-50 px-3 py-2.5 dark:bg-slate-800/70">
                    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-teal-100 text-xs font-extrabold text-[#0f8a7e]">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-xs font-extrabold text-slate-900 dark:text-white">{{ auth()->user()->name }}</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Pasien KLIK UNUSA</p>
                    </div>
                </div>
                <nav class="flex flex-col gap-1">
                    <button type="button" @click="switchTab('3d'); mobileMenuOpen = false"
                        :class="activeTab === '3d' ? 'bg-slate-900 text-white dark:bg-[#0f8a7e]' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'"
                        class="flex min-h-[44px] w-full items-center gap-2.5 rounded-2xl px-3.5 text-left text-xs font-bold transition cursor-pointer">
                        <x-icon name="home" class="size-4" /> Dashboard 3D
                    </button>
                    <button type="button" @click="switchTab('history'); mobileMenuOpen = false"
                        :class="activeTab === 'history' ? 'bg-slate-900 text-white dark:bg-[#0f8a7e]' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'"
                        class="flex min-h-[44px] w-full items-center gap-2.5 rounded-2xl px-3.5 text-left text-xs font-bold transition cursor-pointer">
                        <x-icon name="list-ordered" class="size-4" /> Riwayat Skrining
                    </button>
                    <button type="button" @click="switchTab('reviews'); mobileMenuOpen = false"
                        :class="activeTab === 'reviews' ? 'bg-slate-900 text-white dark:bg-[#0f8a7e]' : 'text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800'"
                        class="flex min-h-[44px] w-full items-center gap-2.5 rounded-2xl px-3.5 text-left text-xs font-bold transition cursor-pointer">
                        <x-icon name="star" class="size-4" /> Ulasan Layanan
                    </button>
                </nav>
                <div class="my-2 h-px bg-slate-200/80 dark:bg-slate-800"></div>
                <p class="px-1.5 pb-1.5 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Kamera &amp; Tahap 3D</p>
                <div class="grid grid-cols-2 gap-1.5">
                    <button type="button" @click="switchTab('3d'); focusCamera('OVERVIEW'); mobileMenuOpen = false"
                        :class="cameraMode === 'OVERVIEW' ? 'bg-slate-900 text-white dark:bg-[#0f8a7e]' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 dark:bg-slate-800 dark:text-slate-200'"
                        class="flex min-h-[44px] items-center gap-2 rounded-2xl px-3 text-xs font-bold transition cursor-pointer">
                        <x-icon name="building" class="size-4 shrink-0" />
                        <span class="truncate">Denah</span>
                    </button>
                    <button type="button" @click="switchTab('3d'); goStage('GREETING'); mobileMenuOpen = false"
                        :class="stage === 'GREETING' && cameraMode !== 'OVERVIEW' ? 'bg-slate-900 text-white dark:bg-[#0f8a7e]' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 dark:bg-slate-800 dark:text-slate-200'"
                        class="flex min-h-[44px] items-center gap-2 rounded-2xl px-3 text-xs font-bold transition cursor-pointer">
                        <x-icon name="home" class="size-4 shrink-0" />
                        <span class="truncate">01. Lobby</span>
                    </button>
                    <button type="button" @click="switchTab('3d'); goStage('REGISTRATION'); mobileMenuOpen = false"
                        :class="stage === 'REGISTRATION' && cameraMode !== 'OVERVIEW' ? 'bg-slate-900 text-white dark:bg-[#0f8a7e]' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 dark:bg-slate-800 dark:text-slate-200'"
                        class="flex min-h-[44px] items-center gap-2 rounded-2xl px-3 text-xs font-bold transition cursor-pointer">
                        <x-icon name="user" class="size-4 shrink-0" />
                        <span class="truncate">02. Daftar</span>
                    </button>
                    <button type="button" @click="if (canEnterExam()) { switchTab('3d'); goStage('EXAMINATION'); mobileMenuOpen = false; }"
                        :class="stage === 'EXAMINATION' && cameraMode !== 'OVERVIEW' ? 'bg-slate-900 text-white dark:bg-[#0f8a7e]' : 'bg-slate-50 text-slate-700 hover:bg-slate-100 dark:bg-slate-800 dark:text-slate-200'"
                        class="flex min-h-[44px] items-center gap-2 rounded-2xl px-3 text-xs font-bold transition cursor-pointer">
                        <x-icon name="stethoscope" class="size-4 shrink-0" />
                        <span class="truncate">03. Periksa</span>
                    </button>
                </div>
                <div class="my-2 h-px bg-slate-200/80 dark:bg-slate-800"></div>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="$store.theme.toggle()"
                        class="flex min-h-[44px] items-center justify-center gap-2 rounded-2xl border border-slate-200 bg-white px-3 text-xs font-bold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 cursor-pointer">
                        <x-icon name="sun" class="hidden size-4 text-amber-400 dark:block" />
                        <x-icon name="moon" class="size-4 dark:hidden" />
                        <span>Tema</span>
                    </button>
                    <a href="{{ route('lang.switch', app()->getLocale() === 'id' ? 'en' : 'id') }}"
                       class="flex min-h-[44px] items-center justify-center gap-1.5 rounded-2xl border border-slate-200 bg-white px-3 text-xs font-extrabold uppercase text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                        <x-icon name="globe" class="size-4 text-[#0f8a7e]" />
                        <span>{{ strtoupper(app()->getLocale()) }}</span>
                    </a>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="flex min-h-[44px] w-full items-center justify-center gap-2 rounded-2xl bg-red-50 px-3 text-xs font-bold text-red-600 hover:bg-red-100 dark:bg-red-950/40 dark:text-red-400 cursor-pointer">
                        <x-icon name="log-out" class="size-4" /> Keluar Akun
                    </button>
                </form>
            </div>
        </header>

        {{-- TAB 1: 3D DASHBOARD SKRINING KLINIK (MOBILE COMPACT -> TABLET 2-COL -> DESKTOP 3-COL) --}}
        <div x-show="activeTab === '3d'" class="flex flex-1 flex-col justify-between gap-3 lg:gap-4">
            <div class="grid flex-1 grid-cols-1 gap-3 lg:gap-4 min-[480px]:grid-cols-[1fr_auto] lg:grid-cols-[56px_1fr_290px] items-stretch">
                {{-- LEFT COMPACT FLOATING ICON DOCK (DESKTOP ONLY; MOVED INTO HAMBURGER DRAWER ON MOBILE/TABLET) --}}
                <aside class="pointer-events-auto hidden lg:flex lg:w-auto lg:flex-col items-center justify-center gap-2 self-end h-fit rounded-full bg-white/85 p-2 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/85 dark:border-slate-800">
                    <button type="button" @click="focusCamera('OVERVIEW')" title="Overview Denah" aria-label="Overview Denah"
                        :class="cameraMode === 'OVERVIEW' ? 'bg-[#111111] text-white shadow-sm dark:bg-[#0f8a7e]' : 'text-zinc-600 hover:bg-zinc-100 dark:text-slate-300 dark:hover:bg-slate-800'"
                        class="grid size-11 lg:size-10 place-items-center rounded-xl lg:rounded-full transition cursor-pointer">
                        <x-icon name="building" class="size-4" />
                    </button>
                    <button type="button" @click="goStage('GREETING')" title="01. Lobby & Sapaan" aria-label="Lobby & Sapaan"
                        :class="stage === 'GREETING' && cameraMode !== 'OVERVIEW' ? 'bg-[#111111] text-white shadow-sm dark:bg-[#0f8a7e]' : 'text-zinc-600 hover:bg-zinc-100 dark:text-slate-300 dark:hover:bg-slate-800'"
                        class="grid size-11 lg:size-10 place-items-center rounded-xl lg:rounded-full transition cursor-pointer">
                        <x-icon name="home" class="size-4" />
                    </button>
                    <button type="button" @click="goStage('REGISTRATION')" title="02. Meja Pendaftaran" aria-label="Meja Pendaftaran"
                        :class="stage === 'REGISTRATION' && cameraMode !== 'OVERVIEW' ? 'bg-[#111111] text-white shadow-sm dark:bg-[#0f8a7e]' : 'text-zinc-600 hover:bg-zinc-100 dark:text-slate-300 dark:hover:bg-slate-800'"
                        class="grid size-11 lg:size-10 place-items-center rounded-xl lg:rounded-full transition cursor-pointer">
                        <x-icon name="user" class="size-4" />
                    </button>
                    <button type="button" @click="canEnterExam() ? goStage('EXAMINATION') : null" title="03. Ruang Pemeriksaan" aria-label="Ruang Pemeriksaan"
                        :class="stage === 'EXAMINATION' && cameraMode !== 'OVERVIEW' ? 'bg-[#111111] text-white shadow-sm dark:bg-[#0f8a7e]' : 'text-zinc-600 hover:bg-zinc-100 dark:text-slate-300 dark:hover:bg-slate-800'"
                        class="grid size-11 lg:size-10 place-items-center rounded-xl lg:rounded-full transition cursor-pointer">
                        <x-icon name="stethoscope" class="size-4" />
                    </button>
                    <div class="hidden lg:block h-px w-6 bg-zinc-200 dark:bg-slate-700 my-1"></div>
                    <button type="button" @click="switchTab('history')" title="Riwayat Skrining" aria-label="Riwayat Skrining"
                        :class="activeTab === 'history' ? 'bg-[#111111] text-white shadow-sm dark:bg-[#0f8a7e]' : 'text-zinc-600 hover:bg-zinc-100 dark:text-slate-300 dark:hover:bg-slate-800'"
                        class="grid size-11 lg:size-10 place-items-center rounded-xl lg:rounded-full transition cursor-pointer">
                        <x-icon name="list-ordered" class="size-4" />
                    </button>
                    <form method="POST" action="{{ route('logout') }}" class="hidden lg:block">
                        @csrf
                        <button type="submit" title="Keluar" aria-label="Keluar"
                            class="grid size-10 place-items-center rounded-full text-red-500 transition hover:bg-red-50 hover:text-red-600 cursor-pointer">
                            <x-icon name="log-out" class="size-4" />
                        </button>
                    </form>
                </aside>

                {{-- CENTER STAGE: OPEN SPACE FOR 3D HIGHLIGHT + FLOATING STEP OVERLAY --}}
                <section class="relative flex min-h-[280px] sm:min-h-[380px] lg:min-h-[460px] flex-col justify-between gap-3 lg:gap-4 overflow-visible">
                    <div class="pointer-events-none relative z-20 pt-1 pl-1">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/85 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#0f8a7e] backdrop-blur-sm border border-white/90 dark:bg-slate-900/85 dark:border-slate-700">
                            <span class="size-2 rounded-full bg-[#0f8a7e] animate-pulse"></span>
                            <span x-text="stageBadge"></span>
                        </span>
                        <h1 class="mt-2 text-2xl font-medium tracking-[-0.025em] leading-[1.08] text-[#111111] dark:text-white drop-shadow-[0_1px_6px_rgba(255,255,255,0.85)] dark:drop-shadow-[0_2px_8px_rgba(0,0,0,0.8)] sm:mt-2.5 sm:text-4xl lg:text-[42px]">
                            Skrining Klinik<br><span class="font-bold text-[#0f8a7e]">KLIK UNUSA 3D</span>
                        </h1>
                        <p class="mt-1.5 max-w-[250px] text-xs leading-relaxed text-slate-700 dark:text-slate-200 drop-shadow-[0_1px_4px_rgba(255,255,255,0.9)] dark:drop-shadow-[0_1px_6px_rgba(0,0,0,0.85)] sm:mt-2 sm:max-w-[240px]">
                            Geser latar 3D untuk memutar kamera, atau ikuti alur dr. Nusa.
                        </p>
                    </div>

                    {{-- WALKING BANNER INDICATOR --}}
                    <div x-show="isWalking" x-cloak x-transition class="pointer-events-none relative z-20 mx-auto my-auto rounded-full border-[3px] border-[#06281E] bg-[#BEF264] px-5 py-2 text-xs font-extrabold text-[#06281E] shadow-[4px_4px_0px_0px_#06281E]">
                        <span class="inline-block size-2 rounded-full bg-[#16A34A] animate-ping mr-2"></span>
                        <span x-text="walkingLabel"></span>
                    </div>

                    <div class="mt-auto flex flex-col gap-2">
                    {{-- STAGE 1 NEO-BRUTALISM CARD: GREETING (COMPACT HORIZONTAL ON MOBILE/TABLET, VERTICAL ON DESKTOP) --}}
                    <div x-show="sceneReady && !isWalking && stage === 'GREETING'" class="neo-stage-card pointer-events-auto relative z-20 w-full max-w-[240px] sm:max-w-[270px] lg:max-w-[320px]">
                        {{-- Mobile & Tablet Compact Greeting (< 1024px) --}}
                        <div class="lg:hidden relative bg-[#DCFCE7] border-[3px] border-[#06281E] rounded-2xl overflow-hidden shadow-[5px_5px_0px_0px_#06281E] text-[#06281E]">
                            <div class="bg-[#16A34A] border-b-[2px] border-[#06281E] px-3 py-1.5 flex items-center justify-between text-white">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-[#BEF264] border border-[#06281E]"></span>
                                    <span style="font-family: 'Syne', sans-serif;" class="font-extrabold text-[10px] tracking-wider uppercase text-[#F0FDF4]">DR. NUSA</span>
                                </div>
                                <span style="font-family: 'Syne', sans-serif;" class="bg-[#BEF264] text-[#06281E] font-extrabold text-[9px] px-2 py-0.5 rounded-full border border-[#06281E] uppercase">Lobby</span>
                            </div>
                            <div class="p-3 flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-10 h-10 shrink-0 bg-[#86EFAC] border-2 border-[#06281E] rounded-xl flex items-center justify-center">
                                        <svg class="w-6 h-6" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M14 10V20C14 25.5228 18.4772 30 24 30C29.5228 30 34 25.5228 34 20V10" stroke="#06281E" stroke-width="3.5" stroke-linecap="round"/>
                                            <path d="M24 30V35C24 38.866 27.134 42 31 42C34.866 42 38 38.866 38 35V28" stroke="#06281E" stroke-width="3.5" stroke-linecap="round"/>
                                            <circle cx="38" cy="24" r="6.5" fill="#FDE047" stroke="#06281E" stroke-width="3"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p style="font-family: 'Syne', sans-serif;" class="font-extrabold text-xs text-[#06281E] truncate">Halo, {{ auth()->user()->name }}!</p>
                                        <p class="text-[11px] font-bold text-[#14532D]">Yuk, skrining dulu</p>
                                    </div>
                                </div>
                                <button type="button" @click="startScreeningWalk()" class="shrink-0 min-h-[44px] bg-[#22C55E] hover:bg-[#16A34A] hover:text-white text-[#06281E] font-extrabold text-xs px-3.5 py-2 rounded-xl border-2 border-[#06281E] shadow-[3px_3px_0px_0px_#06281E] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all flex items-center gap-1.5 cursor-pointer">
                                    <span style="font-family: 'Syne', sans-serif;">Mulai</span>
                                    <x-icon name="arrow-right" class="size-3.5" />
                                </button>
                            </div>
                        </div>

                        {{-- Desktop Full Vertical Greeting (>= 1024px) --}}
                        <div class="hidden lg:block relative bg-[#DCFCE7] border-[3px] border-[#06281E] rounded-[26px] overflow-hidden shadow-[7px_7px_0px_0px_#06281E] text-[#06281E]">
                            {{-- Top Header Strip --}}
                            <div class="bg-[#16A34A] border-b-[3px] border-[#06281E] px-4 py-2.5 flex items-center justify-between text-white">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#BEF264] border-2 border-[#06281E]"></span>
                                    <span style="font-family: 'Syne', sans-serif;" class="font-extrabold text-[11px] tracking-wider uppercase text-[#F0FDF4]">DR. NUSA</span>
                                </div>
                                <span style="font-family: 'Syne', sans-serif;" class="bg-[#BEF264] text-[#06281E] font-extrabold text-[10px] px-2.5 py-0.5 rounded-full border-2 border-[#06281E] uppercase">Lobby</span>
                            </div>

                            {{-- Card Body --}}
                            <div class="p-4 flex flex-col items-center text-center">
                                {{-- Stethoscope Mascot Icon --}}
                                <div class="relative mt-1 mb-3">
                                    <div class="neo-float-icon w-16 h-16 bg-[#86EFAC] border-[3px] border-[#06281E] rounded-2xl shadow-[4px_4px_0px_0px_#06281E] flex items-center justify-center transform -rotate-3">
                                        <svg class="w-9 h-9" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M14 10V20C14 25.5228 18.4772 30 24 30C29.5228 30 34 25.5228 34 20V10" stroke="#06281E" stroke-width="3.5" stroke-linecap="round"/>
                                            <path d="M24 30V35C24 38.866 27.134 42 31 42C34.866 42 38 38.866 38 35V28" stroke="#06281E" stroke-width="3.5" stroke-linecap="round"/>
                                            <circle cx="14" cy="9" r="3" fill="#BEF264" stroke="#06281E" stroke-width="2.5"/>
                                            <circle cx="34" cy="9" r="3" fill="#BEF264" stroke="#06281E" stroke-width="2.5"/>
                                            <circle cx="38" cy="24" r="6.5" fill="#FDE047" stroke="#06281E" stroke-width="3"/>
                                            <circle cx="36.2" cy="23" r="1" fill="#06281E"/>
                                            <circle cx="39.8" cy="23" r="1" fill="#06281E"/>
                                            <path d="M36.5 25.5C37.2 26.5 38.8 26.5 39.5 25.5" stroke="#06281E" stroke-width="1.5" stroke-linecap="round"/>
                                        </svg>
                                    </div>
                                    <div class="neo-float-badge absolute -bottom-1.5 -right-3 bg-[#BEF264] border-2 border-[#06281E] rounded-lg px-2 py-0.5 shadow-[2px_2px_0px_0px_#06281E] transform rotate-6">
                                        <span style="font-family: 'Syne', sans-serif;" class="font-extrabold text-[9px] uppercase">Hai! 👋</span>
                                    </div>
                                </div>

                                <h2 style="font-family: 'Syne', sans-serif;" class="font-extrabold text-lg leading-tight text-[#06281E]">
                                    Halo,<br>
                                    <span class="inline-block mt-1 bg-[#BEF264] px-3 py-0.5 border-2 border-[#06281E] rounded-xl shadow-[2px_2px_0px_0px_#06281E] transform -rotate-1">
                                        {{ auth()->user()->name }}!
                                    </span>
                                </h2>
                                <p class="text-xs font-bold text-[#14532D] mt-1.5">Yuk, skrining dulu! ✨</p>

                                {{-- Ticket Tear Line --}}
                                <div class="w-full my-3.5 border-t-[3px] border-dashed border-[#06281E]/30 relative">
                                    <div class="w-4 h-4 bg-[#F2F3F5] border-r-[3px] border-[#06281E] rounded-full absolute -left-6 -top-2.5"></div>
                                    <div class="w-4 h-4 bg-[#F2F3F5] border-l-[3px] border-[#06281E] rounded-full absolute -right-6 -top-2.5"></div>
                                </div>

                                {{-- Vertical Action Stack --}}
                                <div class="w-full flex flex-col gap-2.5">
                                    <button type="button" @click="startScreeningWalk()" class="w-full min-h-[44px] group bg-[#22C55E] hover:bg-[#16A34A] hover:text-white text-[#06281E] font-extrabold text-xs px-4 py-2.5 rounded-2xl border-[3px] border-[#06281E] shadow-[4px_4px_0px_0px_#06281E] active:translate-x-[2px] active:translate-y-[2px] active:shadow-none transition-all flex items-center justify-between cursor-pointer">
                                        <span style="font-family: 'Syne', sans-serif;">Mulai Skrining</span>
                                        <span class="bg-[#BEF264] text-[#06281E] border-2 border-[#06281E] rounded-lg p-1 group-hover:translate-x-1 transition-transform">
                                            <x-icon name="arrow-right" class="size-3.5" />
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- STAGE 2 NEO-BRUTALISM CARD: REGISTRATION --}}
                    <div x-show="sceneReady && !isWalking && stage === 'REGISTRATION'" x-cloak class="neo-stage-card pointer-events-auto relative z-20 mt-auto w-full sm:max-w-sm rounded-[26px] bg-[#DCFCE7] border-[3px] border-[#06281E] shadow-[7px_7px_0px_0px_#06281E] overflow-hidden text-[#06281E]">
                        <div class="bg-[#16A34A] border-b-[3px] border-[#06281E] px-4 py-2.5 flex items-center justify-between text-white">
                            <span style="font-family: 'Syne', sans-serif;" class="font-extrabold text-[11px] uppercase tracking-wider">Meja Pendaftaran</span>
                            <span style="font-family: 'Syne', sans-serif;" class="bg-[#BEF264] text-[#06281E] font-extrabold text-[10px] px-2.5 py-0.5 rounded-full border-2 border-[#06281E]">2 / 4</span>
                        </div>
                        <div class="p-4">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="block sm:col-span-2">
                                <span class="text-[11px] font-bold text-slate-600">Nama Lengkap</span>
                                <input type="text" x-model="patient.name" class="mt-1 w-full min-h-[44px] lg:min-h-0 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold focus:border-[#0f8a7e] focus:outline-none">
                            </label>
                            <label class="block">
                                <span class="text-[11px] font-bold text-slate-600">Usia (tahun)</span>
                                <input type="number" min="1" max="120" x-model="patient.age" placeholder="Contoh: 22" class="mt-1 w-full min-h-[44px] lg:min-h-0 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold focus:border-[#0f8a7e] focus:outline-none">
                            </label>
                            <label class="block">
                                <span class="text-[11px] font-bold text-slate-600">Jenis Kelamin</span>
                                <select x-model="patient.gender" class="mt-1 w-full min-h-[44px] lg:min-h-0 rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold focus:border-[#0f8a7e] focus:outline-none">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </label>
                            <label class="block sm:col-span-2">
                                <span class="text-[11px] font-bold text-slate-600">Keluhan Utama Singkat</span>
                                <textarea x-model="patient.complaint" rows="2" placeholder="Contoh: Demam dan batuk sejak 2 hari lalu..." class="mt-1 w-full min-h-[44px] rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold focus:border-[#0f8a7e] focus:outline-none"></textarea>
                            </label>
                        </div>
                        <p x-show="formError" x-text="formError" class="mt-2 text-xs font-bold text-red-600"></p>
                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                            <button type="button" @click="goStage('GREETING')" class="min-h-[44px] lg:min-h-0 rounded-xl border-2 border-[#06281E] bg-white px-4 py-2 text-xs font-bold text-[#06281E] hover:bg-[#BEF264] cursor-pointer">Kembali</button>
                            <button type="button" @click="submitRegistration()" class="min-h-[44px] lg:min-h-0 flex-1 sm:flex-none inline-flex items-center justify-center gap-2 rounded-xl bg-[#22C55E] hover:bg-[#16A34A] hover:text-white px-4 py-2 text-xs font-extrabold text-[#06281E] border-[3px] border-[#06281E] shadow-[3px_3px_0px_0px_#06281E] cursor-pointer">
                                Lanjut ke Ruang Dokter <x-icon name="arrow-right" class="size-3.5" />
                            </button>
                        </div>
                        </div>
                    </div>

                    {{-- STAGE 3 NEO-BRUTALISM CARD: EXAMINATION --}}
                    <div x-show="sceneReady && !isWalking && stage === 'EXAMINATION'" x-cloak class="neo-stage-card pointer-events-auto relative z-20 mt-auto w-full sm:max-w-sm rounded-[26px] bg-[#DCFCE7] border-[3px] border-[#06281E] shadow-[7px_7px_0px_0px_#06281E] overflow-hidden text-[#06281E]">
                        <div class="bg-[#16A34A] border-b-[3px] border-[#06281E] px-4 py-2.5 flex items-center justify-between text-white">
                            <span style="font-family: 'Syne', sans-serif;" class="font-extrabold text-[11px] uppercase tracking-wider">Ruang Periksa • dr. Nusa</span>
                            <span style="font-family: 'Syne', sans-serif;" class="bg-[#BEF264] text-[#06281E] font-extrabold text-[10px] px-2.5 py-0.5 rounded-full border-2 border-[#06281E]">3 / 4</span>
                        </div>
                        <div class="p-4">

                        <div class="space-y-3 text-xs">
                            <div class="grid gap-2.5 sm:grid-cols-2">
                                <label class="block">
                                    <span class="text-[11px] font-bold text-slate-600">Sudah berapa lama dirasakan?</span>
                                    <select x-model="exam.duration" class="mt-1 w-full min-h-[44px] lg:min-h-0 rounded-xl border border-slate-200 bg-white px-3 py-2 font-semibold focus:border-[#0f8a7e] focus:outline-none">
                                        <option value="Hari ini">Hari ini</option>
                                        <option value="1–3 hari">1–3 hari</option>
                                        <option value="4–7 hari">4–7 hari</option>
                                        <option value="Lebih dari 1 minggu">Lebih dari 1 minggu</option>
                                    </select>
                                </label>
                                <label class="block">
                                    <span class="text-[11px] font-bold text-slate-600">Tingkat keparahan</span>
                                    <select x-model="exam.severity" class="mt-1 w-full min-h-[44px] lg:min-h-0 rounded-xl border border-slate-200 bg-white px-3 py-2 font-semibold focus:border-[#0f8a7e] focus:outline-none">
                                        <option value="Ringan">Ringan (masih bisa beraktivitas)</option>
                                        <option value="Sedang">Sedang (cukup mengganggu)</option>
                                        <option value="Berat">Berat (nyeri hebat / sulit aktivitas)</option>
                                    </select>
                                </label>
                            </div>

                            <div>
                                <span class="text-[11px] font-bold text-slate-600 block mb-1.5">Gejala penyerta yang dialami:</span>
                                <div class="flex flex-wrap gap-2 lg:gap-1.5">
                                    <template x-for="sym in symptomOptions" :key="sym">
                                        <button type="button" @click="toggleSymptom(sym)"
                                            :class="exam.symptoms.includes(sym) ? 'bg-[#0f8a7e] text-white border-[#0f8a7e]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                                            class="min-h-[44px] lg:min-h-0 rounded-full border px-3.5 py-2 lg:px-3 lg:py-1 text-[11px] font-bold transition cursor-pointer"
                                            x-text="sym"></button>
                                    </template>
                                </div>
                            </div>

                            <label class="block">
                                <span class="text-[11px] font-bold text-slate-600">Riwayat alergi obat / catatan tambahan (opsional)</span>
                                <input type="text" x-model="exam.allergy" placeholder="Contoh: Tidak ada alergi / sudah minum paracetamol" class="mt-1 w-full min-h-[44px] lg:min-h-0 rounded-xl border border-slate-200 bg-white px-3 py-2 font-semibold focus:border-[#0f8a7e] focus:outline-none">
                            </label>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                            <button type="button" @click="goStage('REGISTRATION')" class="min-h-[44px] lg:min-h-0 rounded-xl border-2 border-[#06281E] bg-white px-4 py-2 text-xs font-bold text-[#06281E] hover:bg-[#BEF264] cursor-pointer">Kembali</button>
                            <button type="button" @click="completeExamination()" class="min-h-[44px] lg:min-h-0 flex-1 sm:flex-none inline-flex items-center justify-center gap-2 rounded-xl bg-[#22C55E] hover:bg-[#16A34A] hover:text-white px-4 py-2 text-xs font-extrabold text-[#06281E] border-[3px] border-[#06281E] shadow-[3px_3px_0px_0px_#06281E] cursor-pointer">
                                Lihat Dokumen Hasil <x-icon name="arrow-right" class="size-3.5" />
                            </button>
                        </div>
                        </div>
                    </div>

                    {{-- MOBILE/TABLET SLIM PROGRESS STRIP (< 1024px) --}}
                    <div class="pointer-events-auto lg:hidden w-full max-w-[240px] sm:max-w-[270px] rounded-2xl bg-white/85 px-3 py-2 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/85 dark:border-slate-800">
                        <div class="flex items-center justify-between gap-2 text-[11px] font-bold">
                            <span class="text-slate-600 dark:text-slate-300">Progres: <strong class="text-slate-900 dark:text-white" x-text="`${progressPercent}%`"></strong></span>
                            <span class="text-[#0f8a7e]" x-text="stageBadge"></span>
                        </div>
                        <div class="mt-1 h-1.5 w-full overflow-hidden rounded-full bg-slate-200/80 dark:bg-slate-800">
                            <div class="h-full rounded-full bg-[#0f8a7e] transition-all duration-500" :style="`width: ${progressPercent}%`"></div>
                        </div>
                    </div>
                    </div>
                </section>

                {{-- RIGHT BENTO COLUMN (COMPACT CHIPS + WA ON MOBILE/TABLET, SLIM SIDEBAR DESKTOP) --}}
                <aside class="pointer-events-auto flex flex-col items-end lg:items-stretch gap-2 lg:gap-3 self-start">
                    {{-- Card 1: Progress (Desktop only; mobile/tablet uses slim strip above) --}}
                    <div class="hidden lg:block rounded-[26px] bg-white/85 p-5 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/85 dark:border-slate-800">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Progres Skrining</span>
                            <span class="grid size-8 place-items-center rounded-full bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300"><x-icon name="activity" class="size-4" /></span>
                        </div>
                        <div class="mt-3 flex items-end justify-between gap-2">
                            <p class="text-3xl font-black text-slate-900 dark:text-white" x-text="`${progressPercent}%`"></p>
                            <span class="rounded-full bg-teal-50 px-2.5 py-1 text-[11px] font-bold text-[#0f8a7e] dark:bg-teal-950/60" x-text="stageBadge"></span>
                        </div>
                        <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                            <div class="h-full rounded-full bg-[#0f8a7e] transition-all duration-500" :style="`width: ${progressPercent}%`"></div>
                        </div>
                    </div>

                    {{-- Card 2: Patient Summary (Compact Dropdown on Mobile/Tablet, Full on Desktop) --}}
                    <div class="w-full max-w-[190px] sm:max-w-[215px] lg:max-w-none rounded-2xl lg:rounded-[26px] bg-white/85 px-3 py-1.5 lg:p-5 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/85 dark:border-slate-800">
                        <button type="button" @click="mobilePatientOpen = !mobilePatientOpen" class="flex min-h-[44px] lg:min-h-0 w-full items-center justify-between gap-2 text-left lg:pointer-events-none cursor-pointer lg:cursor-default">
                            <div class="min-w-0">
                                <span class="text-[10px] lg:text-xs font-extrabold uppercase tracking-wider text-slate-400">Data Pasien</span>
                                <p class="lg:hidden truncate text-[11px] font-bold text-slate-700 dark:text-slate-200" x-text="`${patient.name || '-'} • ${patient.age || '-'} th`"></p>
                            </div>
                            <span class="flex items-center gap-1 shrink-0">
                                <span class="hidden lg:grid size-8 place-items-center rounded-full bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300"><x-icon name="user" class="size-4" /></span>
                                <svg class="size-4 text-slate-400 transition-transform lg:hidden" :class="mobilePatientOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </span>
                        </button>
                        <dl x-show="mobilePatientOpen" class="mt-2 pb-2 lg:mt-3 lg:pb-0 space-y-2 text-xs lg:!block border-t border-slate-100 dark:border-slate-800 pt-2.5 lg:border-t-0 lg:pt-0">
                            <div class="flex justify-between gap-2"><dt class="text-slate-400">Nama</dt><dd class="font-bold text-slate-800 dark:text-slate-100 text-right truncate" x-text="patient.name || '-'"></dd></div>
                            <div class="flex justify-between gap-2"><dt class="text-slate-400">Usia / Gender</dt><dd class="font-bold text-slate-800 dark:text-slate-100" x-text="`${patient.age || '-'} th • ${patient.gender}`"></dd></div>
                            <div class="border-t border-slate-100 dark:border-slate-800 pt-2">
                                <dt class="text-slate-400">Keluhan Utama</dt>
                                <dd class="mt-1 font-semibold text-slate-700 dark:text-slate-300 line-clamp-2" x-text="patient.complaint || 'Belum diisi'"></dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Card 3: Riwayat Skrining Pasien (Compact Dropdown on Mobile/Tablet, Full on Desktop) --}}
                    <div class="w-full max-w-[190px] sm:max-w-[215px] lg:max-w-none rounded-2xl lg:rounded-[26px] bg-white/85 px-3 py-1.5 lg:p-5 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/85 dark:border-slate-800">
                        <div class="flex min-h-[44px] lg:min-h-0 items-center justify-between gap-1.5">
                            <button type="button" @click="mobileHistoryOpen = !mobileHistoryOpen" class="flex min-w-0 flex-1 items-center gap-1.5 text-left lg:pointer-events-none cursor-pointer lg:cursor-default">
                                <span class="truncate text-[10px] lg:text-xs font-extrabold uppercase tracking-wider text-slate-400">Riwayat</span>
                                <span class="lg:hidden shrink-0 rounded-full bg-slate-100 dark:bg-slate-800 px-1.5 py-0.5 text-[10px] font-extrabold text-slate-600 dark:text-slate-300">{{ $recentScreenings->count() }}</span>
                                <svg class="size-4 shrink-0 text-slate-400 transition-transform lg:hidden" :class="mobileHistoryOpen ? 'rotate-180' : ''" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                            <button type="button" @click="switchTab('history')" class="inline-flex shrink-0 min-h-[44px] lg:min-h-0 items-center px-1 text-[11px] font-extrabold text-[#0f8a7e] hover:underline cursor-pointer">Semua &rarr;</button>
                        </div>
                        <div x-show="mobileHistoryOpen" class="pb-2 lg:pb-0 lg:!block">
                            <div class="mt-1.5 flex items-center gap-2">
                                <span class="rounded-full px-3 py-1 text-[11px] font-extrabold"
                                      :class="urgency === 'Tinggi' ? 'bg-red-100 text-red-700' : (urgency === 'Sedang' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700')"
                                      x-text="urgency ? `Urgensi: ${urgency}` : 'Menunggu Skrining'"></span>
                            </div>
                            @if ($recentScreenings->isNotEmpty())
                                <div class="mt-3 space-y-2">
                                    @foreach ($recentScreenings->take(3) as $scr)
                                        <div class="flex items-center justify-between gap-2 rounded-xl bg-slate-50 px-3 py-2 text-xs dark:bg-slate-800/70">
                                            <div class="min-w-0">
                                                <p class="font-bold text-slate-700 dark:text-slate-200 truncate">{{ $scr->created_at->format('d M Y, H:i') }}</p>
                                                <p class="text-[10px] text-slate-500 truncate">{{ $scr->recommendation }}</p>
                                            </div>
                                            <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-extrabold {{ $scr->is_emergency ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                                {{ $scr->is_emergency ? 'Darurat' : 'Normal' }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="mt-2 text-[11px] text-slate-500">Belum ada riwayat skrining. Klik <strong>Mulai Skrining</strong> untuk memulai.</p>
                            @endif
                        </div>
                    </div>

                    {{-- Card 4: Konsultasi WhatsApp (Compact Icon Button on Mobile/Tablet, Full Card on Desktop) --}}
                    <button type="button" @click="consultModalOpen = true" aria-label="Konsultasi WhatsApp Dokter" title="Konsultasi WhatsApp Dokter"
                        class="lg:hidden grid size-12 place-items-center rounded-2xl bg-emerald-600 text-white shadow-lg shadow-emerald-600/30 ring-2 ring-white/80 transition hover:bg-emerald-700 active:scale-95 dark:ring-slate-800 cursor-pointer">
                        <x-icon name="message-circle" class="size-5" />
                    </button>

                    <div class="hidden lg:block rounded-[26px] bg-white/85 p-5 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/85 dark:border-slate-800">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Konsultasi Dokter</span>
                            <span class="grid size-7 place-items-center rounded-full bg-emerald-50 text-emerald-600"><x-icon name="message-circle" class="size-3.5" /></span>
                        </div>
                        <textarea x-model="consult.complaint" rows="2" maxlength="2000" placeholder="Tulis keluhan singkat untuk konsultasi..."
                            class="mt-2.5 w-full min-h-[44px] rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-800 focus:border-[#0f8a7e] focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"></textarea>
                        <a :href="consultWhatsappUrl()" @click="submitConsultation()" target="_blank" rel="noopener noreferrer"
                           class="mt-2.5 flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-extrabold text-white shadow-md shadow-emerald-600/20 transition hover:bg-emerald-700">
                            <x-icon name="message-circle" class="size-4" />
                            <span>Chat WhatsApp Dokter</span>
                        </a>
                    </div>
                </aside>
            </div>

            {{-- BOTTOM STEPPER / TIMELINE BAR (1 HORIZONTAL ROW SCROLLABLE ON MOBILE, PILL ON DESKTOP) --}}
            <footer class="pointer-events-auto mx-auto w-full sm:w-fit max-w-full rounded-full bg-white/85 px-2 py-1.5 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/85 dark:border-slate-800">
                <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar">
                    <template x-for="(stepItem, idx) in steps" :key="stepItem.key">
                        <button type="button" @click="stepItem.key === 'GREETING' || stepItem.key === 'REGISTRATION' ? goStage(stepItem.key) : null"
                            class="flex shrink-0 min-h-[44px] sm:min-h-0 items-center gap-1.5 rounded-full px-3 py-1.5 sm:py-1 text-left transition cursor-pointer"
                            :class="stage === stepItem.key ? 'bg-slate-900 text-white shadow-sm dark:bg-[#0f8a7e]' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'">
                            <span class="grid size-5 shrink-0 place-items-center rounded-full text-[10px] font-extrabold"
                                  :class="stage === stepItem.key ? 'bg-[#0f8a7e] text-white dark:bg-slate-900' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-200'"
                                  x-text="`0${idx + 1}`"></span>
                            <span class="text-[11px] font-bold whitespace-nowrap" x-text="stepItem.label"></span>
                        </button>
                    </template>
                </div>
            </footer>
        </div>

        {{-- TAB 2: RIWAYAT SKRINING PASIEN (OVER 3D BACKGROUND) --}}
        <div x-show="activeTab === 'history'" x-cloak class="pointer-events-none grid flex-1 grid-cols-1 items-start gap-4 lg:gap-5 lg:grid-cols-[1fr_1fr]">
            <div class="pointer-events-auto lg:hidden">
                <button type="button" @click="switchTab('3d')" class="inline-flex min-h-[44px] items-center gap-2 rounded-full bg-white/90 px-4 py-2 text-xs font-extrabold text-slate-800 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/90 dark:border-slate-800 dark:text-white cursor-pointer">
                    <x-icon name="arrow-left" class="size-4 text-[#0f8a7e]" />
                    <span>Kembali ke Dashboard 3D</span>
                </button>
            </div>
            {{-- Riwayat Skrining Pasien --}}
            <section class="pointer-events-auto flex max-h-[540px] flex-col overflow-hidden rounded-[26px] border-[3px] border-[#06281E] bg-white/92 text-[#06281E] shadow-[6px_6px_0px_0px_#06281E] backdrop-blur-md">
                <div class="flex items-center justify-between border-b-[3px] border-[#06281E] bg-[#DCFCE7] px-5 py-3">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#16A34A]">Skrining Mandiri</span>
                        <h2 class="text-base font-extrabold text-[#06281E]" style="font-family: 'Syne', sans-serif;">Riwayat Skrining Anda</h2>
                    </div>
                    <span class="rounded-full border-2 border-[#06281E] bg-[#BEF264] px-2.5 py-0.5 text-[11px] font-extrabold">{{ $recentScreenings->count() }}</span>
                </div>
                <div class="divide-y-2 divide-[#06281E]/10 flex-1 overflow-y-auto">
                    @forelse ($recentScreenings as $screening)
                        <article class="flex flex-col gap-1.5 p-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-black text-[#0f8a7e]">{{ $screening->created_at->translatedFormat('d M Y, H:i') }}</span>
                                <span class="rounded-full border-2 border-[#06281E] px-2.5 py-0.5 text-[10px] font-extrabold {{ $screening->is_emergency ? 'bg-red-200 text-red-900' : 'bg-[#BEF264] text-[#06281E]' }}">
                                    {{ $screening->is_emergency ? 'Indikasi Darurat' : 'Normal' }}
                                </span>
                            </div>
                            <p class="text-xs font-semibold text-slate-700">{{ $screening->recommendation }}</p>
                        </article>
                    @empty
                        <div class="flex min-h-[200px] flex-col items-center justify-center p-6 text-center">
                            <p class="text-sm font-extrabold text-[#06281E]">Belum ada riwayat skrining</p>
                            <p class="mt-1 text-xs text-[#14532D]">Hasil skrining 3D Anda akan tercatat di sini.</p>
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- Riwayat Konsultasi WhatsApp --}}
            <section class="pointer-events-auto flex max-h-[540px] flex-col overflow-hidden rounded-[26px] border-[3px] border-[#06281E] bg-white/92 text-[#06281E] shadow-[6px_6px_0px_0px_#06281E] backdrop-blur-md">
                <div class="flex items-center justify-between border-b-[3px] border-[#06281E] bg-[#DCFCE7] px-5 py-3">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#16A34A]">Log Konsultasi</span>
                        <h2 class="text-base font-extrabold text-[#06281E]" style="font-family: 'Syne', sans-serif;">Riwayat WhatsApp</h2>
                    </div>
                    <span class="rounded-full border-2 border-[#06281E] bg-[#BEF264] px-2.5 py-0.5 text-[11px] font-extrabold">{{ ($consultations ?? collect())->count() }}</span>
                </div>
                <div class="divide-y-2 divide-[#06281E]/10 flex-1 overflow-y-auto">
                    @forelse ($consultations ?? [] as $item)
                        <div class="p-4 text-xs">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-extrabold text-[#0f8a7e]">{{ $item->created_at->format('d M Y, H:i') }}</span>
                                @if ($item->duration)
                                    <span class="rounded-full border border-[#06281E] bg-[#DCFCE7] px-2 py-0.5 text-[10px] font-bold">{{ $item->duration }}</span>
                                @endif
                            </div>
                            <p class="mt-1 text-slate-700">{{ $item->complaint }}</p>
                        </div>
                    @empty
                        <div class="flex min-h-[200px] items-center justify-center p-6 text-center text-xs font-bold text-[#14532D]">
                            Belum ada riwayat konsultasi WhatsApp.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        {{-- TAB 4: ULASAN PELAYANAN (OVER 3D BACKGROUND, NO SCREENING) --}}
        <div x-show="activeTab === 'reviews'" x-cloak class="pointer-events-none grid flex-1 grid-cols-1 items-start gap-4 lg:gap-5 md:grid-cols-2 lg:grid-cols-[380px_1fr_360px]">
            <div class="pointer-events-auto md:col-span-2 lg:hidden">
                <button type="button" @click="switchTab('3d')" class="inline-flex min-h-[44px] items-center gap-2 rounded-full bg-white/90 px-4 py-2 text-xs font-extrabold text-slate-800 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/90 dark:border-slate-800 dark:text-white cursor-pointer">
                    <x-icon name="arrow-left" class="size-4 text-[#0f8a7e]" />
                    <span>Kembali ke Dashboard 3D</span>
                </button>
            </div>
            <section class="pointer-events-auto overflow-hidden rounded-[26px] border-[3px] border-[#06281E] bg-[#DCFCE7]/95 text-[#06281E] shadow-[6px_6px_0px_0px_#06281E] backdrop-blur-md">
                <div class="flex items-center justify-between border-b-[3px] border-[#06281E] bg-[#16A34A] px-5 py-3 text-white">
                    <span class="font-display text-xs font-extrabold uppercase tracking-wider">Umpan Balik</span>
                    <span class="rounded-full border-2 border-[#06281E] bg-[#BEF264] px-2.5 py-0.5 text-[10px] font-extrabold text-[#06281E] uppercase">Ulasan</span>
                </div>
                <form method="POST" action="{{ route('member.reviews.store') }}" class="space-y-3 p-4 sm:p-5" style="font-family: 'DM Sans', sans-serif;">
                    @csrf
                    <input type="hidden" name="redirect_to" value="dashboard">
                    <input type="hidden" name="rating" :value="reviewRating">
                    <div>
                        <span class="text-xs font-extrabold text-[#06281E]">Penilaian Keseluruhan</span>
                        <div class="mt-1.5 flex items-center gap-1">
                            <template x-for="star in [1,2,3,4,5]" :key="star">
                                <button type="button" @click="reviewRating = star" class="grid size-11 lg:size-8 place-items-center rounded-lg transition hover:scale-110 cursor-pointer" :class="star <= reviewRating ? 'text-amber-400' : 'text-slate-300'" :aria-label="`Beri ${star} bintang`">
                                    <svg class="size-7 fill-current" viewBox="0 0 24 24"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.9-6.2-3.3L5.8 21l1.2-6.9-5-4.9 6.9-1z"/></svg>
                                </button>
                            </template>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                        <label class="block">
                            <span class="text-[11px] font-extrabold text-[#06281E]">Keramahan Staf</span>
                            <select name="staff_friendliness" class="mt-1 w-full min-h-[44px] lg:min-h-0 rounded-xl border-2 border-[#06281E] bg-white px-2.5 py-1.5 text-xs font-bold"><option value="">Pilih</option><option value="5">Sangat Baik</option><option value="4">Baik</option><option value="3">Cukup</option><option value="2">Kurang</option><option value="1">Sangat Kurang</option></select>
                        </label>
                        <label class="block">
                            <span class="text-[11px] font-extrabold text-[#06281E]">Kebersihan</span>
                            <select name="cleanliness" class="mt-1 w-full min-h-[44px] lg:min-h-0 rounded-xl border-2 border-[#06281E] bg-white px-2.5 py-1.5 text-xs font-bold"><option value="">Pilih</option><option value="5">Sangat Baik</option><option value="4">Baik</option><option value="3">Cukup</option><option value="2">Kurang</option><option value="1">Sangat Kurang</option></select>
                        </label>
                    </div>
                    <label class="block">
                        <span class="text-xs font-extrabold text-[#06281E]">Komentar (opsional)</span>
                        <textarea name="comment" rows="3" maxlength="2000" placeholder="Ceritakan pengalaman Anda..."
                            class="mt-1 w-full rounded-xl border-2 border-[#06281E] bg-white px-3.5 py-2 text-xs font-bold text-[#06281E] focus:outline-none">{{ old('comment') }}</textarea>
                    </label>
                    <button :disabled="reviewRating === 0" :class="reviewRating === 0 ? 'opacity-50 cursor-not-allowed' : ''"
                            class="w-full min-h-[44px] rounded-2xl border-[3px] border-[#06281E] bg-[#22C55E] px-4 py-2.5 text-xs font-extrabold text-[#06281E] shadow-[3px_3px_0px_0px_#06281E] transition hover:bg-[#16A34A] hover:text-white cursor-pointer" style="font-family: 'Syne', sans-serif;">
                        Kirim Ulasan
                    </button>
                </form>
            </section>

            <div class="hidden lg:block"></div>

            <section class="pointer-events-auto flex max-h-[500px] flex-col overflow-hidden rounded-[26px] border-[3px] border-[#06281E] bg-white/92 text-[#06281E] shadow-[6px_6px_0px_0px_#06281E] backdrop-blur-md">
                <div class="flex items-center justify-between border-b-[3px] border-[#06281E] bg-[#DCFCE7] px-5 py-3">
                    <h2 class="text-sm font-extrabold text-[#06281E]" style="font-family: 'Syne', sans-serif;">Ulasan Anda Sebelumnya</h2>
                    <span class="rounded-full border-2 border-[#06281E] bg-[#BEF264] px-2.5 py-0.5 text-[11px] font-extrabold">{{ ($reviews ?? collect())->count() }}</span>
                </div>
                <div class="divide-y-2 divide-[#06281E]/10 flex-1 overflow-y-auto">
                    @forelse ($reviews ?? [] as $review)
                        <article class="p-4 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="font-extrabold text-amber-500">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                                <span class="text-[11px] text-slate-500">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                            @if ($review->comment)
                                <p class="mt-1.5 text-slate-700">{{ $review->comment }}</p>
                            @endif
                        </article>
                    @empty
                        <div class="flex min-h-[180px] items-center justify-center p-6 text-center text-xs font-bold text-[#14532D]">
                            Belum ada ulasan yang dikirim.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>

    {{-- STAGE 4: POP-UP 1 DOKUMEN 3D DI TENGAH LAYAR (BACKGROUND BLUR + TOMBOL MENYATU) --}}
    <div x-show="stage === 'RESULT_DOCUMENT'" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex flex-col items-center justify-center overflow-y-auto bg-slate-950/55 p-3 sm:p-4 backdrop-blur-md">
        <div x-show="stage === 'RESULT_DOCUMENT'" x-transition.scale.95 class="relative my-auto flex w-full max-w-3xl flex-col items-center">
            <div class="mb-2 flex items-center gap-2 rounded-full bg-white/15 px-4 py-1.5 text-center text-[11px] sm:text-xs font-bold text-white backdrop-blur-md border border-white/20">
                <span>Dokumen Hasil Skrining 3D • Geser untuk memutar dokumen</span>
            </div>

            {{-- Single 3D Document Canvas (isi hasil skrining tercetak langsung di permukaan 3D dokumen) --}}
            <div id="document3dCanvas" class="h-[52vh] min-h-[300px] max-h-[460px] w-full max-w-2xl cursor-grab active:cursor-grabbing sm:h-[520px] sm:max-h-[68vh]"></div>

            {{-- Integrated Action Bar at Document Foot --}}
            <div class="mt-2 flex w-full sm:w-auto flex-col sm:flex-row flex-wrap items-stretch sm:items-center justify-center gap-2.5 sm:gap-3 rounded-2xl bg-white/95 p-3 sm:px-5 sm:py-3 shadow-2xl backdrop-blur-xl border border-white">
                <button type="button" @click="restartScreening()" class="min-h-[44px] rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-100 cursor-pointer">
                    Ulangi Skrining
                </button>
                <a :href="whatsappUrl()" @click="logWhatsApp()" target="_blank" rel="noopener noreferrer"
                   class="inline-flex min-h-[44px] items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-2.5 text-xs font-extrabold text-white shadow-lg shadow-emerald-600/25 transition hover:bg-emerald-700">
                    <x-icon name="message-circle" class="size-4" />
                    Lanjut ke WhatsApp Dokter
                </a>
            </div>
        </div>
    </div>

    {{-- MOBILE/TABLET CONSULTATION POPUP (< 1024px) --}}
    <div x-show="consultModalOpen" x-cloak x-transition.opacity @click.self="consultModalOpen = false"
         class="fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-slate-950/50 p-3 sm:p-4 backdrop-blur-sm lg:hidden">
        <div x-show="consultModalOpen" x-transition class="w-full max-w-sm rounded-3xl border border-white/80 bg-white p-4 shadow-2xl dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <span class="grid size-8 place-items-center rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-950/60"><x-icon name="message-circle" class="size-4" /></span>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700 dark:text-slate-200">Konsultasi Dokter</span>
                </div>
                <button type="button" @click="consultModalOpen = false" aria-label="Tutup" class="grid size-11 -mr-2 place-items-center rounded-full text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer">
                    <x-icon name="x" class="size-4" />
                </button>
            </div>
            <textarea x-model="consult.complaint" rows="3" maxlength="2000" placeholder="Tulis keluhan singkat untuk konsultasi..."
                class="mt-2.5 w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs font-semibold text-slate-800 focus:border-[#0f8a7e] focus:bg-white focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"></textarea>
            <a :href="consultWhatsappUrl()" @click="submitConsultation(); consultModalOpen = false" target="_blank" rel="noopener noreferrer"
               class="mt-3 flex min-h-[44px] w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-extrabold text-white shadow-md shadow-emerald-600/20 transition hover:bg-emerald-700">
                <x-icon name="message-circle" class="size-4" />
                <span>Chat WhatsApp Dokter</span>
            </a>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('member3dDashboard', () => ({
            activeTab: new URLSearchParams(window.location.search).get('tab') || @json($errors->any() ? 'reviews' : '3d'),
            mobileMenuOpen: false,
            mobilePatientOpen: false,
            mobileHistoryOpen: false,
            consultModalOpen: false,
            sceneReady: false,
            reviewRating: 0,
            consult: {
                complaint: '',
                duration: '',
            },
            loadPercent: 5,
            loadLabel: 'Menyiapkan Ruang 3D Klinik...',
            stage: 'GREETING',
            cameraMode: 'GREETING',
            isWalking: false,
            walkingLabel: 'dr. Nusa sedang menuju pintu masuk klinik...',
            formError: '',
            urgency: '',
            documentSummary: '',
            symptomOptions: ['Demam', 'Batuk / Pilek', 'Pusing / Mual', 'Lemas', 'Sesak Napas', 'Nyeri Dada'],
            exam: {
                duration: '1–3 hari',
                severity: 'Sedang',
                symptoms: [],
                allergy: '',
            },
            steps: [
                { key: 'GREETING', label: 'Sapaan Dokter' },
                { key: 'REGISTRATION', label: 'Meja Pendaftaran' },
                { key: 'EXAMINATION', label: 'Ruang Periksa' },
                { key: 'RESULT_DOCUMENT', label: 'Dokumen Hasil' },
            ],
            patient: {
                name: @js(auth()->user()->name),
                age: @js(auth()->user()->birth_date ? auth()->user()->birth_date->age : ''),
                gender: @js(auth()->user()->gender === 'perempuan' ? 'Perempuan' : 'Laki-laki'),
                complaint: '',
            },

            init() {
                window.addEventListener('screening3d:progress', (e) => {
                    this.loadPercent = e.detail.percent;
                    this.loadLabel = e.detail.label;
                });
                window.addEventListener('screening3d:ready', () => {
                    this.sceneReady = true;
                    if (this.activeTab !== '3d') {
                        window.Screening3D?.setAmbientWalk(true);
                    }
                    this.$nextTick(() => window.Screening3D?.animateStageCard('.neo-stage-card'));
                });
            },

            switchTab(tab) {
                this.activeTab = tab;
                window.Screening3D?.setAmbientWalk(tab !== '3d');
                if (tab === '3d') {
                    this.$nextTick(() => window.Screening3D?.animateStageCard('.neo-stage-card'));
                }
            },

            consultWhatsappUrl() {
                const wa = @js($whatsappNumber ?? '6282141190600');
                const msg = `Halo Dokter KLIK Pratama UNUSA, saya ${this.patient.name}.\n\nKeluhan: ${this.consult.complaint}${this.consult.duration ? '\nDurasi: ' + this.consult.duration : ''}`;
                return `https://wa.me/${wa}?text=${encodeURIComponent(msg)}`;
            },

            submitConsultation() {
                if (!this.consult.complaint.trim()) return;
                fetch(@js(route('member.consultation.store')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        complaint: this.consult.complaint,
                        duration: this.consult.duration,
                        whatsapp_url: this.consultWhatsappUrl(),
                    }),
                }).catch(() => {});
            },

            get stageBadge() {
                return {
                    GREETING: '01 • Lobby Klinik',
                    REGISTRATION: '02 • Meja Pendaftaran',
                    EXAMINATION: '03 • Ruang Pemeriksaan',
                    RESULT_DOCUMENT: '04 • Dokumen Hasil',
                }[this.stage] || 'Klinik 3D';
            },

            get progressPercent() {
                return { GREETING: 25, REGISTRATION: 50, EXAMINATION: 75, RESULT_DOCUMENT: 100 }[this.stage] || 25;
            },

            canEnterExam() {
                return this.patient.name.trim() !== '' && this.patient.complaint.trim() !== '';
            },

            focusCamera(mode) {
                this.cameraMode = mode;
                window.Screening3D?.setStage(mode);
            },

            resetCamera() {
                this.cameraMode = this.stage;
                window.Screening3D?.setStage(this.stage);
            },

            goStage(nextStage) {
                this.stage = nextStage;
                this.cameraMode = nextStage;
                window.Screening3D?.setStage(nextStage);
                this.$nextTick(() => window.Screening3D?.animateStageCard('.neo-stage-card'));
            },

            startScreeningWalk() {
                this.isWalking = true;
                this.walkingLabel = 'dr. Nusa berjalan menuju pintu masuk klinik...';
                window.Screening3D?.walkToRegistration(() => {
                    this.isWalking = false;
                    this.stage = 'REGISTRATION';
                    this.cameraMode = 'REGISTRATION';
                    this.$nextTick(() => window.Screening3D?.animateStageCard('.neo-stage-card'));
                });
            },

            submitRegistration() {
                if (!this.patient.name.trim() || !this.patient.complaint.trim()) {
                    this.formError = 'Nama lengkap dan keluhan utama wajib diisi.';
                    return;
                }
                this.formError = '';
                this.isWalking = true;
                this.walkingLabel = 'dr. Nusa berjalan menyusuri koridor menuju Ruang Periksa...';
                window.Screening3D?.walkToExamination(() => {
                    this.isWalking = false;
                    this.stage = 'EXAMINATION';
                    this.cameraMode = 'EXAMINATION';
                    this.$nextTick(() => window.Screening3D?.animateStageCard('.neo-stage-card'));
                });
            },

            toggleSymptom(sym) {
                if (this.exam.symptoms.includes(sym)) {
                    this.exam.symptoms = this.exam.symptoms.filter(s => s !== sym);
                } else {
                    this.exam.symptoms.push(sym);
                }
            },

            async completeExamination() {
                const highRisk = this.exam.symptoms.includes('Sesak Napas')
                    || this.exam.symptoms.includes('Nyeri Dada')
                    || this.exam.severity === 'Berat';
                this.urgency = highRisk ? 'Tinggi' : (this.exam.severity === 'Sedang' ? 'Sedang' : 'Rendah');

                const rec = highRisk
                    ? 'Terindikasi keluhan perlu kewaspadaan tinggi. Segera konsultasi ke dokter atau menuju IGD terdekat.'
                    : 'Silakan lanjutkan konsultasi dengan dokter KLIK Pratama UNUSA via WhatsApp atau kunjungi klinik.';

                const symptomsStr = this.exam.symptoms.length > 0 ? this.exam.symptoms.join(', ') : 'Tidak ada gejala tambahan';
                this.documentSummary = `Keluhan Utama: ${this.patient.complaint}\nDurasi: ${this.exam.duration} | Keparahan: ${this.exam.severity}\nGejala: ${symptomsStr}\nAlergi/Obat: ${this.exam.allergy || 'Tidak ada'}`;

                window.Screening3D?.updateDocumentData({
                    name: this.patient.name,
                    age: this.patient.age,
                    gender: this.patient.gender,
                    complaint: this.patient.complaint,
                    duration: this.exam.duration,
                    severity: this.exam.severity,
                    symptoms: this.exam.symptoms,
                    allergy: this.exam.allergy,
                    urgency: this.urgency,
                    recommendation: rec,
                    date: @js(now()->translatedFormat('d M Y, H:i')),
                });

                try {
                    await fetch(@js(route('member.screening.store')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            answers: {
                                patient: this.patient,
                                exam: this.exam,
                                urgency: this.urgency,
                            },
                            is_emergency: highRisk,
                            recommendation: rec,
                        }),
                    });
                } catch (_) {}

                this.goStage('RESULT_DOCUMENT');
            },

            whatsappUrl() {
                const wa = @js($whatsappNumber ?? '6282141190600');
                const msg = `Halo Dokter KLIK Pratama UNUSA, saya ${this.patient.name} (${this.patient.age || '-'} th, ${this.patient.gender}) telah menyelesaikan Skrining 3D.\n\nUrgensi: ${this.urgency || 'Sedang'}\n${this.documentSummary}`;
                return `https://wa.me/${wa}?text=${encodeURIComponent(msg)}`;
            },

            logWhatsApp() {
                fetch(@js(route('member.consultation.store')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        complaint: `[Skrining 3D - Urgensi ${this.urgency || 'Sedang'}] ${this.patient.complaint}`,
                        duration: this.exam.duration,
                        whatsapp_url: this.whatsappUrl(),
                    }),
                }).catch(() => {});
            },

            restartScreening() {
                this.urgency = '';
                this.documentSummary = '';
                this.patient.complaint = '';
                this.exam.symptoms = [];
                this.exam.allergy = '';
                this.goStage('GREETING');
            },
        }));
    });
</script>
@endsection
