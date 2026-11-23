@extends('layouts.app')

@section('title', 'Akun Pasien — KLIK UNUSA')

@section('content')
<header class="border-b border-slate-100 bg-white dark:border-slate-800 dark:bg-slate-900"><div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8"><a href="{{ route('home') }}" class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-xl bg-[#0f8a7e] text-white"><x-icon name="heart-pulse" /></span><span><strong class="block font-extrabold text-[#073f3d] dark:text-white">KLIK UNUSA</strong><small class="text-xs text-slate-500">Area Pasien</small></span></a><div class="flex items-center gap-3"><span class="hidden text-sm font-bold sm:block">{{ auth()->user()->name }}</span><form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold dark:border-slate-700">Keluar</button></form></div></div></header>
<main class="mx-auto max-w-7xl px-4 py-9 sm:px-8">
    <div class="rounded-[1.75rem] bg-gradient-to-r from-[#0f8a7e] to-[#073f3d] p-7 text-white sm:p-9"><p class="text-sm font-bold text-teal-100">Area pasien</p><h1 class="mt-2 text-3xl font-extrabold tracking-tight">Halo, {{ auth()->user()->name }}.</h1><p class="mt-2 text-white/75">Kelola kunjungan kesehatan Anda di sini.</p></div>

    {{-- Quick actions --}}
    <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <a href="{{ route('member.screening') }}" class="soft-card group flex items-start gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-red-50 text-red-600 transition group-hover:bg-red-600 group-hover:text-white dark:bg-red-950"><x-icon name="alert" class="size-6" /></span>
            <div><h3 class="font-extrabold">Skrining Darurat</h3><p class="mt-1 text-xs text-slate-500">Asesmen kegawatdaruratan</p></div>
        </a>
        <a href="{{ route('member.consultation') }}" class="soft-card group flex items-start gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 transition group-hover:bg-emerald-600 group-hover:text-white dark:bg-emerald-950"><x-icon name="phone" class="size-6" /></span>
            <div><h3 class="font-extrabold">Konsultasi Online</h3><p class="mt-1 text-xs text-slate-500">Via WhatsApp</p></div>
        </a>
        <a href="{{ route('member.reviews') }}" class="soft-card group flex items-start gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-amber-50 text-amber-600 transition group-hover:bg-amber-600 group-hover:text-white dark:bg-amber-950"><x-icon name="star" class="size-6" /></span>
            <div><h3 class="font-extrabold">Ulasan Pelayanan</h3><p class="mt-1 text-xs text-slate-500">Berikan penilaian</p></div>
        </a>
        <a href="{{ route('home') }}#kalkulator" class="soft-card group flex items-start gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white dark:bg-blue-950"><x-icon name="calculator" class="size-6" /></span>
            <div><h3 class="font-extrabold">Kalkulator Kesehatan</h3><p class="mt-1 text-xs text-slate-500">Cek kesehatan mandiri</p></div>
        </a>
    </div>
    <div class="mt-7 grid gap-6 lg:grid-cols-[.8fr_1.2fr]">
        <section class="soft-card p-5 sm:p-7"><div><p class="section-kicker">Buat kunjungan</p><h2 class="mt-2 text-xl font-extrabold">Daftar antrean klinik</h2><p class="mt-2 text-sm leading-6 text-slate-500">Pilih tanggal kunjungan dan sampaikan keluhan awal Anda.</p></div>
            <form method="POST" action="{{ route('member.queues.store') }}" class="mt-5 space-y-4">@csrf
                <label class="block"><span class="form-label">Tanggal kunjungan</span><input type="date" name="date" min="{{ today()->toDateString() }}" value="{{ old('date', today()->toDateString()) }}" required class="form-input">@error('date')<small class="form-error">{{ $message }}</small>@enderror</label>
                <label class="block"><span class="form-label">Metode pembayaran</span><select name="payer" required class="form-input"><option value="umum" @selected(old('payer') === 'umum')>Umum</option><option value="bpjs" @selected(old('payer') === 'bpjs')>BPJS Kesehatan</option></select>@error('payer')<small class="form-error">{{ $message }}</small>@enderror</label>
                <label class="block"><span class="form-label">Keluhan</span><textarea name="complaint" rows="4" required maxlength="2000" class="form-input" placeholder="Jelaskan keluhan utama Anda">{{ old('complaint') }}</textarea>@error('complaint')<small class="form-error">{{ $message }}</small>@enderror</label>
                <button class="w-full rounded-xl bg-[#0f8a7e] px-5 py-3.5 font-extrabold text-white hover:bg-[#0c756b]">Daftar antrean</button>
            </form>
        </section>
        <section class="soft-card overflow-hidden"><div class="flex items-center justify-between border-b border-slate-100 p-5 dark:border-slate-800 sm:p-7"><div><p class="section-kicker">Kunjungan Anda</p><h2 class="mt-2 text-xl font-extrabold">Riwayat antrean</h2></div><span class="grid size-11 place-items-center rounded-xl bg-teal-50 text-[#0f8a7e] dark:bg-teal-950"><x-icon name="list-ordered" /></span></div><div class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse ($queues as $queue)
                <article class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between sm:px-7"><div><div class="flex items-center gap-3"><span class="text-lg font-extrabold text-[#0f8a7e]">{{ $queue->number }}</span><span class="status-pill {{ $queue->status === 'selesai' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : ($queue->status === 'diperiksa' ? 'bg-amber-50 text-amber-700 dark:bg-amber-950 dark:text-amber-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300') }}">{{ ucfirst($queue->status) }}</span></div><p class="mt-1 text-sm text-slate-500">{{ $queue->date->translatedFormat('l, d F Y') }} · {{ strtoupper($queue->payer) }}</p><p class="mt-2 line-clamp-2 text-sm">{{ $queue->complaint }}</p></div><p class="text-xs text-slate-500">{{ $queue->doctor?->name ?? 'Menunggu dokter' }}</p></article>
            @empty
                <div class="p-10 text-center"><span class="mx-auto grid size-12 place-items-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800"><x-icon name="calendar" /></span><p class="mt-3 font-bold">Belum ada kunjungan</p><p class="mt-1 text-sm text-slate-500">Antrean yang Anda daftarkan akan muncul di sini.</p></div>
            @endforelse
        </div></section>
    </div>
    <section class="soft-card mt-7 overflow-hidden"><div class="border-b border-slate-100 p-5 dark:border-slate-800 sm:p-7"><p class="section-kicker">Riwayat kesehatan</p><h2 class="mt-2 text-xl font-extrabold">Rekam medis saya</h2></div><div class="divide-y divide-slate-100 dark:divide-slate-800">@forelse ($records as $record)<article class="grid gap-2 p-5 sm:grid-cols-[180px_1fr_1.2fr] sm:items-center sm:px-7"><p class="text-sm font-bold text-slate-500">{{ $record->created_at->format('d M Y') }}</p><p class="font-extrabold">{{ $record->diagnosis }}</p><p class="text-sm text-slate-500">Dokter {{ $record->doctor?->name ?? 'KLIK UNUSA' }}</p></article>@empty<div class="p-8 text-center text-sm text-slate-500">Rekam medis kunjungan Anda akan muncul di sini setelah pemeriksaan selesai.</div>@endforelse</div></section>
</main>
@endsection
