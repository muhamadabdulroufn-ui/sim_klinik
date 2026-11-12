@extends('layouts.app')

@section('title', 'Klinik Pratama UNUSA — Pelayanan Medis Terpadu & Terpercaya')

@section('content')
@php
    $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $hoursByDay = $openingHours->keyBy('day_of_week');
@endphp

{{-- Root Container: Background PUTIH BERSIH Sesuai Screenshot User --}}
<div class="min-h-screen bg-white p-2 text-[#1c1f23] antialiased selection:bg-[#c6f83b] selection:text-black sm:p-4 lg:p-5">
    <div class="mx-auto max-w-[1360px] space-y-4">

        {{-- ========================================================
             ISLAND 1: HERO SECTION & HEADER (Background Abu-abu Studio)
             ======================================================== --}}
        <section class="relative overflow-hidden rounded-[2.5rem] bg-[#dcdee1] p-6 sm:p-10 lg:p-12">
            
            {{-- Header Mini di Dalam Island Hero --}}
            <header class="relative z-20 flex items-center justify-between">
                <a href="{{ route('home') }}" class="text-sm font-extrabold tracking-tight text-[#1c1f23] sm:text-base">
                    Dokter David & Rekan
                </a>

                {{-- Navigasi Desktop Tipis --}}
                <nav class="hidden items-center gap-7 text-[12px] font-semibold tracking-wide text-slate-600 lg:flex">
                    <a href="#keluhan" class="transition hover:text-black">Layanan</a>
                    <a href="#tindakan" class="transition hover:text-black">Kasus Klinis</a>
                    <a href="#solusi" class="transition hover:text-black">Alur Pasien</a>
                    <a href="#jadwal" class="transition hover:text-black">Fasilitas</a>
                    <a href="#jadwal" class="transition hover:text-black">Kontak</a>
                </nav>

                {{-- Tombol Pill Kanan Atas Sesuai Screenshot --}}
                <div class="flex items-center gap-2">
                    <a href="{{ auth()->check() ? route('member.dashboard') : route('login') }}" 
                       class="rounded-full bg-white/80 px-4 py-2 text-[11px] font-extrabold text-slate-800 shadow-sm backdrop-blur-sm transition hover:bg-white">
                        <span>Daftar</span>
                        <span class="ml-0.5 text-slate-500">+</span>
                    </a>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->get('phone', '+62318472800')) }}" 
                       class="grid size-9 place-items-center rounded-full bg-[#c6f83b] text-black shadow-sm transition hover:scale-105"
                       aria-label="Telepon">
                        <x-icon name="phone" class="size-3.5" />
                    </a>
                </div>
            </header>

            {{-- Grid Konten Hero --}}
            <div class="relative z-10 mt-6 grid items-end gap-6 lg:grid-cols-[1.1fr_.9fr] lg:gap-2">
                
                {{-- Kiri: Teks & Tombol --}}
                <div class="max-w-xl pb-2 sm:pb-6">
                    {{-- Badge Spesialisasi Kecil --}}
                    <span class="inline-block rounded-full bg-black/10 px-3.5 py-1 text-[10px] font-bold tracking-wide text-slate-700">
                        Dokter Penanggung Jawab Klinis
                    </span>

                    {{-- Nama Dokter Teks Putih Tebal Sesuai Screenshot --}}
                    <h1 class="mt-4 text-[clamp(2.5rem,5.5vw,4.25rem)] font-extrabold leading-[1.02] tracking-tight text-white drop-shadow-[0_1px_3px_rgba(0,0,0,0.12)]">
                        David Sajid <br>Muhammad
                    </h1>

                    {{-- Subdeskripsi Medis --}}
                    <p class="mt-4 max-w-md text-xs leading-relaxed text-slate-600 sm:text-sm">
                        Pelayanan kesehatan primer berbasis bukti, di mana ketepatan diagnosis dan kenyamanan pasien dimulai sebelum tindakan operasional.
                    </p>

                    {{-- Tombol Pill Hijau Lime Terang Khas Screenshot --}}
                    <div class="mt-7">
                        <a href="{{ auth()->check() ? route('member.dashboard') : route('login') }}" 
                           class="inline-flex items-center gap-2 rounded-full bg-[#c6f83b] px-7 py-3.5 text-xs font-black tracking-wide text-black shadow-lg shadow-[#c6f83b]/25 transition hover:scale-105 hover:bg-[#b5eb2d]">
                            <span>Daftar Konsultasi</span>
                            <span class="text-sm font-black">+</span>
                        </a>
                    </div>

                    {{-- Statistik Bawah Sesuai Screenshot --}}
                    <div class="mt-10 flex items-center gap-8">
                        <div>
                            <strong class="block text-2xl font-black tracking-tight text-[#1c1f23] sm:text-3xl">20+</strong>
                            <span class="text-[10px] font-semibold text-slate-500">Tahun Pengabdian</span>
                        </div>
                        <div class="h-8 w-px bg-slate-400/50"></div>
                        <div>
                            <strong class="block text-2xl font-black tracking-tight text-[#1c1f23] sm:text-3xl">300+</strong>
                            <span class="text-[10px] font-semibold text-slate-500">Tindakan Klinis / Bulan</span>
                        </div>
                    </div>
                </div>

                {{-- Kanan: Foto Dokter dengan Floating Badges Sesuai Screenshot --}}
                <div class="relative mx-auto flex w-full max-w-md justify-center lg:ml-auto">
                    
                    {{-- Badge Mitra Kanan Atas --}}
                    <div class="absolute top-2 right-0 z-20 flex items-center gap-2 rounded-2xl border border-white/60 bg-white/85 px-3.5 py-2 shadow-lg backdrop-blur-md sm:right-2">
                        <span class="text-[#8cd618] text-sm font-bold">🌱</span>
                        <div class="text-[10px] leading-tight">
                            <strong class="block font-bold text-slate-800">Fasilitas Resmi</strong>
                            <span class="text-slate-500">Mitra BPJS & UNUSA</span>
                        </div>
                    </div>

                    {{-- Badge Akreditasi di Kiri Siku Dokter Sesuai Screenshot --}}
                    <div class="absolute bottom-14 left-0 z-20 flex items-center gap-2 rounded-2xl border border-white/60 bg-white/90 px-3.5 py-2.5 shadow-lg backdrop-blur-md sm:-left-2">
                        <span class="grid size-6 place-items-center rounded-full bg-[#c6f83b] text-[10px]">💡</span>
                        <div class="text-[10px] leading-tight">
                            <strong class="block font-bold text-slate-800">Pelayanan Paripurna</strong>
                            <span class="text-slate-500">Tindakan Bedah Minor & Lab</span>
                        </div>
                    </div>

                    {{-- Figur Dokter Berdiri Membaur di Studio Abu-abu --}}
                    <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=900&q=85" 
                         alt="dr. David Sajid Muhammad" 
                         class="relative z-10 aspect-[4/5] w-full max-w-[380px] rounded-[2rem] object-cover object-top filter grayscale-[10%]"
                         loading="eager">
                </div>

            </div>
        </section>


        {{-- ========================================================
             ISLAND 2: KELUHAN YANG DITANGANI (FAN-DECK CARDS)
             "С какими проблемами ко мне обращаются"
             ======================================================== --}}
        <section id="keluhan" class="relative overflow-hidden rounded-[2.5rem] bg-[#e7e9ec] p-6 sm:p-10 lg:p-12">
            
            {{-- Header Tengah Sesuai Screenshot --}}
            <div class="mx-auto max-w-xl text-center">
                <span class="inline-block rounded-full bg-black/10 px-3.5 py-1 text-[10px] font-bold tracking-wide text-slate-700">
                    Layanan Klinis
                </span>
                <h2 class="mt-3 text-2xl font-black tracking-tight text-[#1c1f23] sm:text-3xl">
                    Keluhan medis apa yang kami tangani?
                </h2>
                
                {{-- Dua Tombol Panah Hijau Kecil Sesuai Screenshot --}}
                <div class="mt-4 flex items-center justify-center gap-2">
                    <button class="grid size-7 place-items-center rounded-full bg-[#c6f83b] text-black shadow-sm transition hover:scale-110">
                        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"/></svg>
                    </button>
                    <button class="grid size-7 place-items-center rounded-full bg-[#c6f83b] text-black shadow-sm transition hover:scale-110">
                        <svg class="size-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            </div>

            {{-- Kartu Tumpuk Miring (Fan Deck Cards Persis Screenshot) --}}
            <div class="relative mt-12 flex flex-wrap items-center justify-center gap-4 py-6 sm:gap-6 lg:flex-nowrap">
                
                {{-- Kartu 1: Gelap Miring Kiri (-6deg) --}}
                <div class="relative w-full max-w-[260px] -rotate-6 transform rounded-[2rem] bg-[#222426] p-5 text-white shadow-2xl transition hover:rotate-0 hover:scale-105">
                    <div class="flex items-start justify-between">
                        <span class="text-xs font-bold leading-tight">Pengobatan Umum & Demam</span>
                        <span class="grid size-8 place-items-center rounded-full bg-white text-xs font-black text-black">↗</span>
                    </div>
                    <div class="my-4 overflow-hidden rounded-2xl bg-black/40">
                        <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=400&q=80" 
                             alt="Pemeriksaan Medis" 
                             class="h-32 w-full object-cover">
                    </div>
                    <p class="text-[10px] leading-relaxed text-slate-400">
                        Penanganan infeksi saluran napas, flu berat, gangguan pencernaan, dan resep obat terarah.
                    </p>
                </div>

                {{-- Kartu 2: Gelap Miring Sedikit (-2deg) dengan Foto Operasi Sesuai SS --}}
                <div class="relative w-full max-w-[270px] -rotate-2 transform rounded-[2rem] bg-[#1a1c1d] p-5 text-white shadow-2xl transition hover:rotate-0 hover:scale-105">
                    <div class="flex items-start justify-between">
                        <span class="text-xs font-bold leading-tight">Tindakan Bedah Minor</span>
                        <span class="grid size-8 place-items-center rounded-full bg-white text-xs font-black text-black">→</span>
                    </div>
                    <div class="my-4 overflow-hidden rounded-2xl bg-black/40">
                        <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&w=400&q=80" 
                             alt="Bedah Minor" 
                             class="h-36 w-full object-cover">
                    </div>
                    <p class="text-[10px] leading-relaxed text-slate-400">
                        Pembedahan mata ikan, ekstraksi kuku, pengeluaran benda asing, dan perawatan luka steril.
                    </p>
                </div>

                {{-- Kartu 3: Terang Miring Kanan (+3deg) dengan Visual Aksen Hijau Neon --}}
                <div class="relative w-full max-w-[260px] rotate-3 transform rounded-[2rem] bg-white p-5 text-slate-900 shadow-2xl transition hover:rotate-0 hover:scale-105">
                    <div class="flex items-start justify-between">
                        <span class="text-xs font-bold leading-tight">Laboratorium Sederhana</span>
                        <span class="grid size-8 place-items-center rounded-full bg-[#1c1f23] text-xs font-black text-white">↘</span>
                    </div>
                    <div class="relative my-4 flex h-32 items-center justify-center overflow-hidden rounded-2xl bg-[#eff3e6]">
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(198,248,59,0.5)_0%,transparent_70%)]"></div>
                        <span class="relative text-3xl">🧪</span>
                    </div>
                    <p class="text-[10px] leading-relaxed text-slate-500">
                        Skrining cepat GDA (gula darah), asam urat, dan kolesterol dengan hasil instan di tempat.
                    </p>
                </div>

                {{-- Kartu 4: Gelap Miring Kanan (+6deg) dengan Visual Bio Green --}}
                <div class="relative w-full max-w-[260px] rotate-6 transform rounded-[2rem] bg-[#1a1c1d] p-5 text-white shadow-2xl transition hover:rotate-0 hover:scale-105">
                    <div class="flex items-start justify-between">
                        <span class="text-xs font-bold leading-tight">Nebulizer & Terapi Uap</span>
                        <span class="grid size-8 place-items-center rounded-full bg-white text-xs font-black text-black">↗</span>
                    </div>
                    <div class="relative my-4 flex h-32 items-center justify-center overflow-hidden rounded-2xl bg-black">
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(198,248,59,0.35)_0%,transparent_75%)]"></div>
                        <span class="relative text-3xl">🫁</span>
                    </div>
                    <p class="text-[10px] leading-relaxed text-slate-400">
                        Pelega pernapasan akut untuk asma dan infeksi bronkial melalui terapi inhalasi terkontrol.
                    </p>
                </div>

            </div>
        </section>


        {{-- ========================================================
             ISLAND 3: TEKNOLOGI & ANOTASI 4 HOTSPOT RADIAL
             ======================================================== --}}
        <section id="tindakan" class="relative overflow-hidden rounded-[2.5rem] bg-[#eef0f2] p-6 sm:p-10 lg:p-12">
            
            <div class="max-w-xl">
                <span class="inline-block rounded-full bg-black/10 px-3 py-1 text-[10px] font-bold tracking-wide text-slate-700">
                    Standar Klinis
                </span>
                <h2 class="mt-2 text-2xl font-black tracking-tight text-[#1c1f23] sm:text-3xl">
                    Pelayanan medis komprehensif untuk berbagai kondisi
                </h2>
            </div>

            {{-- Diagram Pusat dengan 4 Hotspot Radial --}}
            <div class="relative mt-12 grid items-center gap-8 lg:grid-cols-3">
                
                {{-- Hotspot Kiri --}}
                <div class="space-y-16">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="size-2.5 rounded-full bg-[#1c1f23] ring-4 ring-[#c6f83b]"></span>
                            <strong class="text-sm font-extrabold">Triase Mandiri Pasien</strong>
                        </div>
                        <p class="mt-1.5 text-[11px] leading-relaxed text-slate-500">
                            Penapisan kondisi awal setelah masuk sesi untuk mengarahkan ke IGD, klinik, atau jarak jauh secara tepat.
                        </p>
                        <a href="{{ route('login') }}" class="mt-1.5 inline-block text-[11px] font-bold text-slate-800 hover:text-black">
                            Pelajari alur triase +
                        </a>
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <span class="size-2.5 rounded-full bg-[#1c1f23] ring-4 ring-[#c6f83b]"></span>
                            <strong class="text-sm font-extrabold">Pemeriksaan Lab Cepat</strong>
                        </div>
                        <p class="mt-1.5 text-[11px] leading-relaxed text-slate-500">
                            Evaluasi kadar biokimia darah tanpa prosedur berbelit untuk mempercepat penegakan rencana terapi dokter.
                        </p>
                        <a href="#keluhan" class="mt-1.5 inline-block text-[11px] font-bold text-slate-800 hover:text-black">
                            Lihat paket lab +
                        </a>
                    </div>
                </div>

                {{-- Visual Pusat dengan Glow Neon Hijau --}}
                <div class="relative mx-auto flex items-center justify-center py-6">
                    <div class="relative grid size-64 place-items-center sm:size-80">
                        <div class="absolute size-56 rounded-full bg-[#c6f83b]/35 blur-2xl sm:size-72"></div>
                        <img src="https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=600&q=80" 
                             alt="Standar Pelayanan Medis UNUSA" 
                             class="relative z-10 size-52 rounded-full object-cover shadow-2xl sm:size-64">
                    </div>
                </div>

                {{-- Hotspot Kanan --}}
                <div class="space-y-16">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="size-2.5 rounded-full bg-[#1c1f23] ring-4 ring-[#c6f83b]"></span>
                            <strong class="text-sm font-extrabold">Direct WhatsApp Terintegrasi</strong>
                        </div>
                        <p class="mt-1.5 text-[11px] leading-relaxed text-slate-500">
                            Keluhan dan data pasien dikompilasi otomatis ke tautan WhatsApp admin klinik tanpa ketik berulang.
                        </p>
                        <a href="{{ route('login') }}" class="mt-1.5 inline-block text-[11px] font-bold text-slate-800 hover:text-black">
                            Mulai konsultasi +
                        </a>
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <span class="size-2.5 rounded-full bg-[#1c1f23] ring-4 ring-[#c6f83b]"></span>
                            <strong class="text-sm font-extrabold">Tindakan Steril & Bedah Minor</strong>
                        </div>
                        <p class="mt-1.5 text-[11px] leading-relaxed text-slate-500">
                            Prosedur steril satu hari (one-day care) untuk rawat luka, heacting, dan penanganan trauma ringan.
                        </p>
                        <a href="#keluhan" class="mt-1.5 inline-block text-[11px] font-bold text-slate-800 hover:text-black">
                            Rincian tindakan +
                        </a>
                    </div>
                </div>

            </div>
        </section>


        {{-- ========================================================
             ISLAND 4: HORIZONTAL CARDS & WATERMARK RAKSASA
             ======================================================== --}}
        <section id="solusi" class="relative overflow-hidden rounded-[2.5rem] bg-[#e7e9ec] p-6 sm:p-10 lg:p-12">
            
            <div class="grid gap-4 lg:grid-cols-2 lg:items-end">
                <h2 class="text-2xl font-black tracking-tight text-[#1c1f23] sm:text-3xl">
                    Kapan pelayanan klinik kami menjadi solusi optimal bagi Anda?
                </h2>
                <p class="text-xs leading-relaxed text-slate-600 sm:text-sm">
                    Kombinasi kemudahan akses digital dan kesiapan fasilitas fisik untuk civitas akademika UNUSA serta masyarakat umum.
                </p>
            </div>

            <div class="relative z-10 mt-10 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-2xl bg-white/80 p-5 shadow-sm backdrop-blur-sm">
                    <strong class="block text-xs font-extrabold">Pasien Umum & Mandiri</strong>
                    <p class="mt-1.5 text-[10px] leading-relaxed text-slate-500">
                        Akses pemeriksaan langsung tanpa rujukan rumit dengan biaya transparan dan terjangkau.
                    </p>
                </div>

                <div class="rounded-2xl bg-white/80 p-5 shadow-sm backdrop-blur-sm">
                    <strong class="block text-xs font-extrabold">Peserta BPJS Kesehatan</strong>
                    <p class="mt-1.5 text-[10px] leading-relaxed text-slate-500">
                        Layanan faskes primer tingkat pertama dengan antrean teratur dan penanganan komprehensif.
                    </p>
                </div>

                <div class="rounded-2xl bg-white/80 p-5 shadow-sm backdrop-blur-sm">
                    <strong class="block text-xs font-extrabold">Sivitas Akademika UNUSA</strong>
                    <p class="mt-1.5 text-[10px] leading-relaxed text-slate-500">
                        Kemudahan perawatan terdekat bagi dosen, tenaga kependidikan, dan mahasiswa di lingkungan kampus.
                    </p>
                </div>

                <div class="rounded-2xl bg-white/80 p-5 shadow-sm backdrop-blur-sm">
                    <strong class="block text-xs font-extrabold">Kebutuhan Tindakan Cepat</strong>
                    <p class="mt-1.5 text-[10px] leading-relaxed text-slate-500">
                        Penanganan luka akut dan terapi pernapasan hari itu juga tanpa harus mengantre lama di rumah sakit.
                    </p>
                </div>
            </div>

            {{-- Watermark Raksasa Tepat di Bawah Kartu Sesuai Screenshot --}}
            <div class="pointer-events-none mt-6 select-none text-center">
                <span class="text-[clamp(3.5rem,13vw,10.5rem)] font-black tracking-tighter text-slate-300/50">
                    KLIK-UNUSA®
                </span>
            </div>
        </section>


        {{-- ========================================================
             ISLAND 5: OPERASIONAL & FOOTER
             ======================================================== --}}
        <section id="jadwal" class="rounded-[2.5rem] bg-[#eef0f2] p-6 sm:p-10 lg:p-12">
            <div class="grid gap-8 lg:grid-cols-2 lg:items-center">
                <div>
                    <span class="inline-block rounded-full bg-black/10 px-3 py-1 text-[10px] font-bold tracking-wide text-slate-700">
                        Jam Pelayanan
                    </span>
                    <h3 class="mt-2 text-2xl font-black tracking-tight text-[#1c1f23]">Siap Melayani Anda</h3>
                    <div class="mt-6 divide-y divide-slate-200/80 rounded-2xl bg-white/70 p-4">
                        @foreach ($dayNames as $dayIndex => $dayName)
                            @php $hour = $hoursByDay->get($dayIndex); @endphp
                            <div class="flex items-center justify-between py-2 text-xs">
                                <span class="font-bold {{ $dayIndex === now()->dayOfWeek ? 'text-[#0f8a7e]' : 'text-slate-600' }}">
                                    {{ $dayName }}
                                </span>
                                <span class="font-semibold text-slate-800">
                                    {{ $hour?->is_closed ? 'Tutup' : ($hour ? substr($hour->opens_at, 0, 5).' – '.substr($hour->closes_at, 0, 5) : '08.00 – 20.00 WIB') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-3xl bg-white/80 p-6 text-xs text-slate-600 shadow-sm sm:p-8">
                    <strong class="block text-sm font-black text-[#1c1f23]">Klinik Pratama UNUSA</strong>
                    <p class="mt-2 leading-relaxed">
                        Jl. Raya Jemursari No.57, Surabaya, Jawa Timur.<br>
                        Telp: {{ $settings->get('phone', '+62 31 8472 800') }}
                    </p>
                    <p class="mt-6 text-[10px] text-slate-400">
                        © {{ now()->year }} Klinik Pratama UNUSA. Hak Cipta Dilindungi.
                    </p>
                </div>
            </div>
        </section>

    </div>


    {{-- ========================================================
         BOTTOM FLOATING PILL BAR (Persis Screenshot)
         "Узнайте подходит ли вам ... Получить консультацию +"
         ======================================================== --}}
    <div class="fixed inset-x-4 bottom-4 z-50 mx-auto max-w-xl">
        <div class="flex items-center justify-between gap-3 rounded-full bg-[#16181a] p-2 pl-5 shadow-2xl">
            <div class="flex items-center gap-2.5">
                <span class="grid size-7 place-items-center rounded-full bg-white/10 text-[#c6f83b]">
                    <x-icon name="message-circle" class="size-3.5" />
                </span>
                <span class="text-[11px] font-bold text-white/90 sm:text-xs">
                    Konsultasi langsung dokter klinik
                </span>
            </div>
            <a href="{{ auth()->check() ? route('member.consultation') : route('login') }}" 
               class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-[#c6f83b] px-5 py-2.5 text-[11px] font-black text-black transition hover:scale-105 hover:bg-[#b5eb2d] sm:text-xs">
                <span>Konsultasi Dokter</span>
                <span class="font-black">+</span>
            </a>
        </div>
    </div>

</div>
@endsection
