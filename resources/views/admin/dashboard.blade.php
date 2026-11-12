@extends('layouts.dashboard')

@section('title', 'Ringkasan')
@section('description', 'Pantau aktivitas KLIK Pratama UNUSA')

@section('content')
<div class="overflow-hidden rounded-[1.75rem] bg-gradient-to-r from-[#0f8a7e] via-[#10877c] to-[#073f3d] p-7 text-white shadow-xl shadow-[#073f3d]/10 sm:p-9">
    <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between"><div><p class="text-xs font-extrabold uppercase tracking-[.18em] text-teal-100">Panel administrasi</p><h2 class="mt-2 text-2xl font-extrabold tracking-tight sm:text-3xl">Selamat datang, {{ auth()->user()->name }}</h2><p class="mt-2 text-sm text-white/75">Ringkasan operasional klinik hari ini, {{ now()->translatedFormat('l, d F Y') }}.</p></div><span class="grid size-14 place-items-center rounded-2xl bg-white/10"><x-icon name="heart-pulse" class="size-7 text-teal-100" /></span></div>
</div>
<div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($stats as $stat)
        <article class="soft-card p-5 sm:p-6"><div class="flex items-center justify-between"><span class="text-sm font-bold text-slate-500 dark:text-slate-400">{{ $stat['label'] }}</span><span class="grid size-10 place-items-center rounded-xl bg-teal-50 text-[#0f8a7e] dark:bg-teal-950"><x-icon :name="$stat['icon']" class="size-5" /></span></div><p class="mt-4 text-3xl font-extrabold tracking-tight">{{ number_format($stat['value'], 0, ',', '.') }}</p><p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Data tercatat di sistem</p></article>
    @endforeach
</div>
<div class="mt-7 grid gap-6 xl:grid-cols-[1.4fr_.6fr]">
    <section class="soft-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6"><div><h3 class="font-extrabold">Antrean hari ini</h3><p class="mt-1 text-xs text-slate-500">Kunjungan yang terdaftar untuk hari ini</p></div><span class="rounded-full bg-teal-50 px-3 py-1.5 text-xs font-extrabold text-[#0f8a7e] dark:bg-teal-950">{{ $recentQueues->count() }} antrean</span></div>
        <div class="overflow-x-auto"><table class="w-full min-w-[560px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900"><tr><th class="px-6 py-3">Nomor</th><th class="px-6 py-3">Pasien</th><th class="px-6 py-3">Dokter</th><th class="px-6 py-3">Status</th></tr></thead><tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse ($recentQueues as $queue)
                <tr><td class="px-6 py-4 font-extrabold text-[#0f8a7e]">{{ $queue->number }}</td><td class="px-6 py-4 font-semibold">{{ $queue->patient?->name ?? 'Pasien dihapus' }}</td><td class="px-6 py-4 text-slate-500">{{ $queue->doctor?->name ?? 'Belum ditugaskan' }}</td><td class="px-6 py-4"><span class="status-pill {{ $queue->status === 'selesai' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : ($queue->status === 'diperiksa' ? 'bg-amber-50 text-amber-700 dark:bg-amber-950 dark:text-amber-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300') }}">{{ ucfirst($queue->status) }}</span></td></tr>
            @empty
                <tr><td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">Belum ada antrean hari ini.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>
    <section class="soft-card p-5 sm:p-6"><h3 class="font-extrabold">Akses cepat</h3><p class="mt-1 text-xs text-slate-500">Kelola informasi klinik</p><div class="mt-5 grid gap-3"><a href="{{ route('admin.content.edit') }}" class="quick-link"><x-icon name="building" /> Edit konten utama <x-icon name="arrow-right" class="ml-auto size-4" /></a><a href="{{ route('admin.services.index') }}" class="quick-link"><x-icon name="heart-pulse" /> Kelola layanan <x-icon name="arrow-right" class="ml-auto size-4" /></a><a href="{{ route('admin.opening-hours.edit') }}" class="quick-link"><x-icon name="clock-3" /> Atur jam pelayanan <x-icon name="arrow-right" class="ml-auto size-4" /></a><a href="{{ route('admin.promos.index') }}" class="quick-link"><x-icon name="megaphone" /> Kelola promo <x-icon name="arrow-right" class="ml-auto size-4" /></a>@if (auth()->user()->role === 'super_admin')<a href="{{ route('admin.accounts.index') }}" class="quick-link"><x-icon name="users" /> Kelola akun <x-icon name="arrow-right" class="ml-auto size-4" /></a><a href="{{ route('admin.settings.edit') }}" class="quick-link"><x-icon name="settings" /> Konfigurasi sistem <x-icon name="arrow-right" class="ml-auto size-4" /></a>@endif</div></section>
</div>
@endsection
