@extends('layouts.dashboard')

@section('title', $isSuperAdmin ? __('Dashboard Super Admin') : __('Dashboard Admin'))
@section('description', $isSuperAdmin ? __('Ringkasan akun dan pengelolaan sistem klinik') : __('Pantau aktivitas operasional Klinik Pratama UNUSA'))

@section('content')
<section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Statistik klinik') }}">
    @foreach ($stats as $stat)
        <article class="soft-card min-h-[148px] rounded-xl p-5">
            <div class="flex items-start justify-between gap-3">
                <span class="{{ $stat['tone'] }} grid size-11 shrink-0 place-items-center rounded-xl text-white">
                    <x-icon :name="$stat['icon']" class="size-5" />
                </span>
                <span class="rounded-full bg-slate-50 px-2.5 py-1 text-[11px] font-medium text-slate-500 dark:bg-slate-800 dark:text-slate-400">{{ __('Ringkasan') }}</span>
            </div>
            <p class="mt-4 text-2xl font-semibold leading-none text-slate-800 dark:text-white">{{ number_format($stat['value'], 0, ',', '.') }}</p>
            <div class="mt-2 flex flex-wrap items-baseline justify-between gap-x-2 gap-y-1">
                <p class="text-sm font-medium text-slate-700 dark:text-slate-200">{{ $stat['label'] }}</p>
                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $stat['description'] }}</p>
            </div>
        </article>
    @endforeach
</section>

<div class="mt-6 grid gap-5 xl:grid-cols-3">
    <section class="soft-card min-w-0 rounded-xl p-5 sm:p-6 xl:col-span-2" aria-labelledby="screening-activity-title">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h2 id="screening-activity-title" class="text-base font-semibold text-slate-800 dark:text-white">{{ __('Aktivitas skrining') }}</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('Jumlah skrining harian selama tujuh hari terakhir') }}</p>
            </div>
            <span class="rounded-lg bg-teal-50 px-3 py-2 text-sm font-semibold text-[#0f766e] dark:bg-teal-950 dark:text-teal-300">
                {{ __(':count skrining', ['count' => number_format($weeklyScreeningTotal, 0, ',', '.')]) }}
            </span>
        </div>

        @if ($weeklyScreeningTotal > 0)
            <div class="mt-6 grid grid-cols-7 gap-1 sm:gap-4" role="img" aria-label="{{ __('Grafik aktivitas skrining tujuh hari terakhir, total :count skrining', ['count' => $weeklyScreeningTotal]) }}">
                @foreach ($screeningActivity as $day)
                    <div class="flex min-w-0 flex-col items-center">
                        <span class="whitespace-nowrap text-[10px] font-medium tabular-nums text-slate-600 dark:text-slate-300 sm:text-xs">{{ $day['value'] }}</span>
                        <div class="mt-2 flex h-28 w-full items-end rounded-lg bg-slate-50 p-0.5 dark:bg-slate-800/70 sm:h-36 sm:p-1">
                            <span
                                class="w-full rounded-md bg-[#35ad94] transition-[height] duration-300"
                                style="height: {{ $day['height'] }}%"
                                aria-hidden="true"
                            ></span>
                        </div>
                        <span class="mt-2 whitespace-nowrap text-[10px] text-slate-500 dark:text-slate-400 sm:text-[11px]">{{ $day['date'] }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="mt-6 flex min-h-44 flex-col items-center justify-center rounded-xl bg-slate-50 px-5 text-center dark:bg-slate-800/70">
                <span class="grid size-11 place-items-center rounded-xl bg-white text-[#0f8a7e] shadow-sm dark:bg-slate-700 dark:text-teal-300">
                    <x-icon name="activity" class="size-5" />
                </span>
                <p class="mt-3 text-sm font-medium text-slate-700 dark:text-slate-200">{{ __('Belum ada data skrining') }}</p>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('Data tujuh hari terakhir akan tampil di sini.') }}</p>
            </div>
        @endif
    </section>

    <section class="soft-card min-w-0 rounded-xl p-5 sm:p-6">
        <h2 class="text-base font-semibold text-slate-800 dark:text-white">{{ $isSuperAdmin ? __('Administrasi sistem') : __('Akses cepat') }}</h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $isSuperAdmin ? __('Kelola akses dan pengaturan klinik') : __('Buka menu operasional klinik') }}</p>
        <div class="mt-5 grid gap-2.5">
            @if ($isSuperAdmin)
                <a href="{{ route('admin.accounts.index') }}" class="quick-link min-h-12 rounded-lg"><x-icon name="users" /> {{ __('Kelola Akun') }} <x-icon name="arrow-right" class="ml-auto size-4" /></a>
                <a href="{{ route('admin.settings.edit') }}" class="quick-link min-h-12 rounded-lg"><x-icon name="settings" /> {{ __('Konfigurasi Sistem') }} <x-icon name="arrow-right" class="ml-auto size-4" /></a>
                <a href="{{ route('admin.content.edit') }}" class="quick-link min-h-12 rounded-lg"><x-icon name="building" /> {{ __('Konten Klinik') }} <x-icon name="arrow-right" class="ml-auto size-4" /></a>
                <a href="{{ route('admin.services.index') }}" class="quick-link min-h-12 rounded-lg"><x-icon name="heart-pulse" /> {{ __('Layanan Medis') }} <x-icon name="arrow-right" class="ml-auto size-4" /></a>
            @else
                <a href="{{ route('admin.content.edit') }}" class="quick-link min-h-12 rounded-lg"><x-icon name="building" /> {{ __('Konten Klinik') }} <x-icon name="arrow-right" class="ml-auto size-4" /></a>
                <a href="{{ route('admin.services.index') }}" class="quick-link min-h-12 rounded-lg"><x-icon name="heart-pulse" /> {{ __('Layanan Medis') }} <x-icon name="arrow-right" class="ml-auto size-4" /></a>
                <a href="{{ route('admin.opening-hours.edit') }}" class="quick-link min-h-12 rounded-lg"><x-icon name="clock-3" /> {{ __('Jam Pelayanan') }} <x-icon name="arrow-right" class="ml-auto size-4" /></a>
                <a href="{{ route('admin.promos.index') }}" class="quick-link min-h-12 rounded-lg"><x-icon name="megaphone" /> {{ __('Promo & Banner') }} <x-icon name="arrow-right" class="ml-auto size-4" /></a>
            @endif
        </div>
    </section>
</div>

<section class="soft-card mt-6 overflow-hidden rounded-xl" aria-labelledby="recent-activity-title">
    @if ($isSuperAdmin)
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">
            <div>
                <h2 id="recent-activity-title" class="text-base font-semibold text-slate-800 dark:text-white">{{ __('Akun terbaru') }}</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('Pengguna yang baru ditambahkan ke sistem') }}</p>
            </div>
            <a href="{{ route('admin.accounts.index') }}" class="inline-flex min-h-10 items-center gap-2 rounded-lg border border-[#0f8a7e]/20 px-3 text-sm font-semibold text-[#0f8a7e] transition hover:bg-teal-50 dark:hover:bg-teal-950/40">
                {{ __('Kelola Akun') }} <x-icon name="arrow-right" class="size-4" />
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[620px] text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-500 dark:bg-slate-900 dark:text-slate-400">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 sm:px-6">{{ __('Nama') }}</th>
                        <th scope="col" class="px-5 py-3.5">{{ __('Peran') }}</th>
                        <th scope="col" class="px-5 py-3.5">{{ __('Status') }}</th>
                        <th scope="col" class="px-5 py-3.5">{{ __('Terdaftar') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($recentAccounts as $account)
                        <tr>
                            <td class="px-5 py-4 sm:px-6">
                                <p class="font-medium text-slate-800 dark:text-slate-100">{{ $account->name }}</p>
                                <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">{{ $account->email }}</p>
                            </td>
                            <td class="px-5 py-4 capitalize text-slate-600 dark:text-slate-300">{{ __(\Illuminate\Support\Str::headline($account->role)) }}</td>
                            <td class="px-5 py-4">
                                <span class="status-pill {{ $account->active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-rose-50 text-rose-700 dark:bg-rose-950 dark:text-rose-300' }}">
                                    {{ $account->active ? __('Aktif') : __('Nonaktif') }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-slate-500 dark:text-slate-400">{{ $account->created_at->locale(app()->getLocale())->translatedFormat('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">{{ __('Belum ada akun yang terdaftar.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @else
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">
            <div>
                <h2 id="recent-activity-title" class="text-base font-semibold text-slate-800 dark:text-white">{{ __('Skrining terbaru') }}</h2>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ __('Data skrining pasien yang masuk ke klinik') }}</p>
            </div>
            <span class="rounded-full bg-teal-50 px-3 py-1.5 text-xs font-semibold text-[#0f8a7e] dark:bg-teal-950">{{ __(':count data terbaru', ['count' => $recentScreenings->count()]) }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[560px] text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-500 dark:bg-slate-900 dark:text-slate-400">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 sm:px-6">{{ __('ID') }}</th>
                        <th scope="col" class="px-5 py-3.5">{{ __('Pasien') }}</th>
                        <th scope="col" class="px-5 py-3.5">{{ __('Waktu') }}</th>
                        <th scope="col" class="px-5 py-3.5">{{ __('Status') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($recentScreenings as $screening)
                        <tr>
                            <td class="px-5 py-4 font-semibold text-[#0f8a7e] sm:px-6">#{{ $screening->id }}</td>
                            <td class="px-5 py-4 font-semibold">{{ $screening->patient?->name ?? __('Pasien') }}</td>
                            <td class="px-5 py-4 text-slate-500 dark:text-slate-400">{{ $screening->created_at->locale(app()->getLocale())->translatedFormat('d M Y, H:i') }}</td>
                            <td class="px-5 py-4">
                                <span class="status-pill {{ $screening->is_emergency ? 'bg-rose-50 text-rose-700 dark:bg-rose-950 dark:text-rose-300' : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' }}">
                                    {{ $screening->is_emergency ? __('Darurat') : __('Normal') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-500">{{ __('Belum ada skrining terbaru.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
