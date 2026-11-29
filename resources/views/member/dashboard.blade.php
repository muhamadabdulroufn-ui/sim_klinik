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
        {{-- TOP PILL NAVIGATION BAR --}}
        <header class="pointer-events-auto flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-full bg-white/85 px-4 py-2 shadow-sm backdrop-blur-xl border border-white">
                <span class="grid size-8 place-items-center rounded-full bg-[#0f8a7e] text-white">
                    <x-icon name="heart-pulse" class="size-4" />
                </span>
                <span class="text-sm font-extrabold tracking-tight text-slate-900">KLIK UNUSA</span>
            </a>

            {{-- Center Pill Tabs --}}
            <nav class="flex flex-wrap items-center gap-1 rounded-full bg-white/85 p-1.5 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/85 dark:border-slate-800">
                <button type="button" @click="switchTab('3d')"
                    :class="activeTab === '3d' ? 'bg-slate-900 text-white shadow-sm dark:bg-[#0f8a7e]' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'"
                    class="rounded-full px-4 py-2 text-xs font-bold transition cursor-pointer">
                    Dashboard 3D
                </button>
                <button type="button" @click="switchTab('reviews')"
                    :class="activeTab === 'reviews' ? 'bg-slate-900 text-white shadow-sm dark:bg-[#0f8a7e]' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'"
                    class="rounded-full px-4 py-2 text-xs font-bold transition cursor-pointer">
                    Ulasan
                </button>
            </nav>

            {{-- Right Actions --}}
            <div class="flex items-center gap-2">
                <button type="button" @click="$store.theme.toggle()" title="Ganti Tema Gelap / Terang"
                    class="inline-flex size-9 items-center justify-center rounded-full bg-white/85 text-slate-700 shadow-sm backdrop-blur-xl border border-white transition hover:bg-white dark:bg-slate-900/85 dark:border-slate-800 dark:text-slate-200 dark:hover:bg-slate-800 cursor-pointer" aria-label="Ganti Tema">
                    <x-icon name="sun" class="hidden size-4 text-amber-400 dark:block" />
                    <x-icon name="moon" class="size-4 text-slate-700 dark:hidden" />
                </button>
                <a href="{{ route('lang.switch', app()->getLocale() === 'id' ? 'en' : 'id') }}" title="Ganti Bahasa"
                   class="inline-flex h-9 items-center gap-1 rounded-full bg-white/85 px-3 text-xs font-extrabold uppercase text-slate-700 shadow-sm backdrop-blur-xl border border-white transition hover:bg-white dark:bg-slate-900/85 dark:border-slate-800 dark:text-slate-200 dark:hover:bg-slate-800">
                    <x-icon name="globe" class="size-3.5 text-[#0f8a7e]" />
                    <span>{{ strtoupper(app()->getLocale()) }}</span>
                </a>
                <button type="button" @click="resetCamera()" class="inline-flex items-center gap-1.5 rounded-full bg-white/85 px-3.5 py-2 text-xs font-bold text-slate-700 shadow-sm backdrop-blur-xl border border-white transition hover:bg-white dark:bg-slate-900/85 dark:border-slate-800 dark:text-slate-200 dark:hover:bg-slate-800 cursor-pointer">
                    <x-icon name="scan-heart" class="size-4 text-[#0f8a7e]" />
                    <span class="hidden sm:inline">Reset Kamera</span>
                </button>
                <div class="flex items-center gap-2 rounded-full bg-white/85 py-1.5 pl-1.5 pr-3.5 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/85 dark:border-slate-800">
                    <span class="grid size-7 place-items-center rounded-full bg-teal-100 text-xs font-extrabold text-[#0f8a7e]">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="hidden sm:inline text-xs font-bold text-slate-700 dark:text-slate-200">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        {{-- TAB 1: 3D DASHBOARD SKRINING KLINIK (FULL-WIDTH STRUCTO LAYOUT) --}}
        <div x-show="activeTab === '3d'" class="flex flex-1 flex-col justify-between gap-4">
            <div class="grid flex-1 grid-cols-1 gap-4 lg:grid-cols-[56px_1fr_290px] items-stretch">
                {{-- LEFT COMPACT FLOATING ICON DOCK (PENDEK DI KIRI BAWAH SEPERTI STRUCTO) --}}
                <aside class="pointer-events-auto flex lg:flex-col items-center justify-center gap-2 self-end h-fit rounded-full bg-white/80 p-2 shadow-sm backdrop-blur-xl border border-white">
                    <button type="button" @click="focusCamera('OVERVIEW')" title="Overview Denah"
                        :class="cameraMode === 'OVERVIEW' ? 'bg-[#111111] text-white shadow-sm' : 'text-zinc-500 hover:bg-zinc-100'"
                        class="grid size-10 place-items-center rounded-full transition cursor-pointer">
                        <x-icon name="building" class="size-4" />
                    </button>
                    <button type="button" @click="goStage('GREETING')" title="01. Lobby & Sapaan"
                        :class="stage === 'GREETING' && cameraMode !== 'OVERVIEW' ? 'bg-[#111111] text-white shadow-sm' : 'text-zinc-500 hover:bg-zinc-100'"
                        class="grid size-10 place-items-center rounded-full transition cursor-pointer">
                        <x-icon name="home" class="size-4" />
                    </button>
                    <button type="button" @click="goStage('REGISTRATION')" title="02. Meja Pendaftaran"
                        :class="stage === 'REGISTRATION' && cameraMode !== 'OVERVIEW' ? 'bg-[#111111] text-white shadow-sm' : 'text-zinc-500 hover:bg-zinc-100'"
                        class="grid size-10 place-items-center rounded-full transition cursor-pointer">
                        <x-icon name="user" class="size-4" />
                    </button>
                    <button type="button" @click="canEnterExam() ? goStage('EXAMINATION') : null" title="03. Ruang Pemeriksaan"
                        :class="stage === 'EXAMINATION' && cameraMode !== 'OVERVIEW' ? 'bg-[#111111] text-white shadow-sm' : 'text-zinc-500 hover:bg-zinc-100'"
                        class="grid size-10 place-items-center rounded-full transition cursor-pointer">
                        <x-icon name="stethoscope" class="size-4" />
                    </button>
                    <div class="hidden lg:block h-px w-6 bg-zinc-200 my-1"></div>
                    <button type="button" @click="switchTab('history')" title="Riwayat Skrining"
                        :class="activeTab === 'history' ? 'bg-[#111111] text-white shadow-sm' : 'text-zinc-500 hover:bg-zinc-100'"
                        class="grid size-10 place-items-center rounded-full transition cursor-pointer">
                        <x-icon name="list-ordered" class="size-4" />
                    </button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar" aria-label="Keluar"
                            class="grid size-10 place-items-center rounded-full text-red-500 transition hover:bg-red-50 hover:text-red-600 cursor-pointer">
                            <x-icon name="log-out" class="size-4" />
                        </button>
                    </form>
                </aside>

                {{-- CENTER STAGE: OPEN SPACE FOR 3D HIGHLIGHT + FLOATING STEP OVERLAY --}}
                <section class="relative flex min-h-[460px] flex-col justify-between overflow-visible">
                    <div class="pointer-events-none relative z-20 pt-1 pl-1">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/80 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-[#0f8a7e] backdrop-blur-sm border border-white/90">
                            <span class="size-2 rounded-full bg-[#0f8a7e] animate-pulse"></span>
                            <span x-text="stageBadge"></span>
                        </span>
                        <h1 class="mt-2.5 text-3xl font-medium tracking-[-0.025em] leading-[1.08] text-[#111111] sm:text-[42px]">
                            Skrining Klinik<br><span class="font-bold text-[#0f8a7e]">KLIK UNUSA 3D</span>
                        </h1>
                        <p class="mt-2 max-w-[240px] text-xs leading-relaxed text-zinc-500">
                            Geser latar 3D untuk memutar kamera, atau ikuti alur dr. Nusa.
                        </p>
                    </div>

                    {{-- WALKING BANNER INDICATOR --}}
                    <div x-show="isWalking" x-cloak x-transition class="pointer-events-none relative z-20 mx-auto my-auto rounded-full border-[3px] border-[#06281E] bg-[#BEF264] px-5 py-2 text-xs font-extrabold text-[#06281E] shadow-[4px_4px_0px_0px_#06281E]">
                        <span class="inline-block size-2 rounded-full bg-[#16A34A] animate-ping mr-2"></span>
                        <span x-text="walkingLabel"></span>
                    </div>

                    {{-- STAGE 1 NEO-BRUTALISM VERTICAL CARD: GREETING --}}
                    <div x-show="sceneReady && !isWalking && stage === 'GREETING'" class="neo-stage-card pointer-events-auto relative z-20 mt-auto w-full max-w-[310px]">
                        <div class="relative bg-[#DCFCE7] border-[3px] border-[#06281E] rounded-[26px] overflow-hidden shadow-[7px_7px_0px_0px_#06281E] text-[#06281E]">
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
                                    <button type="button" @click="startScreeningWalk()" class="w-full group bg-[#22C55E] hover:bg-[#16A34A] hover:text-white text-[#06281E] font-extrabold text-xs px-4 py-2.5 rounded-2xl border-[3px] border-[#06281E] shadow-[4px_4px_0px_0px_#06281E] active:translate-x-[2px] active:translate-y-[2px] active:shadow-none transition-all flex items-center justify-between cursor-pointer">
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
                    <div x-show="sceneReady && !isWalking && stage === 'REGISTRATION'" x-cloak class="neo-stage-card pointer-events-auto relative z-20 mt-auto max-w-sm rounded-[26px] bg-[#DCFCE7] border-[3px] border-[#06281E] shadow-[7px_7px_0px_0px_#06281E] overflow-hidden text-[#06281E]">
                        <div class="bg-[#16A34A] border-b-[3px] border-[#06281E] px-4 py-2.5 flex items-center justify-between text-white">
                            <span style="font-family: 'Syne', sans-serif;" class="font-extrabold text-[11px] uppercase tracking-wider">Meja Pendaftaran</span>
                            <span style="font-family: 'Syne', sans-serif;" class="bg-[#BEF264] text-[#06281E] font-extrabold text-[10px] px-2.5 py-0.5 rounded-full border-2 border-[#06281E]">2 / 4</span>
                        </div>
                        <div class="p-4">
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label class="block sm:col-span-2">
                                <span class="text-[11px] font-bold text-slate-600">Nama Lengkap</span>
                                <input type="text" x-model="patient.name" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold focus:border-[#0f8a7e] focus:outline-none">
                            </label>
                            <label class="block">
                                <span class="text-[11px] font-bold text-slate-600">Usia (tahun)</span>
                                <input type="number" min="1" max="120" x-model="patient.age" placeholder="Contoh: 22" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold focus:border-[#0f8a7e] focus:outline-none">
                            </label>
                            <label class="block">
                                <span class="text-[11px] font-bold text-slate-600">Jenis Kelamin</span>
                                <select x-model="patient.gender" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold focus:border-[#0f8a7e] focus:outline-none">
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </label>
                            <label class="block sm:col-span-2">
                                <span class="text-[11px] font-bold text-slate-600">Keluhan Utama Singkat</span>
                                <textarea x-model="patient.complaint" rows="2" placeholder="Contoh: Demam dan batuk sejak 2 hari lalu..." class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold focus:border-[#0f8a7e] focus:outline-none"></textarea>
                            </label>
                        </div>
                        <p x-show="formError" x-text="formError" class="mt-2 text-xs font-bold text-red-600"></p>
                        <div class="mt-4 flex items-center justify-between gap-2">
                            <button type="button" @click="goStage('GREETING')" class="rounded-xl border-2 border-[#06281E] bg-white px-3 py-2 text-xs font-bold text-[#06281E] hover:bg-[#BEF264] cursor-pointer">Kembali</button>
                            <button type="button" @click="submitRegistration()" class="inline-flex items-center gap-2 rounded-xl bg-[#22C55E] hover:bg-[#16A34A] hover:text-white px-4 py-2 text-xs font-extrabold text-[#06281E] border-[3px] border-[#06281E] shadow-[3px_3px_0px_0px_#06281E] cursor-pointer">
                                Lanjut ke Ruang Dokter <x-icon name="arrow-right" class="size-3.5" />
                            </button>
                        </div>
                        </div>
                    </div>

                    {{-- STAGE 3 NEO-BRUTALISM CARD: EXAMINATION --}}
                    <div x-show="sceneReady && !isWalking && stage === 'EXAMINATION'" x-cloak class="neo-stage-card pointer-events-auto relative z-20 mt-auto w-full max-w-sm rounded-[26px] bg-[#DCFCE7] border-[3px] border-[#06281E] shadow-[7px_7px_0px_0px_#06281E] overflow-hidden text-[#06281E]">
                        <div class="bg-[#16A34A] border-b-[3px] border-[#06281E] px-4 py-2.5 flex items-center justify-between text-white">
                            <span style="font-family: 'Syne', sans-serif;" class="font-extrabold text-[11px] uppercase tracking-wider">Ruang Periksa • dr. Nusa</span>
                            <span style="font-family: 'Syne', sans-serif;" class="bg-[#BEF264] text-[#06281E] font-extrabold text-[10px] px-2.5 py-0.5 rounded-full border-2 border-[#06281E]">3 / 4</span>
                        </div>
                        <div class="p-4">

                        <div class="space-y-3 text-xs">
                            <div class="grid gap-2.5 sm:grid-cols-2">
                                <label class="block">
                                    <span class="text-[11px] font-bold text-slate-600">Sudah berapa lama dirasakan?</span>
                                    <select x-model="exam.duration" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 font-semibold focus:border-[#0f8a7e] focus:outline-none">
                                        <option value="Hari ini">Hari ini</option>
                                        <option value="1–3 hari">1–3 hari</option>
                                        <option value="4–7 hari">4–7 hari</option>
                                        <option value="Lebih dari 1 minggu">Lebih dari 1 minggu</option>
                                    </select>
                                </label>
                                <label class="block">
                                    <span class="text-[11px] font-bold text-slate-600">Tingkat keparahan</span>
                                    <select x-model="exam.severity" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 font-semibold focus:border-[#0f8a7e] focus:outline-none">
                                        <option value="Ringan">Ringan (masih bisa beraktivitas)</option>
                                        <option value="Sedang">Sedang (cukup mengganggu)</option>
                                        <option value="Berat">Berat (nyeri hebat / sulit aktivitas)</option>
                                    </select>
                                </label>
                            </div>

                            <div>
                                <span class="text-[11px] font-bold text-slate-600 block mb-1.5">Gejala penyerta yang dialami:</span>
                                <div class="flex flex-wrap gap-1.5">
                                    <template x-for="sym in symptomOptions" :key="sym">
                                        <button type="button" @click="toggleSymptom(sym)"
                                            :class="exam.symptoms.includes(sym) ? 'bg-[#0f8a7e] text-white border-[#0f8a7e]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50'"
                                            class="rounded-full border px-3 py-1 text-[11px] font-bold transition cursor-pointer"
                                            x-text="sym"></button>
                                    </template>
                                </div>
                            </div>

                            <label class="block">
                                <span class="text-[11px] font-bold text-slate-600">Riwayat alergi obat / catatan tambahan (opsional)</span>
                                <input type="text" x-model="exam.allergy" placeholder="Contoh: Tidak ada alergi / sudah minum paracetamol" class="mt-1 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 font-semibold focus:border-[#0f8a7e] focus:outline-none">
                            </label>
                        </div>

                        <div class="mt-4 flex items-center justify-between gap-2">
                            <button type="button" @click="goStage('REGISTRATION')" class="rounded-xl border-2 border-[#06281E] bg-white px-3 py-2 text-xs font-bold text-[#06281E] hover:bg-[#BEF264] cursor-pointer">Kembali</button>
                            <button type="button" @click="completeExamination()" class="inline-flex items-center gap-2 rounded-xl bg-[#22C55E] hover:bg-[#16A34A] hover:text-white px-4 py-2 text-xs font-extrabold text-[#06281E] border-[3px] border-[#06281E] shadow-[3px_3px_0px_0px_#06281E] cursor-pointer">
                                Lihat Dokumen Hasil <x-icon name="arrow-right" class="size-3.5" />
                            </button>
                        </div>
                        </div>
                    </div>
                </section>

                {{-- RIGHT BENTO COLUMN (SLIM EDGE CARDS) --}}
                <aside class="pointer-events-auto flex flex-col gap-3 self-start">
                    {{-- Card 1: Progress --}}
                    <div class="rounded-[26px] bg-white/85 p-5 shadow-sm backdrop-blur-xl border border-white">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Progres Skrining</span>
                            <span class="grid size-8 place-items-center rounded-full bg-slate-100 text-slate-600"><x-icon name="activity" class="size-4" /></span>
                        </div>
                        <div class="mt-3 flex items-end justify-between">
                            <p class="text-3xl font-black text-slate-900" x-text="`${progressPercent}%`"></p>
                            <span class="rounded-full bg-teal-50 px-2.5 py-1 text-[11px] font-bold text-[#0f8a7e]" x-text="stageBadge"></span>
                        </div>
                        <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-[#0f8a7e] transition-all duration-500" :style="`width: ${progressPercent}%`"></div>
                        </div>
                    </div>

                    {{-- Card 2: Patient Summary --}}
                    <div class="rounded-[26px] bg-white/85 p-5 shadow-sm backdrop-blur-xl border border-white">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Data Pasien</span>
                            <span class="grid size-8 place-items-center rounded-full bg-slate-100 text-slate-600"><x-icon name="user" class="size-4" /></span>
                        </div>
                        <dl class="mt-3 space-y-2 text-xs">
                            <div class="flex justify-between gap-2"><dt class="text-slate-400">Nama</dt><dd class="font-bold text-slate-800 text-right" x-text="patient.name || '-'"></dd></div>
                            <div class="flex justify-between gap-2"><dt class="text-slate-400">Usia / Gender</dt><dd class="font-bold text-slate-800" x-text="`${patient.age || '-'} th • ${patient.gender}`"></dd></div>
                            <div class="border-t border-slate-100 pt-2">
                                <dt class="text-slate-400">Keluhan Utama</dt>
                                <dd class="mt-1 font-semibold text-slate-700 line-clamp-2" x-text="patient.complaint || 'Belum diisi'"></dd>
                            </div>
                        </dl>
                    </div>

                    {{-- Card 3: Riwayat Skrining Pasien --}}
                    <div class="rounded-[26px] bg-white/85 p-5 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/85 dark:border-slate-800">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Riwayat Skrining</span>
                            <button type="button" @click="switchTab('history')" class="text-[11px] font-extrabold text-[#0f8a7e] hover:underline cursor-pointer">Semua &rarr;</button>
                        </div>
                        <div class="mt-2.5 flex items-center gap-2">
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

                    {{-- Card 4: Konsultasi WhatsApp Langsung di Dashboard 3D --}}
                    <div class="rounded-[26px] bg-white/85 p-5 shadow-sm backdrop-blur-xl border border-white dark:bg-slate-900/85 dark:border-slate-800">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Konsultasi Dokter</span>
                            <span class="grid size-7 place-items-center rounded-full bg-emerald-50 text-emerald-600"><x-icon name="message-circle" class="size-3.5" /></span>
                        </div>
                        <textarea x-model="consult.complaint" rows="2" maxlength="2000" placeholder="Tulis keluhan singkat untuk konsultasi..."
                            class="mt-2.5 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-slate-800 focus:border-[#0f8a7e] focus:outline-none dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100"></textarea>
                        <a :href="consultWhatsappUrl()" @click="submitConsultation()" target="_blank" rel="noopener noreferrer"
                           class="mt-2.5 flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-extrabold text-white shadow-md shadow-emerald-600/20 transition hover:bg-emerald-700">
                            <x-icon name="message-circle" class="size-4" />
                            <span>Chat WhatsApp Dokter</span>
                        </a>
                    </div>
                </aside>
            </div>

            {{-- BOTTOM STEPPER / TIMELINE BAR (Minimalist Floating Pill) --}}
            <footer class="pointer-events-auto mx-auto w-fit rounded-full bg-white/85 px-2 py-1.5 shadow-sm backdrop-blur-xl border border-white">
                <div class="flex flex-wrap items-center justify-center gap-1.5">
                    <template x-for="(stepItem, idx) in steps" :key="stepItem.key">
                        <button type="button" @click="stepItem.key === 'GREETING' || stepItem.key === 'REGISTRATION' ? goStage(stepItem.key) : null"
                            class="flex items-center gap-1.5 rounded-full px-3 py-1 text-left transition cursor-pointer"
                            :class="stage === stepItem.key ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                            <span class="grid size-5 shrink-0 place-items-center rounded-full text-[10px] font-extrabold"
                                  :class="stage === stepItem.key ? 'bg-[#0f8a7e] text-white' : 'bg-slate-100 text-slate-700'"
                                  x-text="`0${idx + 1}`"></span>
                            <span class="text-[11px] font-bold whitespace-nowrap" x-text="stepItem.label"></span>
                        </button>
                    </template>
                </div>
            </footer>
        </div>

        {{-- TAB 2: RIWAYAT SKRINING PASIEN (OVER 3D BACKGROUND) --}}
        <div x-show="activeTab === 'history'" x-cloak class="pointer-events-none grid flex-1 grid-cols-1 items-start gap-5 lg:grid-cols-[1fr_1fr]">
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
        <div x-show="activeTab === 'reviews'" x-cloak class="pointer-events-none grid flex-1 grid-cols-1 items-start gap-5 lg:grid-cols-[380px_1fr_360px]">
            <section class="pointer-events-auto overflow-hidden rounded-[26px] border-[3px] border-[#06281E] bg-[#DCFCE7]/95 text-[#06281E] shadow-[6px_6px_0px_0px_#06281E] backdrop-blur-md">
                <div class="flex items-center justify-between border-b-[3px] border-[#06281E] bg-[#16A34A] px-5 py-3 text-white">
                    <span class="font-display text-xs font-extrabold uppercase tracking-wider">Umpan Balik</span>
                    <span class="rounded-full border-2 border-[#06281E] bg-[#BEF264] px-2.5 py-0.5 text-[10px] font-extrabold text-[#06281E] uppercase">Ulasan</span>
                </div>
                <form method="POST" action="{{ route('member.reviews.store') }}" class="space-y-3 p-5" style="font-family: 'DM Sans', sans-serif;">
                    @csrf
                    <input type="hidden" name="redirect_to" value="dashboard">
                    <input type="hidden" name="rating" :value="reviewRating">
                    <div>
                        <span class="text-xs font-extrabold text-[#06281E]">Penilaian Keseluruhan</span>
                        <div class="mt-1.5 flex items-center gap-1">
                            <template x-for="star in [1,2,3,4,5]" :key="star">
                                <button type="button" @click="reviewRating = star" class="rounded-lg p-0.5 transition hover:scale-110 cursor-pointer" :class="star <= reviewRating ? 'text-amber-400' : 'text-slate-300'">
                                    <svg class="size-7 fill-current" viewBox="0 0 24 24"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.9-6.2-3.3L5.8 21l1.2-6.9-5-4.9 6.9-1z"/></svg>
                                </button>
                            </template>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="block">
                            <span class="text-[11px] font-extrabold text-[#06281E]">Keramahan Staf</span>
                            <select name="staff_friendliness" class="mt-1 w-full rounded-xl border-2 border-[#06281E] bg-white px-2.5 py-1.5 text-xs font-bold"><option value="">Pilih</option><option value="5">Sangat Baik</option><option value="4">Baik</option><option value="3">Cukup</option><option value="2">Kurang</option><option value="1">Sangat Kurang</option></select>
                        </label>
                        <label class="block">
                            <span class="text-[11px] font-extrabold text-[#06281E]">Kebersihan</span>
                            <select name="cleanliness" class="mt-1 w-full rounded-xl border-2 border-[#06281E] bg-white px-2.5 py-1.5 text-xs font-bold"><option value="">Pilih</option><option value="5">Sangat Baik</option><option value="4">Baik</option><option value="3">Cukup</option><option value="2">Kurang</option><option value="1">Sangat Kurang</option></select>
                        </label>
                    </div>
                    <label class="block">
                        <span class="text-xs font-extrabold text-[#06281E]">Komentar (opsional)</span>
                        <textarea name="comment" rows="3" maxlength="2000" placeholder="Ceritakan pengalaman Anda..."
                            class="mt-1 w-full rounded-xl border-2 border-[#06281E] bg-white px-3.5 py-2 text-xs font-bold text-[#06281E] focus:outline-none">{{ old('comment') }}</textarea>
                    </label>
                    <button :disabled="reviewRating === 0" :class="reviewRating === 0 ? 'opacity-50 cursor-not-allowed' : ''"
                            class="w-full rounded-2xl border-[3px] border-[#06281E] bg-[#22C55E] px-4 py-2.5 text-xs font-extrabold text-[#06281E] shadow-[3px_3px_0px_0px_#06281E] transition hover:bg-[#16A34A] hover:text-white cursor-pointer" style="font-family: 'Syne', sans-serif;">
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
    <div x-show="stage === 'RESULT_DOCUMENT'" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-slate-950/55 p-4 backdrop-blur-md">
        <div x-show="stage === 'RESULT_DOCUMENT'" x-transition.scale.95 class="relative flex w-full max-w-3xl flex-col items-center">
            <div class="mb-2 flex items-center gap-2 rounded-full bg-white/15 px-4 py-1.5 text-xs font-bold text-white backdrop-blur-md border border-white/20">
                <span>Dokumen Hasil Skrining 3D • Geser untuk memutar dokumen</span>
            </div>

            {{-- Single 3D Document Canvas (isi hasil skrining tercetak langsung di permukaan 3D dokumen) --}}
            <div id="document3dCanvas" class="h-[460px] w-full max-w-2xl cursor-grab active:cursor-grabbing sm:h-[520px]"></div>

            {{-- Integrated Action Bar at Document Foot --}}
            <div class="mt-2 flex flex-wrap items-center justify-center gap-3 rounded-2xl bg-white/90 px-5 py-3 shadow-2xl backdrop-blur-xl border border-white">
                <button type="button" @click="restartScreening()" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-100 cursor-pointer">
                    Ulangi Skrining
                </button>
                <a :href="whatsappUrl()" @click="logWhatsApp()" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-2.5 text-xs font-extrabold text-white shadow-lg shadow-emerald-600/25 transition hover:bg-emerald-700">
                    <x-icon name="message-circle" class="size-4" />
                    Lanjut ke WhatsApp Dokter
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('member3dDashboard', () => ({
            activeTab: new URLSearchParams(window.location.search).get('tab') || @json($errors->any() ? 'reviews' : '3d'),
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
