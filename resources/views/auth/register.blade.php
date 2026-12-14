@extends('layouts.app')

@section('title', 'Daftar Pasien — SIM & CRM Klinik Pratama UNUSA')

@section('content')
<main class="relative min-h-screen w-full flex items-center justify-center p-4 sm:p-6 font-sans antialiased text-white selection:bg-[#F2B705] selection:text-black overflow-hidden">

    {{-- 1. LATAR BELAKANG FULLSCREEN FOTO GEDUNG UNUSA HD + EFEK HIJAU EMERALD (KONSISTEN DENGAN LOGIN) --}}
    <div
        class="fixed inset-0 -z-30 w-full h-full bg-cover bg-[center_top] bg-no-repeat filter brightness-[1.0] contrast-[1.15] saturate-[1.3] scale-100"
        style="background-image: url('{{ asset('images/background-login-unusa.jpeg') }}')"
        aria-hidden="true"
    ></div>

    <div
        class="fixed inset-0 -z-20 bg-gradient-to-br from-[#022e19]/80 via-[#075c34]/65 to-[#0d8249]/55 mix-blend-color pointer-events-none"
        aria-hidden="true"
    ></div>

    <div
        class="fixed inset-0 -z-15 bg-gradient-to-b from-[#022414]/65 via-[#064225]/40 to-[#01170d]/80 mix-blend-multiply pointer-events-none"
        aria-hidden="true"
    ></div>

    <div
        class="fixed inset-0 -z-10 bg-[radial-gradient(ellipse_at_center,_rgba(16,185,129,0.30)_0%,_rgba(5,150,105,0.18)_45%,_transparent_75%)] pointer-events-none"
        aria-hidden="true"
    ></div>

    <div class="fixed inset-0 -z-5 pointer-events-none overflow-hidden">
        <div class="absolute top-1/4 -right-20 size-[600px] rounded-full bg-emerald-500/25 blur-[160px]"></div>
        <div class="absolute bottom-1/4 -left-20 size-[600px] rounded-full bg-[#0A5C36]/40 blur-[160px]"></div>
    </div>

    {{-- 2. KARTU REGISTER KACA BENING KRISTAL (KONSISTEN DENGAN LOGIN) --}}
    <div class="relative z-10 w-full max-w-[680px] rounded-[32px] bg-white/[0.06] hover:bg-white/[0.08] backdrop-blur-[6px] border border-white/35 p-6 sm:p-9 shadow-[0_25px_60px_rgba(0,0,0,0.45),inset_0_1px_2px_rgba(255,255,255,0.45)] my-6 transition-all duration-300">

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

        <div class="flex flex-col items-center mb-4">
            <x-clinic-logo iconClass="size-11 text-emerald-300 drop-shadow-md" />
            <span class="mt-2 text-xs font-extrabold tracking-widest uppercase text-white/90">KLINIK PRATAMA UNUSA</span>
        </div>

        <h1 class="text-3xl sm:text-4xl font-black text-center text-white tracking-wide mb-5 drop-shadow-[0_2px_10px_rgba(0,0,0,0.7)]">
            register
        </h1>

        <form method="POST" action="{{ route('register.store') }}" class="grid gap-3.5 sm:grid-cols-2">
            @csrf

            <label class="block sm:col-span-2">
                <span class="mb-1 block px-2 text-[11px] font-bold text-white/90">Nama Lengkap <span class="text-rose-300">*</span></span>
                <input
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Masukkan nama lengkap"
                    class="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-sm text-white placeholder:text-white/60 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                >
                @error('name')<small class="mt-1 block px-2 text-xs text-rose-300">{{ $message }}</small>@enderror
            </label>

            <label class="block">
                <span class="mb-1 block px-2 text-[11px] font-bold text-white/90">NIK (16 Digit) <span class="text-rose-300">*</span></span>
                <input
                    name="nik"
                    value="{{ old('nik') }}"
                    inputmode="numeric"
                    minlength="16"
                    maxlength="16"
                    pattern="[0-9]{16}"
                    oninput="this.value = this.value.replace(/\D/g, '').slice(0, 16)"
                    required
                    placeholder="16 digit NIK"
                    class="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-sm font-mono text-white placeholder:text-white/60 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                >
                @error('nik')<small class="mt-1 block px-2 text-xs text-rose-300">{{ $message }}</small>@enderror
            </label>

            <label class="block">
                <span class="mb-1 block px-2 text-[11px] font-bold text-white/90">Nomor BPJS (Opsional)</span>
                <input
                    name="bpjs"
                    value="{{ old('bpjs') }}"
                    inputmode="numeric"
                    minlength="13"
                    maxlength="13"
                    pattern="[0-9]{13}"
                    oninput="this.value = this.value.replace(/\D/g, '').slice(0, 13)"
                    placeholder="13 digit BPJS"
                    class="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-sm font-mono text-white placeholder:text-white/60 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                >
                @error('bpjs')<small class="mt-1 block px-2 text-xs text-rose-300">{{ $message }}</small>@enderror
            </label>

            <label class="block">
                <span class="mb-1 block px-2 text-[11px] font-bold text-white/90">Tempat Lahir <span class="text-rose-300">*</span></span>
                <input
                    name="birth_place"
                    value="{{ old('birth_place') }}"
                    required
                    placeholder="Contoh: Surabaya"
                    class="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-sm text-white placeholder:text-white/60 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                >
                @error('birth_place')<small class="mt-1 block px-2 text-xs text-rose-300">{{ $message }}</small>@enderror
            </label>

            <label class="block">
                <span class="mb-1 block px-2 text-[11px] font-bold text-white/90">Tanggal Lahir <span class="text-rose-300">*</span></span>
                <input
                    type="date"
                    name="birth_date"
                    value="{{ old('birth_date') }}"
                    max="{{ today()->toDateString() }}"
                    required
                    class="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-sm text-white focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)] [color-scheme:dark]"
                >
                @error('birth_date')<small class="mt-1 block px-2 text-xs text-rose-300">{{ $message }}</small>@enderror
            </label>

            <label class="block">
                <span class="mb-1 block px-2 text-[11px] font-bold text-white/90">Jenis Kelamin <span class="text-rose-300">*</span></span>
                <select
                    name="gender"
                    required
                    class="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-sm text-white focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                >
                    <option value="" class="text-slate-900">Pilih jenis kelamin</option>
                    <option value="perempuan" class="text-slate-900" @selected(old('gender') === 'perempuan')>Perempuan</option>
                    <option value="laki-laki" class="text-slate-900" @selected(old('gender') === 'laki-laki')>Laki-laki</option>
                </select>
                @error('gender')<small class="mt-1 block px-2 text-xs text-rose-300">{{ $message }}</small>@enderror
            </label>

            <label class="block">
                <span class="mb-1 block px-2 text-[11px] font-bold text-white/90">No. WhatsApp <span class="text-rose-300">*</span></span>
                <input
                    type="tel"
                    name="phone"
                    value="{{ old('phone') }}"
                    inputmode="numeric"
                    maxlength="16"
                    oninput="this.value = this.value.replace(/[^\d+]/g, '').slice(0, 16)"
                    required
                    placeholder="Contoh: 081234567890"
                    class="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-sm font-mono text-white placeholder:text-white/60 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                >
                @error('phone')<small class="mt-1 block px-2 text-xs text-rose-300">{{ $message }}</small>@enderror
            </label>

            <label class="block sm:col-span-2">
                <span class="mb-1 block px-2 text-[11px] font-bold text-white/90">Alamat <span class="text-rose-300">*</span></span>
                <textarea
                    name="address"
                    rows="2"
                    required
                    placeholder="Alamat domisili saat ini"
                    class="w-full rounded-2xl bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-sm text-white placeholder:text-white/60 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                >{{ old('address') }}</textarea>
                @error('address')<small class="mt-1 block px-2 text-xs text-rose-300">{{ $message }}</small>@enderror
            </label>

            <label class="block sm:col-span-2">
                <span class="mb-1 block px-2 text-[11px] font-bold text-white/90">Email <span class="text-rose-300">*</span></span>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    placeholder="nama@email.com"
                    class="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-sm text-white placeholder:text-white/60 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                >
                @error('email')<small class="mt-1 block px-2 text-xs text-rose-300">{{ $message }}</small>@enderror
            </label>

            <label class="block">
                <span class="mb-1 block px-2 text-[11px] font-bold text-white/90">Kata Sandi <span class="text-rose-300">*</span></span>
                <input
                    type="password"
                    name="password"
                    minlength="6"
                    autocomplete="new-password"
                    required
                    placeholder="Minimal 6 karakter"
                    class="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-sm text-white placeholder:text-white/60 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                >
                @error('password')<small class="mt-1 block px-2 text-xs text-rose-300">{{ $message }}</small>@enderror
            </label>

            <label class="block">
                <span class="mb-1 block px-2 text-[11px] font-bold text-white/90">Ulangi Kata Sandi <span class="text-rose-300">*</span></span>
                <input
                    type="password"
                    name="password_confirmation"
                    minlength="6"
                    autocomplete="new-password"
                    required
                    placeholder="Ulangi kata sandi"
                    class="w-full rounded-full bg-white/[0.04] hover:bg-white/[0.08] focus:bg-white/[0.12] border border-white/35 focus:border-white px-5 py-2.5 text-sm text-white placeholder:text-white/60 focus:outline-none transition-all shadow-[inset_0_1px_2px_rgba(255,255,255,0.15)]"
                >
            </label>

            <div class="sm:col-span-2 pt-2">
                <button
                    type="submit"
                    class="w-full rounded-full bg-white hover:bg-slate-100 text-slate-950 font-black py-3 px-6 text-sm shadow-[0_12px_28px_rgba(0,0,0,0.45)] hover:shadow-[0_16px_36px_rgba(0,0,0,0.55)] transition-all duration-200 active:scale-[0.98] cursor-pointer"
                >
                    register
                </button>
                <div class="mt-4 text-center text-xs text-white/90 drop-shadow-sm">
                    <span>Already have an account? </span>
                    <a href="{{ route('login') }}" class="font-bold text-white underline hover:text-emerald-300 transition-colors">
                        login
                    </a>
                </div>
            </div>
        </form>
    </div>
</main>
@endsection
