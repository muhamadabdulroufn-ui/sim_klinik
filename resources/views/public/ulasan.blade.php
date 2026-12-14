@extends('layouts.public')

@section('title', __('Ulasan'))

@section('content')
<section id="ulasan" class="pt-32 pb-20 sm:pt-36 sm:pb-24">
    <div class="max-w-[1240px] mx-auto px-4 space-y-10">
        {{-- Header --}}
        <div class="text-center max-w-2xl mx-auto">
            <h1 class="text-4xl sm:text-5xl font-display font-black tracking-tight text-onyx dark:text-white">
                {{ __('Ulasan') }} <span class="text-verdant dark:text-sprout">{{ __('Klinik Pratama UNUSA') }}</span>
            </h1>
            <p class="mt-3 text-sm sm:text-base text-onyx/75 dark:text-fern">
                {{ __('Penilaian dan pengalaman nyata dari pasien yang telah berkunjung ke Klinik Pratama UNUSA.') }}
            </p>
        </div>

        {{-- Ringkasan Rating --}}
        <div class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr_1fr]">
            {{-- Skor Rata-Rata --}}
            <div class="rounded-[28px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-6 sm:p-7 shadow-sm flex flex-col items-center justify-center text-center">
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-sage dark:text-fern">{{ __('Rating Rata-Rata') }}</span>
                <p class="mt-2 text-6xl font-display font-black text-onyx dark:text-white leading-none">
                    {{ number_format($averageRating, 1) }}
                </p>
                <div class="mt-3 flex items-center gap-1">
                    @for ($i = 1; $i <= 5; $i++)
                        <svg class="size-5 {{ $i <= round($averageRating) ? 'text-amber-400' : 'text-onyx/15 dark:text-fern/25' }} fill-current" viewBox="0 0 24 24">
                            <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.9-6.2-3.3L5.8 21l1.2-6.9-5-4.9 6.9-1z"/>
                        </svg>
                    @endfor
                </div>
                <p class="mt-2 text-xs font-semibold text-sage dark:text-fern">
                    {{ __('Berdasarkan') }} <strong class="text-onyx dark:text-white">{{ $totalReviews }}</strong> {{ __('ulasan pasien') }}
                </p>
            </div>

            {{-- Distribusi Bintang --}}
            <div class="rounded-[28px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-6 sm:p-7 shadow-sm flex flex-col justify-center space-y-2.5">
                @foreach ($breakdown as $star => $info)
                    <div class="flex items-center gap-3 text-xs">
                        <span class="w-10 font-bold text-onyx dark:text-white inline-flex items-center gap-1 shrink-0">
                            {{ $star }}
                            <svg class="size-3.5 text-amber-400 fill-current" viewBox="0 0 24 24"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.9-6.2-3.3L5.8 21l1.2-6.9-5-4.9 6.9-1z"/></svg>
                        </span>
                        <div class="flex-1 h-2.5 rounded-full bg-bone dark:bg-forest overflow-hidden">
                            <div class="h-full rounded-full bg-sprout" style="width: {{ $info['percent'] }}%"></div>
                        </div>
                        <span class="w-10 text-right font-mono font-bold text-sage dark:text-fern shrink-0">{{ $info['count'] }}</span>
                    </div>
                @endforeach
            </div>

            {{-- Rata-Rata Penilaian Detail --}}
            <div class="rounded-[28px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-6 sm:p-7 shadow-sm flex flex-col justify-center space-y-3">
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-verdant dark:text-sprout">{{ __('Detail Penilaian') }}</span>
                @foreach ($criteria as $item)
                    <div class="flex items-center justify-between gap-3 text-xs">
                        <span class="font-semibold text-onyx/85 dark:text-bone">{{ __($item['label']) }}</span>
                        <span class="inline-flex items-center gap-1 rounded-full bg-sproutWash dark:bg-moss px-2.5 py-0.5 font-mono font-extrabold text-verdant dark:text-sprout">
                            {{ $item['avg'] > 0 ? number_format($item['avg'], 1) : '—' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Daftar Ulasan Pasien --}}
        @if ($reviews->count())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($reviews as $review)
                    @php
                        $reviewerName = $review->patient?->name ?? __('Pasien');
                        $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($reviewerName, 0, 1));
                    @endphp
                    <article class="rounded-[24px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-6 shadow-sm flex flex-col justify-between gap-4">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-0.5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="size-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-onyx/15 dark:text-fern/25' }} fill-current" viewBox="0 0 24 24">
                                            <path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.9-6.2-3.3L5.8 21l1.2-6.9-5-4.9 6.9-1z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <span class="text-[11px] font-medium text-sage dark:text-fern">{{ $review->created_at->translatedFormat('d M Y') }}</span>
                            </div>

                            @if ($review->comment)
                                <p class="text-sm leading-relaxed text-onyx/85 dark:text-bone">
                                    “{{ $review->comment }}”
                                </p>
                            @else
                                <p class="text-xs italic text-sage dark:text-fern">
                                    {{ __('Pasien memberikan penilaian bintang tanpa komentar tambahan.') }}
                                </p>
                            @endif
                        </div>

                        <div class="flex items-center gap-3 border-t border-onyx/10 dark:border-fern/15 pt-3.5">
                            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-sprout text-forest text-xs font-black">
                                {{ $initials }}
                            </span>
                            <div class="min-w-0">
                                <strong class="block text-xs font-extrabold text-onyx dark:text-white truncate">{{ $reviewerName }}</strong>
                                <span class="block text-[10px] font-semibold text-verdant dark:text-sprout">{{ __('Pasien Terverifikasi') }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($reviews->hasPages())
                <div class="flex justify-center pt-2">
                    {{ $reviews->links() }}
                </div>
            @endif
        @else
            <div class="rounded-[28px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-12 text-center shadow-sm">
                <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-sproutWash dark:bg-moss text-verdant dark:text-sprout">
                    <x-icon name="star" class="size-7" />
                </span>
                <h2 class="mt-4 text-lg font-display font-black text-onyx dark:text-white">{{ __('Belum ada ulasan pasien') }}</h2>
                <p class="mt-1 text-sm text-sage dark:text-fern">{{ __('Jadilah yang pertama membagikan pengalaman pelayanan di Klinik Pratama UNUSA.') }}</p>
            </div>
        @endif
    </div>
</section>
@endsection
