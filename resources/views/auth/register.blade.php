@extends('layouts.app')

@section('title', __('Daftar Pasien Baru') . ' — SIM & CRM Klinik Pratama UNUSA')

@section('content')
<style>
    /* ═══ TEMA GELAP (TUKAR POLARITAS: BACKGROUND HIJAU, CARD FORM PUTIH, KOTAK DOKTER HIJAU) ═══ */
    html.dark .auth-main {
        background-color: #122314 !important;
    }
    html.dark .auth-card {
        background-color: rgba(242, 245, 235, 0.96) !important;
        border-color: #d9deca !important;
        color: #122314 !important;
    }
    html.dark .auth-doctor-box {
        background-color: #1a2d1d !important;
        border-color: rgba(183, 189, 165, 0.25) !important;
    }
    html.dark .auth-doctor-box .auth-ring {
        border-color: rgba(183, 189, 165, 0.16) !important;
    }
    html.dark .auth-medical-card {
        background-color: rgba(20, 38, 23, 0.96) !important;
        border-color: rgba(183, 189, 165, 0.28) !important;
    }
    html.dark .auth-medical-card .med-title {
        color: #f2f5eb !important;
    }
    html.dark .auth-medical-card .med-label {
        color: #d9deca !important;
    }
    html.dark .auth-medical-card .med-val {
        color: #f2f5eb !important;
    }
    html.dark .auth-medical-card .med-track {
        background-color: #142617 !important;
    }
    html.dark .auth-medical-card .med-badge {
        background-color: rgba(104, 239, 63, 0.16) !important;
        color: #68ef3f !important;
        border-color: rgba(104, 239, 63, 0.3) !important;
    }
    html.dark .auth-card h1,
    html.dark .auth-card label {
        color: #122314 !important;
    }
    html.dark .auth-card .auth-badge {
        background-color: #ffffff !important;
        border-color: #d9deca !important;
        color: #273f2b !important;
    }
    html.dark .auth-card input[type="text"],
    html.dark .auth-card input[type="email"],
    html.dark .auth-card input[type="tel"],
    html.dark .auth-card input[type="date"],
    html.dark .auth-card input[type="password"],
    html.dark .auth-card select,
    html.dark .auth-card textarea {
        background-color: #ffffff !important;
        border-color: #d9deca !important;
        color: #122314 !important;
    }
    html.dark .auth-card select option {
        background-color: #ffffff !important;
        color: #122314 !important;
    }
    html.dark .auth-card input:focus,
    html.dark .auth-card select:focus,
    html.dark .auth-card textarea:focus {
        background-color: #ffffff !important;
        border-color: #26a200 !important;
    }
    html.dark .auth-card .auth-footer {
        color: #505643 !important;
    }
    html.dark .auth-card .auth-footer a {
        color: #122314 !important;
    }
    html.dark .auth-top-btn {
        background-color: #ffffff !important;
        border-color: #d9deca !important;
        color: #122314 !important;
    }
    html.dark .auth-top-btn:hover {
        background-color: #e7f9dd !important;
    }
</style>

<main class="auth-main min-h-screen w-full flex items-center justify-center p-3 sm:p-6 lg:p-8 bg-[#f2f5eb] font-heading antialiased text-[#f2f5eb] selection:bg-[#68ef3f] selection:text-[#122314] relative overflow-hidden transition-colors duration-300">
    
    {{-- CANVAS PLEXUS / JARING-JARING BERGERAK (SEPERTI DI STRUKTUR ORGANISASI) --}}
    <canvas id="authPlexusCanvas" class="absolute inset-0 w-full h-full pointer-events-none z-0"></canvas>

    {{-- AMBIENT GLOW LEMBUT DI BELAKANG KARTU --}}
    <div class="absolute -top-32 -left-32 size-96 rounded-full bg-[#e7f9dd]/70 dark:bg-[#273f2b]/40 blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 -right-40 size-[500px] rounded-full bg-[#d9deca]/50 dark:bg-[#1a2d1d]/40 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-32 left-1/3 size-96 rounded-full bg-[#e7f9dd]/60 dark:bg-[#273f2b]/30 blur-3xl pointer-events-none"></div>

    {{-- CARD UTAMA --}}
    <div class="auth-card relative w-[96vw] max-w-[1600px] lg:min-h-[780px] rounded-[28px] sm:rounded-[44px] bg-[#1a2d1d]/95 backdrop-blur-2xl border border-fern/30 shadow-[0_25px_60px_-12px_rgba(10,22,12,0.55),0_12px_28px_-8px_rgba(0,0,0,0.35),0_50px_110px_-20px_rgba(18,35,20,0.38)] p-5 sm:p-10 lg:p-14 grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 lg:gap-14 items-start overflow-hidden lg:overflow-visible z-10 transition-colors duration-300">
        
        {{-- CONTROLS TOP-RIGHT: BAHASA, TEMA, & TOMBOL TUTUP (X) --}}
        <div class="absolute top-6 right-6 sm:top-8 sm:right-8 flex items-center gap-2.5 z-30">
            {{-- TOGGLE BAHASA --}}
            <a 
                href="{{ route('lang.switch', app()->getLocale() === 'id' ? 'en' : 'id') }}" 
                class="auth-top-btn h-10 px-3.5 rounded-full bg-[#142617]/85 hover:bg-[#273f2b] text-[#e7f9dd] text-xs font-bold border border-fern/25 flex items-center gap-1.5 transition-all shadow-xs cursor-pointer"
                title="{{ app()->getLocale() === 'id' ? 'Switch to English' : 'Ganti ke Bahasa Indonesia' }}"
                aria-label="Switch Language"
            >
                <span>{{ app()->getLocale() === 'id' ? '🇮🇩 ID' : '🇬🇧 EN' }}</span>
            </a>

            {{-- TOGGLE TEMA GELAP / TERANG --}}
            <button 
                type="button" 
                onclick="toggleTheme()"
                class="auth-top-btn size-10 rounded-full bg-[#142617]/85 hover:bg-[#273f2b] text-[#e7f9dd] flex items-center justify-center transition-all border border-fern/25 cursor-pointer shadow-xs"
                title="{{ __('Ubah Tema') }}"
                aria-label="{{ __('Ubah Tema') }}"
            >
                <span class="theme-icon-sun hidden text-amber-400">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                </span>
                <span class="theme-icon-moon text-emerald-400">
                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" /></svg>
                </span>
            </button>

            {{-- TOMBOL TUTUP / KEMBALI KE BERANDA (X) --}}
            <a 
                href="{{ route('home') }}" 
                class="auth-top-btn size-10 rounded-full bg-[#142617]/85 hover:bg-[#273f2b] text-[#d9deca] hover:text-[#f2f5eb] flex items-center justify-center transition-all border border-fern/25 cursor-pointer shadow-xs"
                title="{{ __('Kembali ke Beranda') }}"
                aria-label="{{ __('Kembali ke Beranda') }}"
            >
                <x-icon name="x" class="size-4" />
            </a>
        </div>

        {{-- KOTAK KECIL DI SISI KIRI (TERANG: PUTIH, GELAP: HIJAU) --}}
        <div class="auth-doctor-box lg:col-span-5 xl:col-span-5 rounded-[36px] bg-white border border-[#d9deca] h-[520px] lg:h-[780px] relative flex items-end justify-center overflow-visible shadow-md sticky top-10 transition-colors duration-300">
            
            {{-- Cahaya Ambient Lembut --}}
            <div class="absolute -top-8 -left-8 size-48 rounded-full bg-[#f2f5eb] dark:bg-sprout/10 blur-2xl pointer-events-none"></div>
            <div class="absolute bottom-10 -right-8 size-48 rounded-full bg-[#e7f9dd]/40 dark:bg-emerald-500/10 blur-2xl pointer-events-none"></div>

            {{-- Pola Lingkaran Tipis --}}
            <div class="auth-ring absolute top-12 left-10 size-72 rounded-full border border-[#d9deca]/50 pointer-events-none"></div>
            <div class="auth-ring absolute top-24 left-20 size-52 rounded-full border border-[#d9deca]/30 pointer-events-none"></div>

            {{-- =========================================================================
                 EFEK 3D POP-OUT / BREAK THE FRAME (100% PERSIS REFERENSI MOOFTASK):
                 1. Dokter Close-Up Dada & Kepala (Tanpa Tablet, Tanpa Ikat Pinggang)
                 2. Posisi Turun Rapi di Bawah (Kepala di dalam kotak putih, tidak melayang ke atas)
                 3. Kartu Rekam Medis & Kapsul KELUAR MENEMBUS ke Area Kartu Hijau di Kanan
                 4. Tangan Kanan Dokter MENEMBUS KELUAR ke Area Kartu Hijau di Kanan
                 ========================================================================= --}}

            {{-- LAYER 1: DOKTER 2D UNUSA CLOSE-UP HD (SKALA PAS, HD CRISP RETINA, BEBAS BINTIK PUTIH, KIRI FLUSH, TANGAN KANAN KELUAR) --}}
            <div 
                class="absolute bottom-0 -left-1 sm:-left-2 lg:-left-2 h-[88%] sm:h-[92%] lg:h-[96%] w-auto aspect-square pointer-events-none drop-shadow-[0_24px_45px_rgba(18,35,20,0.22)] z-10 select-none"
                style="clip-path: inset(0 -350px 0 0 round 36px 0 0 36px);"
            >
                <img 
                    src="{{ asset('images/doctor-bust.png') }}" 
                    alt="Dokter UNUSA" 
                    class="w-full h-full object-contain object-bottom pointer-events-none select-none"
                >
            </div>

            {{-- LAYER 2: DOKUMEN REKAM MEDIS PORTRAIT --}}
            <div class="auth-medical-card absolute top-4 right-2 sm:top-7 sm:-right-6 lg:top-8 lg:-right-12 z-40 w-[140px] sm:w-[162px] rounded-2xl bg-white/98 backdrop-blur-md border border-[#d9deca] p-3 sm:p-3.5 shadow-[0_20px_45px_rgba(0,0,0,0.22)] rotate-[6deg] pointer-events-none select-none transition-colors duration-300">
                <div class="flex items-center justify-between pb-2 mb-2.5 border-b border-[#f2f5eb] dark:border-fern/20">
                    <div class="flex items-center gap-1.5">
                        <span class="size-4.5 rounded-md bg-[#122314] text-[#68ef3f] flex items-center justify-center text-[10px] font-black">
                            +
                        </span>
                        <span class="med-title text-[10px] sm:text-[11px] font-black text-[#122314] tracking-tight">{{ __('Rekam Medis') }}</span>
                    </div>
                    <span class="med-badge inline-flex items-center px-1.5 py-0.5 rounded-full text-[7.5px] font-extrabold bg-[#e7f9dd] text-[#122314] border border-[#273f2b]/20">
                        {{ __('VALID') }}
                    </span>
                </div>
                
                {{-- Data Indeks Medis Memanjang ke Bawah (Portrait) --}}
                <div class="space-y-2">
                    <div>
                        <div class="flex items-center justify-between text-[8px] font-bold mb-1">
                            <span class="med-label text-[#505643]">{{ __('Vital Sign') }}</span>
                            <span class="med-val text-[#122314] font-black">120/80</span>
                        </div>
                        <div class="med-track w-full h-1.5 bg-[#f2f5eb] rounded-full overflow-hidden">
                            <div class="h-full bg-[#122314] dark:bg-sprout rounded-full w-[85%]"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between text-[8px] font-bold mb-1">
                            <span class="med-label text-[#505643]">{{ __('Hasil Lab') }}</span>
                            <span class="text-[#273f2b] dark:text-emerald-400 font-black">{{ __('Normal') }}</span>
                        </div>
                        <div class="med-track w-full h-1.5 bg-[#f2f5eb] rounded-full overflow-hidden">
                            <div class="h-full bg-[#273f2b] dark:bg-emerald-400 rounded-full w-[92%]"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between text-[8px] font-bold mb-1">
                            <span class="med-label text-[#505643]">{{ __('Glukosa') }}</span>
                            <span class="text-[#F2B705] font-black">95 mg/dL</span>
                        </div>
                        <div class="med-track w-full h-1.5 bg-[#f2f5eb] rounded-full overflow-hidden">
                            <div class="h-full bg-[#F2B705] rounded-full w-[65%]"></div>
                        </div>
                    </div>

                    <div class="pt-1.5 border-t border-[#f2f5eb] dark:border-fern/20 flex items-center justify-between">
                        <span class="med-label text-[8px] font-bold text-[#7e8371]">{{ __('Status Fisik') }}</span>
                        <span class="med-badge text-[8px] font-black text-[#122314] bg-[#e7f9dd] px-1.5 py-0.5 rounded">{{ __('PRIMA') }}</span>
                    </div>
                </div>
            </div>

            {{-- LAYER 3: DUA KAPSUL BILAH WARNA KONTRAS TINGGI (GOLD & SPROUT NEON, TERLIHAT JELAS DI LATAR HIJAU GELAP: Z-40) --}}
            <div class="absolute top-[230px] sm:top-[248px] lg:top-[260px] -right-6 sm:-right-8 lg:-right-10 z-40 flex flex-col gap-2 pointer-events-none select-none">
                <div class="flex items-center gap-2">
                    <span class="size-2.5 rounded-full bg-[#F2B705] shadow-[0_2px_8px_rgba(242,183,5,0.4)]"></span>
                    <span class="w-16 h-2.5 rounded-full bg-[#F2B705] shadow-[0_2px_8px_rgba(242,183,5,0.4)]"></span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="size-2.5 rounded-full bg-[#68ef3f] shadow-[0_2px_8px_rgba(104,239,63,0.4)]"></span>
                    <span class="w-22 h-2.5 rounded-full bg-[#68ef3f] shadow-[0_2px_8px_rgba(104,239,63,0.4)]"></span>
                </div>
            </div>
        </div>

        {{-- =========================================================================
             KOLOM KANAN: FORMULIR PENDAFTARAN (DESKRIPSI DIHAPUS, TOMBOL LEBIH RAMPING SPROUT)
             ========================================================================= --}}
        <div class="lg:col-span-7 xl:col-span-7 px-2 sm:px-6 lg:px-12 py-2 flex flex-col justify-center">
            
            <div class="auth-form-item text-left mb-6 pr-8">
                <div class="auth-badge inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#142617]/80 border border-fern/25 text-[#d9deca] text-xs font-extrabold tracking-wider uppercase mb-3 shadow-2xs">
                    <span class="size-2 rounded-full bg-sprout animate-pulse"></span>
                    <span>{{ __('Registrasi Pasien Baru') }}</span>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-[#f2f5eb] tracking-tight leading-none">
                    {{ __('Daftar Pasien Baru') }}
                </h1>
            </div>

            {{-- FORMULIR --}}
            <form method="POST" action="{{ route('register.store') }}" class="space-y-4 sm:space-y-5">
                @csrf

                {{-- NAMA LENGKAP --}}
                <div class="auth-form-item space-y-2 text-left">
                    <label for="name" class="block text-xs sm:text-sm font-bold text-[#f2f5eb]">
                        Nama Lengkap (Sesuai KTP) <span class="text-rose-400">*</span>
                    </label>
                    <input 
                        id="name"
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required 
                        placeholder="Contoh: Ahmad Fauzi"
                        class="w-full rounded-2xl bg-[#142617]/80 border border-fern/30 focus:border-fern/70 focus:bg-[#122314] focus:ring-4 focus:ring-fern/15 px-5 py-3 sm:py-3.5 text-sm sm:text-base text-[#f2f5eb] placeholder-[#7e8371] focus:outline-none transition-all shadow-2xs font-normal"
                    >
                    @error('name')
                        <p class="text-xs text-rose-400 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                {{-- NIK & BPJS --}}
                <div class="auth-form-item grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-2 text-left">
                        <label for="nik" class="block text-xs sm:text-sm font-bold text-[#f2f5eb]">
                            NIK 16 Digit <span class="text-rose-400">*</span>
                        </label>
                        <input 
                            id="nik"
                            type="text" 
                            name="nik" 
                            value="{{ old('nik') }}" 
                            maxlength="16" 
                            required 
                            placeholder="3515xxxxxxxxxxxx"
                            class="w-full rounded-2xl bg-[#142617]/80 border border-fern/30 focus:border-fern/70 focus:bg-[#122314] focus:ring-4 focus:ring-fern/15 px-5 py-3 sm:py-3.5 text-sm sm:text-base text-[#f2f5eb] placeholder-[#7e8371] focus:outline-none transition-all shadow-2xs font-normal"
                        >
                        @error('nik')
                            <p class="text-xs text-rose-400 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2 text-left">
                        <label for="no_bpjs" class="block text-xs sm:text-sm font-bold text-[#f2f5eb]">
                            Nomor Kartu BPJS <span class="text-xs font-normal text-[#d9deca]">(Opsional)</span>
                        </label>
                        <input 
                            id="no_bpjs"
                            type="text" 
                            name="no_bpjs" 
                            value="{{ old('no_bpjs') }}" 
                            placeholder="000xxxxxxxxxx"
                            class="w-full rounded-2xl bg-[#142617]/80 border border-fern/30 focus:border-fern/70 focus:bg-[#122314] focus:ring-4 focus:ring-fern/15 px-5 py-3 sm:py-3.5 text-sm sm:text-base text-[#f2f5eb] placeholder-[#7e8371] focus:outline-none transition-all shadow-2xs font-normal"
                        >
                        @error('no_bpjs')
                            <p class="text-xs text-rose-400 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- EMAIL & NO WHATSAPP --}}
                <div class="auth-form-item grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-2 text-left">
                        <label for="email" class="block text-xs sm:text-sm font-bold text-[#f2f5eb]">
                            Alamat Email <span class="text-rose-400">*</span>
                        </label>
                        <input 
                            id="email"
                            type="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            placeholder="fauzi@gmail.com"
                            class="w-full rounded-2xl bg-[#142617]/80 border border-fern/30 focus:border-fern/70 focus:bg-[#122314] focus:ring-4 focus:ring-fern/15 px-5 py-3 sm:py-3.5 text-sm sm:text-base text-[#f2f5eb] placeholder-[#7e8371] focus:outline-none transition-all shadow-2xs font-normal"
                        >
                        @error('email')
                            <p class="text-xs text-rose-400 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2 text-left">
                        <label for="phone" class="block text-xs sm:text-sm font-bold text-[#f2f5eb]">
                            Nomor WhatsApp <span class="text-rose-400">*</span>
                        </label>
                        <input 
                            id="phone"
                            type="tel" 
                            name="phone" 
                            value="{{ old('phone') }}" 
                            required 
                            placeholder="08xxxxxxxxxx"
                            class="w-full rounded-2xl bg-[#142617]/80 border border-fern/30 focus:border-fern/70 focus:bg-[#122314] focus:ring-4 focus:ring-fern/15 px-5 py-3 sm:py-3.5 text-sm sm:text-base text-[#f2f5eb] placeholder-[#7e8371] focus:outline-none transition-all shadow-2xs font-normal"
                        >
                        @error('phone')
                            <p class="text-xs text-rose-400 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- TANGGAL LAHIR & JENIS KELAMIN --}}
                <div class="auth-form-item grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-2 text-left">
                        <label for="birth_date" class="block text-xs sm:text-sm font-bold text-[#f2f5eb]">
                            Tanggal Lahir <span class="text-rose-400">*</span>
                        </label>
                        <input 
                            id="birth_date"
                            type="date" 
                            name="birth_date" 
                            value="{{ old('birth_date') }}" 
                            required 
                            class="w-full rounded-2xl bg-[#142617]/80 border border-fern/30 focus:border-fern/70 focus:bg-[#122314] focus:ring-4 focus:ring-fern/15 px-5 py-3 sm:py-3.5 text-sm sm:text-base text-[#f2f5eb] focus:outline-none transition-all shadow-2xs font-normal"
                        >
                        @error('birth_date')
                            <p class="text-xs text-rose-400 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2 text-left">
                        <label for="gender" class="block text-xs sm:text-sm font-bold text-[#f2f5eb]">
                            Jenis Kelamin <span class="text-rose-400">*</span>
                        </label>
                        <select 
                            id="gender"
                            name="gender" 
                            required
                            class="w-full rounded-2xl bg-[#142617]/80 border border-fern/30 focus:border-fern/70 focus:bg-[#122314] focus:ring-4 focus:ring-fern/15 px-5 py-3 sm:py-3.5 text-sm sm:text-base text-[#f2f5eb] focus:outline-none transition-all shadow-2xs cursor-pointer font-normal"
                        >
                            <option value="" class="bg-[#142617] text-[#f2f5eb]">Pilih Jenis Kelamin</option>
                            <option value="L" class="bg-[#142617] text-[#f2f5eb]" {{ old('gender') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" class="bg-[#142617] text-[#f2f5eb]" {{ old('gender') === 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender')
                            <p class="text-xs text-rose-400 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- ALAMAT TINGGAL --}}
                <div class="auth-scroll-trigger auth-form-item space-y-2 text-left">
                    <label for="address" class="block text-xs sm:text-sm font-bold text-[#f2f5eb]">
                        Alamat Domisili Lengkap <span class="text-rose-400">*</span>
                    </label>
                    <textarea 
                        id="address"
                        name="address" 
                        rows="2" 
                        required 
                        placeholder="Nama jalan, RT/RW, Kelurahan, Kecamatan, Kota"
                        class="w-full rounded-2xl bg-[#142617]/80 border border-fern/30 focus:border-fern/70 focus:bg-[#122314] focus:ring-4 focus:ring-fern/15 px-5 py-3 text-sm sm:text-base text-[#f2f5eb] placeholder-[#7e8371] focus:outline-none transition-all shadow-2xs resize-none font-normal"
                    >{{ old('address') }}</textarea>
                    @error('address')
                        <p class="text-xs text-rose-400 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                {{-- KATA SANDI & KONFIRMASI --}}
                <div class="auth-scroll-trigger auth-form-item grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-2 text-left">
                        <label for="password" class="block text-xs sm:text-sm font-bold text-[#f2f5eb]">
                            Kata Sandi Akun <span class="text-rose-400">*</span>
                        </label>
                        <input 
                            id="password"
                            type="password" 
                            name="password" 
                            required 
                            placeholder="Minimal 8 karakter"
                            class="w-full rounded-2xl bg-[#142617]/80 border border-fern/30 focus:border-fern/70 focus:bg-[#122314] focus:ring-4 focus:ring-fern/15 px-5 py-3 sm:py-3.5 text-sm sm:text-base text-[#f2f5eb] placeholder-[#7e8371] focus:outline-none transition-all shadow-2xs font-normal"
                        >
                        @error('password')
                            <p class="text-xs text-rose-400 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2 text-left">
                        <label for="password_confirmation" class="block text-xs sm:text-sm font-bold text-[#f2f5eb]">
                            Ulangi Kata Sandi <span class="text-rose-400">*</span>
                        </label>
                        <input 
                            id="password_confirmation"
                            type="password" 
                            name="password_confirmation" 
                            required 
                            placeholder="Ulangi kata sandi"
                            class="w-full rounded-2xl bg-[#142617]/80 border border-fern/30 focus:border-fern/70 focus:bg-[#122314] focus:ring-4 focus:ring-fern/15 px-5 py-3 sm:py-3.5 text-sm sm:text-base text-[#f2f5eb] placeholder-[#7e8371] focus:outline-none transition-all shadow-2xs font-normal"
                        >
                    </div>
                </div>

                {{-- PERSETUJUAN --}}
                <div class="auth-scroll-trigger auth-form-item flex items-start gap-3 pt-2 text-left">
                    <input 
                        id="terms" 
                        type="checkbox" 
                        required 
                        class="size-4.5 mt-0.5 rounded border-fern/30 bg-[#142617] text-[#122314] focus:ring-0 accent-sprout cursor-pointer shrink-0"
                    >
                    <label for="terms" class="text-xs sm:text-sm text-[#d9deca] leading-relaxed cursor-pointer select-none font-medium">
                        Saya menyatakan data identitas yang dimasukkan adalah benar untuk keperluan rekam medis klinik sesuai UU No. 17 Tahun 2023 tentang Kesehatan.
                    </label>
                </div>

                {{-- TOMBOL UTAMA (OPSI A): HIJAU SPROUT (#68ef3f) CERAH, RAMPING, DAN KONTRAS --}}
                <button 
                    type="submit" 
                    class="auth-submit-btn auth-form-item w-full rounded-2xl bg-[#68ef3f] hover:bg-[#5ae630] text-[#122314] font-black py-3.5 px-6 text-sm sm:text-base tracking-wide shadow-[0_8px_25px_rgba(104,239,63,0.35)] hover:shadow-[0_12px_35px_rgba(104,239,63,0.5)] transition-all duration-200 cursor-pointer flex items-center justify-center gap-2.5 mt-2 active:scale-[0.99]"
                >
                    <span>Daftarkan Pasien & Terbitkan Nomor RM</span>
                    <x-icon name="arrow-right" class="size-4.5" />
                </button>
            </form>

            {{-- FOOTER --}}
            <div class="auth-footer auth-form-item mt-6 sm:mt-7 text-center text-xs sm:text-sm text-[#d9deca]">
                <span>{{ __('Sudah pernah berobat atau punya akun?') }} </span>
                <a href="{{ route('login') }}" class="font-extrabold text-[#f2f5eb] hover:text-sprout underline decoration-fern/40 decoration-2 underline-offset-4 ml-1 transition-colors">
                    {{ __('Masuk ke Akun Anda') }}
                </a>
            </div>

        </div>

    </div>

</main>

<script>
    // ═══ 3D PARTICLE NETWORK PLEXUS CANVAS (PERSIS DI STRUKTUR ORGANISASI) ═══
    (function initAuthPlexus() {
        const canvas = document.getElementById('authPlexusCanvas');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        let particles = [];
        const PARTICLE_COUNT = 75;
        const CONNECTION_DIST = 160;
        const FOV = 400;
        let mouse = { x: -9999, y: -9999, active: false };

        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        function createParticles() {
            particles = [];
            for (let i = 0; i < PARTICLE_COUNT; i++) {
                particles.push({
                    x: Math.random() * canvas.width,
                    y: Math.random() * canvas.height,
                    z: Math.random() * 500,
                    vx: (Math.random() - 0.5) * 0.45,
                    vy: (Math.random() - 0.5) * 0.45,
                    vz: (Math.random() - 0.5) * 0.35,
                    baseR: Math.random() * 2.5 + 1.2,
                });
            }
        }
        createParticles();

        window.addEventListener('mousemove', (e) => {
            mouse.x = e.clientX;
            mouse.y = e.clientY;
            mouse.active = true;
        });
        window.addEventListener('mouseleave', () => {
            mouse.active = false;
            mouse.x = -9999;
            mouse.y = -9999;
        });

        function drawParticles() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const isDark = document.documentElement.classList.contains('dark');
            const greenRGB = isDark ? '104, 239, 63' : '38, 162, 0';

            particles.forEach(p => {
                p.x += p.vx;
                p.y += p.vy;
                p.z += p.vz;

                if (p.x < 0 || p.x > canvas.width) p.vx *= -1;
                if (p.y < 0 || p.y > canvas.height) p.vy *= -1;
                if (p.z < 0 || p.z > 500) p.vz *= -1;

                if (mouse.active) {
                    const dx = mouse.x - p.x;
                    const dy = mouse.y - p.y;
                    const d = Math.sqrt(dx * dx + dy * dy);
                    if (d < 180 && d > 1) {
                        const force = (180 - d) / 180;
                        p.x += (dx / d) * force * 1.2;
                        p.y += (dy / d) * force * 1.2;
                    }
                }

                const scale = FOV / (FOV + p.z);
                p.projX = p.x;
                p.projY = p.y;
                p.projR = p.baseR * scale;
                p.alpha = Math.min(1, Math.max(0.15, scale * 0.85));
            });

            // Garis koneksi
            for (let i = 0; i < particles.length; i++) {
                for (let j = i + 1; j < particles.length; j++) {
                    const p1 = particles[i];
                    const p2 = particles[j];
                    const dx = p1.projX - p2.projX;
                    const dy = p1.projY - p2.projY;
                    const dist = Math.sqrt(dx * dx + dy * dy);

                    if (dist < CONNECTION_DIST) {
                        const lineAlpha = (1 - dist / CONNECTION_DIST) * 0.25 * Math.min(p1.alpha, p2.alpha);
                        ctx.beginPath();
                        ctx.strokeStyle = `rgba(${greenRGB}, ${lineAlpha})`;
                        ctx.lineWidth = (1 - dist / CONNECTION_DIST) * 1.1;
                        ctx.moveTo(p1.projX, p1.projY);
                        ctx.lineTo(p2.projX, p2.projY);
                        ctx.stroke();
                    }
                }
            }

            // Titik partikel
            particles.forEach(p => {
                ctx.beginPath();
                ctx.arc(p.projX, p.projY, p.projR, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(${greenRGB}, ${p.alpha * 0.45})`;
                ctx.fill();

                ctx.beginPath();
                ctx.arc(p.projX, p.projY, p.projR * 0.4, 0, Math.PI * 2);
                ctx.fillStyle = `rgba(${greenRGB}, ${p.alpha * 0.85})`;
                ctx.fill();
            });

            requestAnimationFrame(drawParticles);
        }

        requestAnimationFrame(drawParticles);
    })();
</script>
@endsection
