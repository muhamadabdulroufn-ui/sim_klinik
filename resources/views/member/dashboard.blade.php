@extends('layouts.patient')

@section('title', __('Dashboard Pasien'))

@section('content')
<div class="space-y-8">
    {{-- Header Sambutan --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-2">
        <div>
            <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider block mb-1">
                {{ __('Area Pasien') }} &middot; {{ auth()->user()->medical_record_number ?? __('Pasien Terdaftar') }}
            </span>
            <h1 class="text-2xl sm:text-4xl lg:text-5xl font-display font-black tracking-tight text-onyx dark:text-white break-words">
                {{ __('Halo') }}, <span class="text-verdant dark:text-sprout">{{ auth()->user()->name }}</span>
            </h1>
            <p class="mt-2 text-sm text-onyx/75 dark:text-fern">
                {{ __('Pantau skrining keluhan, rekam medis, dan ulasan layanan klinik.') }}
            </p>
        </div>

        @if ($latestScreening)
            <a href="{{ route('member.screening.history') }}" class="inline-flex shrink-0 items-center gap-2.5 rounded-full border border-onyx/15 dark:border-sprout/35 bg-white dark:bg-[#1a2d1d] px-4 py-2 text-xs font-bold text-onyx dark:text-sprout shadow-sm transition hover:border-sprout self-start md:self-end">
                <span class="size-2 rounded-full bg-verdant dark:bg-sprout animate-pulse"></span>
                <span>{{ __('Skrining Terakhir') }}: {{ $latestScreening->created_at->format('d M Y') }}</span>
            </a>
        @endif
    </div>

    {{-- Kartu Akses Cepat --}}
    <div class="grid gap-3.5 sm:gap-4 sm:grid-cols-2">
        <a href="{{ route('member.screening.history') }}" class="group flex items-start gap-3.5 sm:gap-4 rounded-[22px] sm:rounded-[24px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-4 sm:p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-sprout/60 hover:shadow-lg">
            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-sproutWash dark:bg-moss text-verdant dark:text-sprout transition group-hover:bg-sprout group-hover:text-forest">
                <x-icon name="clipboard-heart" class="size-6" />
            </span>
            <div>
                <h3 class="font-display font-extrabold text-onyx dark:text-white">{{ __('Riwayat Skrining') }}</h3>
                <p class="mt-1 text-xs text-sage dark:text-fern">{{ $screeningCount }} {{ __('keluhan tersimpan & tambah skrining') }}</p>
            </div>
        </a>

        <a href="{{ route('member.reviews') }}" class="group flex items-start gap-3.5 sm:gap-4 rounded-[22px] sm:rounded-[24px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-4 sm:p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-sprout/60 hover:shadow-lg">
            <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-sproutWash dark:bg-moss text-verdant dark:text-sprout transition group-hover:bg-sprout group-hover:text-forest">
                <x-icon name="star" class="size-6" />
            </span>
            <div>
                <h3 class="font-display font-extrabold text-onyx dark:text-white">{{ __('Ulasan Pelayanan') }}</h3>
                <p class="mt-1 text-xs text-sage dark:text-fern">{{ __('Beri penilaian layanan klinik') }}</p>
            </div>
        </a>
    </div>

    {{-- Rekam Medis Saya --}}
    <section class="rounded-[28px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] overflow-hidden shadow-sm">
        <div class="border-b border-onyx/10 dark:border-fern/20 p-4 sm:p-6 lg:p-7">
            <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider">{{ __('Riwayat Kesehatan') }}</span>
            <h2 class="mt-1 text-xl font-display font-black text-onyx dark:text-white">{{ __('Rekam Medis Saya') }}</h2>
        </div>
        <div class="divide-y divide-onyx/10 dark:divide-fern/15">
            @forelse ($records as $record)
                <article class="grid gap-2 p-5 sm:grid-cols-[180px_1fr_1.2fr] sm:items-center sm:px-7">
                    <p class="text-sm font-bold text-sage dark:text-fern">{{ $record->created_at->format('d M Y') }}</p>
                    <p class="font-extrabold text-onyx dark:text-white">{{ $record->diagnosis }}</p>
                    <p class="text-sm text-sage dark:text-fern">{{ __('Dokter') }} {{ $record->doctor?->name ?? 'Klinik Pratama UNUSA' }}</p>
                </article>
            @empty
                <div class="p-8 text-center text-sm text-sage dark:text-fern">
                    {{ __('Rekam medis kunjungan Anda akan muncul di sini setelah pemeriksaan selesai.') }}
                </div>
            @endforelse
        </div>
    </section>
</div>
@endsection
