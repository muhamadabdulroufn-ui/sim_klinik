@extends('layouts.app')

@section('title', 'Login — SIM & CRM Klinik Pratama UNUSA')

@section('content')
<main class="relative min-h-screen w-full flex items-center justify-center p-4 sm:p-6 font-sans antialiased text-white selection:bg-[#F2B705] selection:text-black overflow-hidden">
    
    {{-- 1. LATAR BELAKANG FULLSCREEN FOTO GEDUNG UNUSA HD + EFEK HIJAU EMERALD INTENS --}}
    {{-- Layer 1: Foto Asli Full HD dengan Ketajaman Maksimal --}}
    <div 
        class="fixed inset-0 -z-30 w-full h-full bg-cover bg-[center_top] bg-no-repeat filter brightness-[1.0] contrast-[1.15] saturate-[1.3] scale-100"
        style="background-image: url('{{ asset('images/background-login-unusa.jpeg') }}')"
        aria-hidden="true"
    ></div>

    {{-- Layer 2: Color Grade Hijau Emerald Menyeluruh (Rona Bangunan & Langit ke Hijau UNUSA) --}}
    <div 
        class="fixed inset-0 -z-20 bg-gradient-to-br from-[#022e19]/80 via-[#075c34]/65 to-[#0d8249]/55 mix-blend-color pointer-events-none" 
        aria-hidden="true" 
    ></div>

    {{-- Layer 3: Multiply Hijau Medis Pekat untuk Kontras HD yang Mewah & Sinematik --}}
    <div 
        class="fixed inset-0 -z-15 bg-gradient-to-b from-[#022414]/65 via-[#064225]/40 to-[#01170d]/80 mix-blend-multiply pointer-events-none" 
        aria-hidden="true" 
    ></div>

    {{-- Layer 4: Aura Hijau Emerald Terang di Tengah (Pendaran Belakang Kartu Kaca) --}}
    <div 
        class="fixed inset-0 -z-10 bg-[radial-gradient(ellipse_at_center,_rgba(16,185,129,0.30)_0%,_rgba(5,150,105,0.18)_45%,_transparent_75%)] pointer-events-none" 
        aria-hidden="true" 
    ></div>

    {{-- Ambient Pendaran Hijau Sudut Layar --}}
    <div class="fixed inset-0 -z-5 pointer-events-none overflow-hidden">
        <div class="absolute top-1/4 -right-20 size-[600px] rounded-full bg-emerald-500/25 blur-[160px]"></div>
        <div class="absolute bottom-1/4 -left-20 size-[600px] rounded-full bg-[#0A5C36]/40 blur-[160px]"></div>
    </div>

    {{-- 2. KARTU LOGIN KACA BENING KRISTAL (CRYSTAL CLEAR GLASSMORPHISM) --}}
    <div class="relative z-10 w-full max-w-[390px] rounded-[32px] bg-white/[0.06] hover:bg-white/[0.08] backdrop-blur-[6px] border border-white/35 p-7 sm:p-9 shadow-[0_25px_60px_rgba(0,0,0,0.45),inset_0_1px_2px_rgba(255,255,255,0.45)] my-6 transition-all duration-300">
        
        <div class="pointer-events-none absolute -top-px left-10 right-10 h-px bg-gradient-to-r from-transparent via-white/80 to-transparent"></div>

        {{-- Tombol Kembali di Pojok Kiri Atas dalam Formulir --}}
        <div class="mb-3 flex justify-start">
            <a
                href="{{ route('home') }}"
                class="inline-flex items-center gap-1.5 text-sm font-extrabold text-white/90 hover:text-white transition-all hover:-translate-x-0.5"
            >
                <svg class="size-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
                <span>Kembali</span>
            </a>
        </div>

        <div class="flex flex-col items-center mb-5">
            <x-clinic-logo iconClass="size-12 text-emerald-300 drop-shadow-md" />
            <span class="mt-2 text-xs font-extrabold tracking-widest uppercase text-white/90">KLINIK PRATAMA UNUSA</span>
        </div>

        <h1 class="text-3xl sm:text-4xl font-black text-center text-white tracking-wide mb-6 drop-shadow-[0_2px_10px_rgba(0,0,0,0.7)]">
            login
        </h1>

        <form id="loginForm" method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            {{-- Input Username / Email --}}
            <div class="relative">
                <input 
                    id="loginEmail"
                    type="email" 
                    name="email" 
                    value="{{ old('email') }}" 
                    autocomplete="email" 
                    required 
                    placeholder="Email"
                    class="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-3 text-sm text-white placeholder:text-white/65 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)] drop-shadow-sm"
                >
                @error('email')
                    <small class="mt-1 block text-rose-300 text-xs px-2">{{ $message }}</small>
                @enderror
            </div>

            {{-- Input Password --}}
            <div class="relative">
                <input 
                    id="loginPassword"
                    type="password" 
                    name="password" 
                    autocomplete="current-password" 
                    required 
                    placeholder="password"
                    class="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-3 text-sm text-white placeholder:text-white/65 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)] drop-shadow-sm"
                >
                @error('password')
                    <small class="mt-1 block text-rose-300 text-xs px-2">{{ $message }}</small>
                @enderror
            </div>

            {{-- Checkbox Remember Me (Aktif secara default) --}}
            <div class="flex items-center px-2 pt-1 text-xs text-white drop-shadow-[0_1px_3px_rgba(0,0,0,0.8)]">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input 
                        type="checkbox" 
                        name="remember" 
                        value="1" 
                        checked
                        class="size-3.5 rounded border border-white/50 bg-white/20 text-slate-900 focus:ring-white accent-white cursor-pointer"
                    >
                    <span class="font-medium text-white/95">remember me</span>
                </label>
            </div>

            {{-- Tombol Login Putih Solid Kapsul --}}
            <button 
                type="submit" 
                class="w-full mt-2 rounded-full bg-white hover:bg-slate-100 text-slate-950 font-black py-3 px-6 text-sm shadow-[0_12px_28px_rgba(0,0,0,0.45)] hover:shadow-[0_16px_36px_rgba(0,0,0,0.55)] transition-all duration-200 active:scale-[0.98] cursor-pointer"
            >
                login
            </button>
        </form>

        {{-- Akun Demo (1-Klik Masuk) --}}
        <div class="mt-6 pt-5 border-t border-white/20">
            <p class="text-[11px] font-bold uppercase tracking-wider text-white/80 text-center mb-3">
                Akun Demo (Klik untuk Masuk)
            </p>
            <div class="grid grid-cols-2 gap-2">
                <button
                    type="button"
                    onclick="fillDemoLogin('superadmin@klik.unusa.ac.id', 'superadmin123')"
                    class="rounded-2xl bg-white/10 hover:bg-white/20 border border-white/25 px-3 py-2 text-left transition-all cursor-pointer"
                >
                    <span class="block text-[11px] font-bold text-white">Super Admin</span>
                    <span class="block text-[10px] text-white/70 truncate">superadmin@klik...</span>
                </button>
                <button
                    type="button"
                    onclick="fillDemoLogin('admin@klik.unusa.ac.id', 'admin123')"
                    class="rounded-2xl bg-white/10 hover:bg-white/20 border border-white/25 px-3 py-2 text-left transition-all cursor-pointer"
                >
                    <span class="block text-[11px] font-bold text-white">Admin Klinik</span>
                    <span class="block text-[10px] text-white/70 truncate">admin@klik...</span>
                </button>
                <button
                    type="button"
                    onclick="fillDemoLogin('dokter@klik.unusa.ac.id', 'dokter123')"
                    class="rounded-2xl bg-white/10 hover:bg-white/20 border border-white/25 px-3 py-2 text-left transition-all cursor-pointer"
                >
                    <span class="block text-[11px] font-bold text-white">Dokter</span>
                    <span class="block text-[10px] text-white/70 truncate">dokter@klik...</span>
                </button>
                <button
                    type="button"
                    onclick="fillDemoLogin('member@klik.unusa.ac.id', 'member123')"
                    class="rounded-2xl bg-white/10 hover:bg-white/20 border border-white/25 px-3 py-2 text-left transition-all cursor-pointer"
                >
                    <span class="block text-[11px] font-bold text-white">Pasien Demo</span>
                    <span class="block text-[10px] text-white/70 truncate">member@klik...</span>
                </button>
            </div>
        </div>

        {{-- Footer --}}
        <div class="mt-5 text-center text-xs text-white/90 drop-shadow-sm">
            <span>Dont have an account? </span>
            <a href="{{ route('register') }}" class="font-bold text-white underline hover:text-emerald-300 transition-colors">
                register
            </a>
        </div>

    </div>
</main>

<script>
    function fillDemoLogin(email, password) {
        const emailInput = document.getElementById('loginEmail');
        const passwordInput = document.getElementById('loginPassword');
        const form = document.getElementById('loginForm');
        if (emailInput && passwordInput && form) {
            emailInput.value = email;
            passwordInput.value = password;
            form.submit();
        }
    }
</script>
@endsection
