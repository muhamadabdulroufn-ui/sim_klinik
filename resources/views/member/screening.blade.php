@extends('layouts.app')

@section('title', 'Skrining Klinik 3D — KLIK UNUSA')

@push('head')
    @vite(['resources/js/screening-3d.js'])
@endpush

@section('content')
<div class="min-h-screen bg-[#eef1f5] text-slate-800 relative overflow-x-hidden" x-data="screening3dApp()">
    {{-- Soft Ambient Background Glow --}}
    <div class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -left-24 -top-24 size-[420px] rounded-full bg-amber-100/60 blur-[120px]"></div>
        <div class="absolute right-0 top-1/4 size-[460px] rounded-full bg-teal-100/70 blur-[130px]"></div>
    </div>

    <div class="relative z-10 mx-auto flex min-h-screen max-w-[1440px] flex-col gap-4 p-4 sm:p-6">
        {{-- TOP PILL NAVIGATION BAR --}}
        <header class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-full bg-white/80 px-4 py-2 shadow-sm backdrop-blur-xl border border-white">
                <span class="grid size-8 place-items-center rounded-full bg-[#0f8a7e] text-white">
                    <x-icon name="heart-pulse" class="size-4" />
                </span>
                <span class="text-sm font-extrabold tracking-tight text-slate-900">KLIK UNUSA</span>
            </a>

            {{-- Center Pill Tabs --}}
            <nav class="hidden md:flex items-center gap-1 rounded-full bg-white/85 p-1.5 shadow-sm backdrop-blur-xl border border-white">
                <a href="{{ route('member.dashboard') }}" class="rounded-full px-4 py-2 text-xs font-bold text-slate-600 transition hover:bg-slate-100">Ringkasan</a>
                <span class="rounded-full bg-slate-900 px-5 py-2 text-xs font-bold text-white shadow-sm">Skrining 3D</span>
                <a href="{{ route('member.consultation') }}" class="rounded-full px-4 py-2 text-xs font-bold text-slate-600 transition hover:bg-slate-100">Konsultasi</a>
                <a href="{{ route('member.reviews') }}" class="rounded-full px-4 py-2 text-xs font-bold text-slate-600 transition hover:bg-slate-100">Ulasan</a>
            </nav>

            {{-- Right Actions --}}
            <div class="flex items-center gap-2">
                <button type="button" @click="resetCamera()" class="inline-flex items-center gap-1.5 rounded-full bg-white/85 px-3.5 py-2 text-xs font-bold text-slate-700 shadow-sm backdrop-blur-xl border border-white transition hover:bg-white">
                    <x-icon name="scan-heart" class="size-4 text-[#0f8a7e]" />
                    <span class="hidden sm:inline">Reset Kamera</span>
                </button>
                <div class="flex items-center gap-2 rounded-full bg-white/85 py-1.5 pl-1.5 pr-3.5 shadow-sm backdrop-blur-xl border border-white">
                    <span class="grid size-7 place-items-center rounded-full bg-teal-100 text-xs font-extrabold text-[#0f8a7e]">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <span class="hidden sm:inline text-xs font-bold text-slate-700">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        {{-- MAIN BENTO STAGE --}}
        <div class="grid flex-1 grid-cols-1 gap-4 lg:grid-cols-[64px_1fr_320px]">
            {{-- LEFT FLOATING ICON RAIL --}}
            <aside class="flex lg:flex-col items-center justify-between gap-2 rounded-[28px] bg-white/80 p-2.5 shadow-sm backdrop-blur-xl border border-white">
                <div class="flex lg:flex-col items-center gap-2">
                    <button type="button" @click="focusCamera('OVERVIEW')" title="Overview Denah"
                        :class="cameraMode === 'OVERVIEW' ? 'bg-slate-900 text-white shadow-md' : 'text-slate-500 hover:bg-slate-100'"
                        class="grid size-10 place-items-center rounded-full transition cursor-pointer">
                        <x-icon name="building" class="size-4" />
                    </button>
                    <button type="button" @click="goStage('GREETING')" title="01. Lobby & Sapaan"
                        :class="stage === 'GREETING' && cameraMode !== 'OVERVIEW' ? 'bg-slate-900 text-white shadow-md' : 'text-slate-500 hover:bg-slate-100'"
                        class="grid size-10 place-items-center rounded-full transition cursor-pointer">
                        <x-icon name="home" class="size-4" />
                    </button>
                    <button type="button" @click="goStage('REGISTRATION')" title="02. Meja Pendaftaran"
                        :class="stage === 'REGISTRATION' && cameraMode !== 'OVERVIEW' ? 'bg-slate-900 text-white shadow-md' : 'text-slate-500 hover:bg-slate-100'"
                        class="grid size-10 place-items-center rounded-full transition cursor-pointer">
                        <x-icon name="user" class="size-4" />
                    </button>
                    <button type="button" @click="canEnterExam() ? goStage('EXAMINATION') : null" title="03. Ruang Pemeriksaan AI"
                        :class="stage === 'EXAMINATION' && cameraMode !== 'OVERVIEW' ? 'bg-slate-900 text-white shadow-md' : 'text-slate-500 hover:bg-slate-100'"
                        class="grid size-10 place-items-center rounded-full transition cursor-pointer">
                        <x-icon name="stethoscope" class="size-4" />
                    </button>
                </div>
                <a href="{{ route('member.dashboard') }}" title="Kembali ke Dashboard" class="grid size-10 place-items-center rounded-full text-slate-500 transition hover:bg-slate-100">
                    <x-icon name="log-out" class="size-4 rotate-180" />
                </a>
            </aside>

            {{-- CENTER 3D VIEWPORT + FLOATING INTERACTION OVERLAYS --}}
            <section class="relative flex min-h-[540px] flex-col justify-between overflow-hidden rounded-[32px] bg-gradient-to-br from-white/75 via-[#f4f7f9]/70 to-[#e7eff3]/80 p-5 sm:p-7 shadow-sm backdrop-blur-xl border border-white">
                {{-- Top-Left Title inside Center Stage --}}
                <div class="pointer-events-none relative z-20 flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/85 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-[#0f8a7e] shadow-xs">
                            <span class="size-2 rounded-full bg-[#0f8a7e] animate-pulse"></span>
                            <span x-text="stageBadge"></span>
                        </span>
                        <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-4xl">
                            Skrining Klinik <span class="text-[#0f8a7e]">3D Interaktif</span>
                        </h1>
                        <p class="mt-1 max-w-md text-xs text-slate-500 sm:text-sm">
                            Geser untuk memutar denah, atau ikuti alur sapaan dr. Nusa hingga dokumen hasil skrining.
                        </p>
                    </div>
                </div>

                {{-- Three.js 3D Canvas --}}
                <div id="screening3dCanvas" class="absolute inset-0 z-10 h-full w-full cursor-grab active:cursor-grabbing"></div>

                {{-- Loading Progress Overlay --}}
                <div x-show="!sceneReady" x-transition.opacity class="absolute inset-0 z-30 flex flex-col items-center justify-center bg-white/80 backdrop-blur-md">
                    <div class="w-72 rounded-3xl bg-white p-6 text-center shadow-xl border border-slate-100">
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

                {{-- STAGE 1 OVERLAY: GREETING --}}
                <div x-show="sceneReady && stage === 'GREETING'" x-transition class="relative z-20 mt-auto max-w-md rounded-3xl bg-white/85 p-5 shadow-xl backdrop-blur-xl border border-white">
                    <div class="flex items-start gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-2xl bg-[#0f8a7e] text-white">
                            <x-icon name="stethoscope" class="size-5" />
                        </span>
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-wider text-[#0f8a7e]">dr. Nusa • Lobby Klinik</p>
                            <p class="mt-1 text-sm font-semibold leading-relaxed text-slate-700">
                                Halo <strong class="text-slate-900">{{ auth()->user()->name }}</strong>! Selamat datang di Klinik Pratama UNUSA. Mari lakukan skrining awal sebelum konsultasi.
                            </p>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <button type="button" @click="goStage('REGISTRATION')" class="inline-flex items-center gap-2 rounded-2xl bg-slate-900 px-5 py-2.5 text-xs font-extrabold text-white shadow-md transition hover:bg-[#0f8a7e] cursor-pointer">
                            Mulai Skrining <x-icon name="arrow-right" class="size-4" />
                        </button>
                    </div>
                </div>

                {{-- STAGE 2 OVERLAY: REGISTRATION --}}
                <div x-show="sceneReady && stage === 'REGISTRATION'" x-cloak x-transition class="relative z-20 mt-auto max-w-md rounded-3xl bg-white/90 p-5 shadow-xl backdrop-blur-xl border border-white">
                    <div class="mb-3 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-wider text-[#0f8a7e]">Meja Pendaftaran (Registry)</p>
                            <h2 class="text-base font-black text-slate-900">Konfirmasi Data &amp; Keluhan</h2>
                        </div>
                        <span class="rounded-full bg-teal-50 px-2.5 py-1 text-[11px] font-bold text-[#0f8a7e]">Langkah 2/4</span>
                    </div>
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
                        <button type="button" @click="goStage('GREETING')" class="rounded-xl px-3 py-2 text-xs font-bold text-slate-500 hover:bg-slate-100 cursor-pointer">Kembali</button>
                        <button type="button" @click="submitRegistration()" class="inline-flex items-center gap-2 rounded-2xl bg-[#0f8a7e] px-5 py-2.5 text-xs font-extrabold text-white shadow-md transition hover:bg-[#0c756b] cursor-pointer">
                            Lanjut ke Ruang Dokter <x-icon name="arrow-right" class="size-4" />
                        </button>
                    </div>
                </div>

                {{-- STAGE 3 OVERLAY: EXAMINATION AI CHAT --}}
                <div x-show="sceneReady && stage === 'EXAMINATION'" x-cloak x-transition class="relative z-20 mt-auto flex max-h-[360px] w-full max-w-md flex-col rounded-3xl bg-white/92 p-4 shadow-xl backdrop-blur-xl border border-white">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                        <div class="flex items-center gap-2.5">
                            <span class="grid size-8 place-items-center rounded-xl bg-[#0f8a7e] text-white"><x-icon name="stethoscope" class="size-4" /></span>
                            <div>
                                <p class="text-xs font-extrabold text-slate-900">Ruang Periksa • dr. Nusa AI</p>
                                <p class="text-[11px] text-slate-500" x-text="chatBusy ? 'Sedang menganalisis...' : 'Jawab 3–4 pertanyaan singkat'"></p>
                            </div>
                        </div>
                        <button type="button" @click="finishEarlyToDocument()" class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-bold text-slate-600 hover:bg-slate-200 cursor-pointer">
                            Selesaikan
                        </button>
                    </div>

                    <div x-ref="examChatList" class="my-3 flex-1 space-y-2.5 overflow-y-auto pr-1 text-xs">
                        <template x-for="(msg, i) in messages" :key="i">
                            <div :class="msg.role === 'user' ? 'justify-end' : 'justify-start'" class="flex">
                                <div :class="msg.role === 'user' ? 'bg-slate-900 text-white rounded-br-xs' : 'bg-teal-50 text-slate-800 rounded-bl-xs border border-teal-100'"
                                     class="max-w-[85%] whitespace-pre-line rounded-2xl px-3.5 py-2.5 leading-relaxed font-medium"
                                     x-text="msg.content"></div>
                            </div>
                        </template>
                        <div x-show="chatBusy" class="flex justify-start">
                            <div class="rounded-2xl bg-slate-100 px-3.5 py-2 text-xs font-semibold text-slate-500">dr. Nusa sedang mengetik...</div>
                        </div>
                    </div>

                    <form @submit.prevent="sendExamMessage()" class="flex gap-2">
                        <input type="text" x-model="chatInput" :disabled="chatBusy || screeningFinished" placeholder="Ketik jawaban Anda..." class="flex-1 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold focus:border-[#0f8a7e] focus:outline-none">
                        <button type="submit" :disabled="chatBusy || !chatInput.trim() || screeningFinished" class="rounded-xl bg-[#0f8a7e] px-4 py-2 text-xs font-extrabold text-white disabled:opacity-50 cursor-pointer">Kirim</button>
                    </form>
                </div>
            </section>

            {{-- RIGHT BENTO COLUMN (DETAILS & PROGRESS CARDS) --}}
            <aside class="flex flex-col gap-4">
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

                {{-- Card 3: Urgency Status --}}
                <div class="rounded-[26px] bg-white/85 p-5 shadow-sm backdrop-blur-xl border border-white">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Status Urgensi</span>
                        <span class="grid size-8 place-items-center rounded-full bg-slate-100 text-slate-600"><x-icon name="shield-plus" class="size-4" /></span>
                    </div>
                    <div class="mt-3 flex items-center gap-2">
                        <span class="rounded-full px-3 py-1 text-xs font-extrabold"
                              :class="urgency === 'Tinggi' ? 'bg-red-100 text-red-700' : (urgency === 'Sedang' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700')"
                              x-text="urgency || 'Menunggu Pemeriksaan'"></span>
                    </div>
                    <p class="mt-2 text-[11px] leading-relaxed text-slate-500">
                        Asesmen awal administratif sebelum ditangani dokter klinik.
                    </p>
                </div>

                {{-- Card 4: Recent Screenings --}}
                @if (isset($recentScreenings) && $recentScreenings->isNotEmpty())
                    <div class="rounded-[26px] bg-white/85 p-5 shadow-sm backdrop-blur-xl border border-white">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Riwayat Terakhir</span>
                        <div class="mt-3 space-y-2">
                            @foreach ($recentScreenings->take(3) as $item)
                                <div class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2 text-xs">
                                    <span class="font-semibold text-slate-600">{{ $item->created_at->format('d M, H:i') }}</span>
                                    <span class="font-bold {{ $item->is_emergency ? 'text-red-600' : 'text-[#0f8a7e]' }}">
                                        {{ $item->is_emergency ? 'Urgensi Tinggi' : 'Selesai' }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>
        </div>

        {{-- BOTTOM STEPPER / TIMELINE BAR --}}
        <footer class="rounded-[26px] bg-white/85 p-4 shadow-sm backdrop-blur-xl border border-white">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                <template x-for="(stepItem, idx) in steps" :key="stepItem.key">
                    <button type="button" @click="stepItem.key === 'GREETING' || stepItem.key === 'REGISTRATION' ? goStage(stepItem.key) : null"
                        class="flex items-center gap-3 rounded-2xl p-2.5 text-left transition cursor-pointer"
                        :class="stage === stepItem.key ? 'bg-slate-900 text-white shadow-sm' : 'bg-slate-50 text-slate-600 hover:bg-slate-100'">
                        <span class="grid size-7 shrink-0 place-items-center rounded-full text-xs font-extrabold"
                              :class="stage === stepItem.key ? 'bg-[#0f8a7e] text-white' : 'bg-white text-slate-700'"
                              x-text="`0${idx + 1}`"></span>
                        <span class="text-xs font-bold" x-text="stepItem.label"></span>
                    </button>
                </template>
            </div>
        </footer>
    </div>

    {{-- STAGE 4: GAME-LIKE DOCUMENT POP-UP MODAL --}}
    <div x-show="stage === 'RESULT_DOCUMENT'" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 p-4 backdrop-blur-md">
        <div x-show="stage === 'RESULT_DOCUMENT'" x-transition.scale.95 class="relative w-full max-w-2xl overflow-hidden rounded-[28px] bg-[#fcfcf9] text-slate-800 shadow-2xl border border-slate-200">
            {{-- Document Header --}}
            <div class="flex items-center justify-between border-b border-dashed border-slate-300 bg-[#122314] px-6 py-5 text-white">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-teal-200">Dokumen Rekam Skrining Awal</p>
                    <h2 class="mt-1 text-xl font-black">KLIK Pratama UNUSA</h2>
                </div>
                <div class="text-right">
                    <span class="inline-block rounded-lg border-2 border-emerald-300 px-3 py-1 text-xs font-black uppercase tracking-widest text-emerald-300">
                        SKRINING SELESAI
                    </span>
                    <p class="mt-1 text-[11px] text-white/70">{{ now()->translatedFormat('d F Y, H:i') }}</p>
                </div>
            </div>

            {{-- Document Body --}}
            <div class="max-h-[65vh] space-y-4 overflow-y-auto p-6">
                <div class="grid gap-3 rounded-2xl bg-slate-50 p-4 sm:grid-cols-3 border border-slate-200/80 text-xs">
                    <div><span class="text-slate-400 block">Nama Pasien</span><strong class="text-slate-900" x-text="patient.name"></strong></div>
                    <div><span class="text-slate-400 block">Usia / Gender</span><strong class="text-slate-900" x-text="`${patient.age} tahun • ${patient.gender}`"></strong></div>
                    <div>
                        <span class="text-slate-400 block">Tingkat Urgensi</span>
                        <strong :class="urgency === 'Tinggi' ? 'text-red-600' : 'text-[#0f8a7e]'" x-text="urgency || 'Sedang'"></strong>
                    </div>
                </div>

                <div>
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Keluhan &amp; Ringkasan Skrining</h3>
                    <div class="mt-2 rounded-2xl border border-slate-200 bg-white p-4 text-xs leading-relaxed text-slate-700 whitespace-pre-line" x-text="documentSummary"></div>
                </div>

                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-3.5 text-[11px] leading-relaxed text-amber-900">
                    <strong>Disclaimer Medis:</strong> Hasil ini merupakan skrining administratif awal oleh asisten AI dan <strong>bukan diagnosis medis resmi</strong>. Keputusan klinis tetap dilakukan oleh dokter KLIK Pratama UNUSA.
                </div>
            </div>

            {{-- Document Actions --}}
            <div class="flex flex-col gap-3 border-t border-slate-200 bg-slate-50 px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                <button type="button" @click="restartScreening()" class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-xs font-bold text-slate-700 hover:bg-slate-100 cursor-pointer">
                    Ulangi Skrining
                </button>
                <a :href="whatsappUrl()" @click="logWhatsApp()" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-xs font-extrabold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">
                    <x-icon name="message-circle" class="size-4" />
                    Kirim Hasil &amp; Konsultasi ke Dokter (WhatsApp)
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('screening3dApp', () => ({
            sceneReady: false,
            loadPercent: 5,
            loadLabel: 'Menyiapkan Ruang 3D Klinik...',
            stage: 'GREETING',
            cameraMode: 'GREETING',
            chatBusy: false,
            screeningFinished: false,
            chatInput: '',
            formError: '',
            urgency: '',
            documentSummary: '',
            messages: [],
            steps: [
                { key: 'GREETING', label: 'Sapaan Dokter' },
                { key: 'REGISTRATION', label: 'Meja Pendaftaran' },
                { key: 'EXAMINATION', label: 'Ruang Periksa AI' },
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
                });
            },

            get stageBadge() {
                return {
                    GREETING: '01 • Lobby Klinik',
                    REGISTRATION: '02 • Meja Pendaftaran',
                    EXAMINATION: '03 • Ruang Pemeriksaan AI',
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
            },

            submitRegistration() {
                if (!this.patient.name.trim() || !this.patient.complaint.trim()) {
                    this.formError = 'Nama lengkap dan keluhan utama wajib diisi.';
                    return;
                }
                this.formError = '';
                this.goStage('EXAMINATION');
                if (this.messages.length === 0) {
                    this.startExamConversation();
                }
            },

            async startExamConversation() {
                await this.askAi(`Keluhan saya: ${this.patient.complaint}`);
            },

            async sendExamMessage() {
                const text = this.chatInput.trim();
                if (!text || this.chatBusy || this.screeningFinished) return;
                this.messages.push({ role: 'user', content: text });
                this.chatInput = '';
                this.scrollChat();
                await this.askAi(text);
            },

            async askAi(userText) {
                this.chatBusy = true;
                window.Screening3D?.setTalking(true);
                try {
                    const history = this.messages.slice(0, -1).slice(-8);
                    const res = await fetch('/chat', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({
                            mode: 'screening',
                            message: userText,
                            history,
                            patient_context: this.patient,
                        }),
                    });
                    const data = await res.json();
                    let answer = data.answer || 'Mohon ceritakan lebih lanjut keluhan Anda.';

                    const isDone = answer.includes('[SKRINING_SELESAI]');
                    if (isDone) {
                        const urgMatch = answer.match(/URGENSI:\s*(Rendah|Sedang|Tinggi)/i);
                        this.urgency = urgMatch ? urgMatch[1] : 'Sedang';
                        answer = answer.replace('[SKRINING_SELESAI]', '').replace(/URGENSI:\s*(Rendah|Sedang|Tinggi)/i, '').trim();
                    }

                    this.messages.push({ role: 'assistant', content: answer });
                    this.scrollChat();

                    if (isDone) {
                        this.screeningFinished = true;
                        await this.saveAndOpenDocument(answer);
                    }
                } catch (_) {
                    this.messages.push({ role: 'assistant', content: 'Koneksi sedang sibuk. Anda dapat menekan Selesaikan untuk melihat ringkasan.' });
                } finally {
                    this.chatBusy = false;
                    window.Screening3D?.setTalking(false);
                }
            },

            async finishEarlyToDocument() {
                this.urgency = this.urgency || 'Sedang';
                await this.saveAndOpenDocument('Ringkasan skrining awal diselesaikan oleh pasien.');
            },

            async saveAndOpenDocument(lastNote) {
                const userNotes = this.messages.filter(m => m.role === 'user').map((m, i) => `- Jawaban ${i + 1}: ${m.content}`).join('\n');
                this.documentSummary = `Keluhan Utama: ${this.patient.complaint}\n${userNotes ? userNotes + '\n' : ''}\nCatatan dr. Nusa:\n${lastNote}`;
                const isEmergency = (this.urgency || '').toLowerCase() === 'tinggi';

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
                                messages: this.messages,
                                urgency: this.urgency || 'Sedang',
                            },
                            is_emergency: isEmergency,
                            recommendation: lastNote,
                        }),
                    });
                } catch (_) {}

                setTimeout(() => {
                    this.goStage('RESULT_DOCUMENT');
                }, 900);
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
                        duration: 'Hasil Skrining 3D',
                        whatsapp_url: this.whatsappUrl(),
                    }),
                }).catch(() => {});
            },

            restartScreening() {
                this.messages = [];
                this.screeningFinished = false;
                this.urgency = '';
                this.documentSummary = '';
                this.patient.complaint = '';
                this.goStage('GREETING');
            },

            scrollChat() {
                this.$nextTick(() => {
                    const el = this.$refs.examChatList;
                    if (el) el.scrollTop = el.scrollHeight;
                });
            },
        }));
    });
</script>
@endsection
