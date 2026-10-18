@extends('layouts.app')

@section('title', 'Masuk — KLIK UNUSA')

@section('content')
<main class="grid min-h-screen lg:grid-cols-2">
    <section class="relative hidden overflow-hidden bg-[#073f3d] p-12 text-white lg:flex lg:flex-col lg:justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3"><span class="grid size-12 place-items-center rounded-2xl bg-white/10 text-teal-200"><x-icon name="heart-pulse" class="size-7" /></span><span><strong class="text-xl font-extrabold">KLIK UNUSA</strong><small class="block text-white/60">Klinik Pratama</small></span></a>
        <div class="relative z-10 max-w-lg"><p class="mb-4 text-sm font-bold uppercase tracking-[.2em] text-teal-200">Kesehatan lebih dekat</p><h1 class="text-5xl font-extrabold leading-[1.08] tracking-tight">Selamat datang kembali.</h1><p class="mt-6 text-lg leading-8 text-white/70">Akses layanan klinik, jadwal konsultasi, dan informasi kesehatan Anda dengan mudah.</p></div>
        <p class="text-sm text-white/45">Melayani dengan ilmu, merawat dengan hati.</p>
        <div class="absolute -bottom-24 -right-20 size-96 rounded-full border-[70px] border-white/[.04]"></div>
    </section>
    <section class="flex items-center justify-center px-5 py-12">
        <div class="w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-10 inline-flex items-center gap-2 text-sm font-bold text-[#0f8a7e]"><x-icon name="arrow-right" class="rotate-180" /> Kembali ke beranda</a>
            <h2 class="text-3xl font-extrabold tracking-tight">Masuk ke akun</h2>
            <p class="mt-2 text-slate-500 dark:text-slate-400">Gunakan email dan kata sandi yang terdaftar.</p>
            <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5">
                @csrf
                <label class="block"><span class="mb-2 block text-sm font-bold">Email</span><input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required class="form-input" placeholder="nama@email.com">@error('email')<small class="mt-1 block text-red-600">{{ $message }}</small>@enderror</label>
                <label class="block"><span class="mb-2 block text-sm font-bold">Kata sandi</span><input type="password" name="password" autocomplete="current-password" required class="form-input" placeholder="Masukkan kata sandi">@error('password')<small class="mt-1 block text-red-600">{{ $message }}</small>@enderror</label>
                <label class="flex items-center gap-2 text-sm text-slate-600 dark:text-slate-300"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-[#0f8a7e] focus:ring-[#0f8a7e]"> Ingat saya</label>
                <button class="w-full rounded-2xl bg-[#0f8a7e] px-5 py-3.5 font-bold text-white shadow-lg shadow-[#0f8a7e]/20 transition hover:bg-[#0c756b]">Masuk</button>
            </form>
            <p class="mt-6 text-center text-sm text-slate-500">Belum memiliki akun? <a href="{{ route('register') }}" class="font-bold text-[#0f8a7e]">Daftar sebagai pasien</a></p>
        </div>
    </section>
</main>
@endsection
