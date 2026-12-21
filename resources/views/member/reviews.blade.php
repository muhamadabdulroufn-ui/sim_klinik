@extends('layouts.patient')

@section('title', __('Ulasan Pelayanan'))

@section('content')
<div class="space-y-6" x-data="{ rating: 0, hoverRating: 0 }">
    {{-- Header --}}
    <div class="pb-1">
        <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider block mb-1">
            {{ __('Umpan Balik Pasien') }}
        </span>
        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-display font-black tracking-tight text-onyx dark:text-white">
            {{ __('Ulasan') }} <span class="text-verdant dark:text-sprout">{{ __('Pelayanan Klinik') }}</span>
        </h1>
    </div>

    {{-- Form Ulasan (Grid 2 Kolom agar minim scroll) --}}
    <form method="POST" action="{{ route('member.reviews.store') }}" class="space-y-5">
        @csrf

        <div class="grid gap-5 lg:grid-cols-2">
            {{-- Kolom Kiri: Rating Bintang + Komentar --}}
            <div class="flex flex-col gap-5">
                {{-- Rating Bintang --}}
                <section class="rounded-[24px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-5 sm:p-6 shadow-sm">
                    <div class="flex items-center gap-3 border-b border-onyx/10 dark:border-fern/20 pb-3.5">
                        <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-sproutWash dark:bg-moss text-verdant dark:text-sprout">
                            <x-icon name="star" class="size-4.5" />
                        </span>
                        <div>
                            <h2 class="text-sm font-display font-extrabold text-onyx dark:text-white">{{ __('Penilaian Keseluruhan') }}</h2>
                            <p class="text-[11px] text-sage dark:text-fern">{{ __('Seberapa puas Anda dengan pelayanan klinik?') }}</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <input type="hidden" name="rating" :value="rating">
                        <div class="flex items-center gap-1">
                            <template x-for="star in [1,2,3,4,5]" :key="star">
                                <button type="button" @click="rating = star" @mouseenter="hoverRating = star" @mouseleave="hoverRating = 0" class="rounded-lg p-1 transition hover:scale-110 cursor-pointer" :class="star <= (hoverRating || rating) ? 'text-amber-400' : 'text-onyx/20 dark:text-fern/30'">
                                    <svg class="size-8 fill-current" viewBox="0 0 24 24"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.9-6.2-3.3L5.8 21l1.2-6.9-5-4.9 6.9-1z"/></svg>
                                </button>
                            </template>
                            <span class="ml-3 text-sm font-bold" x-text="['', @js(__('Sangat Buruk')), @js(__('Buruk')), @js(__('Cukup')), @js(__('Baik')), @js(__('Sangat Baik'))][rating] || ''" :class="rating >= 4 ? 'text-verdant dark:text-sprout' : rating >= 3 ? 'text-amber-600 dark:text-amber-300' : rating >= 1 ? 'text-rose-600 dark:text-rose-300' : 'text-sage'"></span>
                        </div>
                        @error('rating')<small class="form-error">{{ $message }}</small>@enderror
                    </div>
                </section>

                {{-- Komentar --}}
                <section class="flex-1 rounded-[24px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-5 sm:p-6 shadow-sm">
                    <div class="flex items-center gap-3 border-b border-onyx/10 dark:border-fern/20 pb-3.5">
                        <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-sproutWash dark:bg-moss text-verdant dark:text-sprout">
                            <x-icon name="message-circle" class="size-4.5" />
                        </span>
                        <div>
                            <h2 class="text-sm font-display font-extrabold text-onyx dark:text-white">{{ __('Komentar Anda') }}</h2>
                            <p class="text-[11px] text-sage dark:text-fern">{{ __('Ceritakan pengalaman Anda') }}</p>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="block">
                            <textarea name="comment" rows="3" maxlength="2000" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none" placeholder="{{ __('Tulis pengalaman atau saran Anda...') }}">{{ old('comment') }}</textarea>
                            @error('comment')<small class="form-error">{{ $message }}</small>@enderror
                        </label>
                    </div>
                </section>
            </div>

            {{-- Kolom Kanan: Penilaian Detail --}}
            <section class="rounded-[24px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-5 sm:p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-3 border-b border-onyx/10 dark:border-fern/20 pb-3.5">
                        <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-sproutWash dark:bg-moss text-verdant dark:text-sprout">
                            <x-icon name="clipboard-heart" class="size-4.5" />
                        </span>
                        <div>
                            <h2 class="text-sm font-display font-extrabold text-onyx dark:text-white">{{ __('Penilaian Detail (opsional)') }}</h2>
                            <p class="text-[11px] text-sage dark:text-fern">{{ __('Berikan penilaian lebih spesifik') }}</p>
                        </div>
                    </div>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <label class="block">
                            <span class="block text-xs font-bold text-onyx dark:text-fern mb-1.5">{{ __('Keramahan staf') }}</span>
                            <select name="staff_friendliness" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-3.5 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none">
                                <option value="">{{ __('Pilih') }}</option>
                                <option value="5" @selected(old('staff_friendliness') == '5')>{{ __('Sangat Baik') }}</option>
                                <option value="4" @selected(old('staff_friendliness') == '4')>{{ __('Baik') }}</option>
                                <option value="3" @selected(old('staff_friendliness') == '3')>{{ __('Cukup') }}</option>
                                <option value="2" @selected(old('staff_friendliness') == '2')>{{ __('Kurang') }}</option>
                                <option value="1" @selected(old('staff_friendliness') == '1')>{{ __('Sangat Kurang') }}</option>
                            </select>
                        </label>
                        <label class="block">
                            <span class="block text-xs font-bold text-onyx dark:text-fern mb-1.5">{{ __('Kebersihan fasilitas') }}</span>
                            <select name="cleanliness" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-3.5 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none">
                                <option value="">{{ __('Pilih') }}</option>
                                <option value="5" @selected(old('cleanliness') == '5')>{{ __('Sangat Baik') }}</option>
                                <option value="4" @selected(old('cleanliness') == '4')>{{ __('Baik') }}</option>
                                <option value="3" @selected(old('cleanliness') == '3')>{{ __('Cukup') }}</option>
                                <option value="2" @selected(old('cleanliness') == '2')>{{ __('Kurang') }}</option>
                                <option value="1" @selected(old('cleanliness') == '1')>{{ __('Sangat Kurang') }}</option>
                            </select>
                        </label>
                        <label class="block">
                            <span class="block text-xs font-bold text-onyx dark:text-fern mb-1.5">{{ __('Waktu tunggu') }}</span>
                            <select name="wait_time" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-3.5 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none">
                                <option value="">{{ __('Pilih') }}</option>
                                <option value="5" @selected(old('wait_time') == '5')>{{ __('Sangat Cepat') }}</option>
                                <option value="4" @selected(old('wait_time') == '4')>{{ __('Cepat') }}</option>
                                <option value="3" @selected(old('wait_time') == '3')>{{ __('Cukup') }}</option>
                                <option value="2" @selected(old('wait_time') == '2')>{{ __('Lama') }}</option>
                                <option value="1" @selected(old('wait_time') == '1')>{{ __('Sangat Lama') }}</option>
                            </select>
                        </label>
                        <label class="block">
                            <span class="block text-xs font-bold text-onyx dark:text-fern mb-1.5">{{ __('Kualitas penanganan dokter') }}</span>
                            <select name="doctor_quality" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-3.5 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none">
                                <option value="">{{ __('Pilih') }}</option>
                                <option value="5" @selected(old('doctor_quality') == '5')>{{ __('Sangat Baik') }}</option>
                                <option value="4" @selected(old('doctor_quality') == '4')>{{ __('Baik') }}</option>
                                <option value="3" @selected(old('doctor_quality') == '3')>{{ __('Cukup') }}</option>
                                <option value="2" @selected(old('doctor_quality') == '2')>{{ __('Kurang') }}</option>
                                <option value="1" @selected(old('doctor_quality') == '1')>{{ __('Sangat Kurang') }}</option>
                            </select>
                        </label>
                    </div>
                </div>

                <div class="mt-5 flex items-center justify-end gap-3 border-t border-onyx/10 dark:border-fern/20 pt-4">
                    <a href="{{ route('member.dashboard') }}" class="rounded-xl border border-onyx/15 dark:border-fern/25 px-5 py-2.5 text-xs font-bold text-onyx dark:text-bone hover:border-sprout transition">
                        {{ __('Batal') }}
                    </a>
                    <button :disabled="rating === 0" :class="rating === 0 ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'" class="rounded-xl bg-sprout hover:bg-sprout/90 px-6 py-2.5 text-xs font-extrabold text-forest shadow-md transition">
                        {{ __('Kirim Ulasan') }}
                    </button>
                </div>
            </section>
        </div>
    </form>

    {{-- Ulasan Sebelumnya (Grid Kompak) --}}
    @if (isset($reviews) && $reviews->count())
        <section class="pt-2 space-y-3">
            <h2 class="text-lg font-display font-black text-onyx dark:text-white">{{ __('Ulasan Anda Sebelumnya') }}</h2>
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($reviews as $review)
                    <article class="rounded-[20px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-4 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-0.5">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="size-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-onyx/15 dark:text-fern/20' }} fill-current" viewBox="0 0 24 24"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.9-6.2-3.3L5.8 21l1.2-6.9-5-4.9 6.9-1z"/></svg>
                                @endfor
                            </div>
                            <span class="text-[11px] text-sage dark:text-fern">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        @if ($review->comment)
                            <p class="mt-2.5 text-xs leading-5 text-onyx/85 dark:text-bone line-clamp-3">{{ $review->comment }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
