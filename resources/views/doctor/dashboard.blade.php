@extends('layouts.dashboard')

@section('title', __('Dashboard Dokter'))
@section('description', __('Ringkasan skrining dan jadwal praktik Anda'))

@section('content')
<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-sm font-semibold text-[#0f8a7e]">{{ __('Ruang kerja dokter') }}</p>
        <h2 class="mt-1 text-xl font-semibold text-slate-800 dark:text-white">{{ __('Selamat bertugas, :name', ['name' => auth()->user()->name]) }}</h2>
        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ now()->locale(app()->getLocale())->translatedFormat('l, d F Y') }}</p>
    </div>
    <a href="{{ route('doctor.reports.index') }}" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg bg-[#0f8a7e] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#0c756b] sm:w-auto">
        <x-icon name="bar-chart" class="size-4" /> {{ __('Buka laporan pasien') }}
    </a>
</div>

<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Statistik praktik dokter') }}">
    @foreach ($stats as $stat)
        <article class="soft-card flex min-h-[90px] items-center gap-3 rounded-xl p-2">
            <span class="{{ $stat['tone'] }} grid size-[72px] shrink-0 place-items-center rounded-lg text-white">
                <x-icon :name="$stat['icon']" class="size-6" />
            </span>
            <div class="min-w-0">
                <p class="text-xs font-medium leading-4 text-slate-500 dark:text-slate-400">{{ $stat['label'] }}</p>
                <p class="mt-1 text-lg font-semibold leading-none text-slate-800 dark:text-white">{{ number_format($stat['value'], 0, ',', '.') }}</p>
            </div>
        </article>
    @endforeach
</section>

<div class="mt-6 grid gap-5 xl:grid-cols-[minmax(0,1.4fr)_minmax(300px,.8fr)]">
    <section class="soft-card overflow-hidden rounded-xl">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">
            <div>
                <h2 class="font-semibold">{{ __('Skrining pasien terbaru') }}</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('Hasil skrining mandiri yang dikirim pasien') }}</p>
            </div>
            <a href="{{ route('doctor.reports.index') }}" class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-[#0f8a7e]/20 px-3 text-sm font-semibold text-[#0f8a7e] transition hover:bg-teal-50 dark:hover:bg-teal-950/40">
                {{ __('Lihat laporan') }} <x-icon name="arrow-right" class="size-4" />
            </a>
        </div>
        <div class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse ($recentScreenings as $screening)
                <article class="flex items-center justify-between gap-3 px-5 py-4 sm:px-6">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-teal-50 text-xs font-semibold text-[#0f8a7e] dark:bg-teal-950">#{{ $screening->id }}</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold">{{ $screening->patient?->name ?? __('Pasien') }}</p>
                            <p class="mt-1 truncate text-sm text-slate-500 dark:text-slate-400">{{ $screening->recommendation ?: __('Skrining mandiri') }}</p>
                            <p class="mt-1 text-xs text-slate-400">{{ $screening->created_at->locale(app()->getLocale())->translatedFormat('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    <span class="status-pill shrink-0 {{ $screening->is_emergency ? 'bg-rose-50 text-rose-700 dark:bg-rose-950 dark:text-rose-300' : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' }}">
                        {{ $screening->is_emergency ? __('Darurat') : __('Normal') }}
                    </span>
                </article>
            @empty
                <div class="px-6 py-10 text-center text-sm text-slate-500 dark:text-slate-400">{{ __('Belum ada data skrining pasien.') }}</div>
            @endforelse
        </div>
    </section>

    <section class="soft-card rounded-xl p-5 sm:p-6">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="font-semibold">{{ __('Jadwal praktik hari ini') }}</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('Jadwal layanan dokter') }}</p>
            </div>
            <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-amber-50 text-amber-600 dark:bg-amber-950"><x-icon name="calendar" /></span>
        </div>
        <div class="mt-5 grid gap-2.5">
            @forelse ($todaySchedules as $schedule)
                <div class="flex items-center justify-between gap-3 rounded-lg bg-slate-50 px-4 py-3 dark:bg-slate-800">
                    <div class="min-w-0">
                        <p class="whitespace-nowrap font-semibold">{{ substr($schedule->starts_at, 0, 5) }}–{{ substr($schedule->ends_at, 0, 5) }}</p>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $schedule->room ?: __('Ruang pemeriksaan') }}</p>
                    </div>
                    <span class="size-2 rounded-full bg-emerald-500" aria-label="{{ __('Jadwal aktif') }}"></span>
                </div>
            @empty
                <div class="rounded-lg bg-slate-50 p-4 text-sm leading-6 text-slate-500 dark:bg-slate-800 dark:text-slate-400">{{ __('Jadwal praktik hari ini belum tersedia.') }}</div>
            @endforelse
        </div>
        <a href="{{ route('doctor.schedules.index') }}" class="mt-5 inline-flex min-h-10 items-center gap-2 text-sm font-semibold text-[#0f8a7e] hover:text-[#073f3d]">
            {{ __('Buka jadwal mingguan') }} <x-icon name="arrow-right" class="size-4" />
        </a>
    </section>

    <section class="soft-card rounded-xl p-5 xl:col-span-2 sm:p-6">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="font-semibold">{{ __('Akses cepat') }}</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('Buka data praktik dan laporan pasien') }}</p>
            </div>
            <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-teal-50 text-[#0f8a7e] dark:bg-teal-950"><x-icon name="clipboard-heart" /></span>
        </div>
        <div class="mt-5 grid gap-3 sm:grid-cols-2">
            <a href="{{ route('doctor.records.index') }}" class="quick-link min-h-12 rounded-lg"><x-icon name="clipboard-heart" /> {{ __('Rekam Medis') }} <x-icon name="arrow-right" class="ml-auto size-4" /></a>
            <a href="{{ route('doctor.reports.index') }}" class="quick-link min-h-12 rounded-lg"><x-icon name="bar-chart" /> {{ __('Laporan dan ekspor data') }} <x-icon name="arrow-right" class="ml-auto size-4" /></a>
        </div>
    </section>
</div>
@endsection
