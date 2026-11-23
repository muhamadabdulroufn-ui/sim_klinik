@extends('layouts.app')

@section('title', 'Ulasan Pelayanan — KLIK UNUSA')

@section('content')
<header class="border-b border-slate-100 bg-white dark:border-slate-800 dark:bg-slate-900"><div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8"><a href="{{ route('home') }}" class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-xl bg-[#0f8a7e] text-white"><x-icon name="heart-pulse" /></span><span><strong class="block font-extrabold text-[#073f3d] dark:text-white">KLIK UNUSA</strong><small class="text-xs text-slate-500">Ulasan Pelayanan</small></span></a><div class="flex items-center gap-3"><span class="hidden text-sm font-bold sm:block">{{ auth()->user()->name }}</span><a href="{{ route('member.dashboard') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold dark:border-slate-700">Kembali</a></div></div></header>

<main class="mx-auto max-w-4xl px-4 py-9 sm:px-8" x-data="{ rating: 0, hoverRating: 0 }">
    {{-- Hero --}}
    <div class="rounded-[1.75rem] bg-gradient-to-r from-[#0f8a7e] to-[#073f3d] p-7 text-white sm:p-9">
        <div class="flex items-center gap-3"><span class="grid size-12 place-items-center rounded-2xl bg-white/10"><x-icon name="heart-pulse" class="size-6 text-teal-200" /></span><div><p class="text-sm font-bold text-teal-100">Umpan balik</p><h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Ulasan Pelayanan Klinik</h1></div></div>
        <p class="mt-4 max-w-xl text-sm leading-7 text-white/75">Bantu kami meningkatkan kualitas layanan dengan memberikan penilaian dan masukan Anda.</p>
    </div>

    {{-- Form ulasan --}}
    <form method="POST" action="{{ route('member.reviews.store') }}" class="mt-7 space-y-5">
        @csrf
        {{-- Rating bintang --}}
        <section class="soft-card p-5 sm:p-7">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-5 dark:border-slate-800">
                <span class="grid size-10 place-items-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950"><x-icon name="activity" /></span>
                <div><h2 class="font-extrabold">Penilaian Keseluruhan</h2><p class="text-xs text-slate-500">Seberapa puas Anda dengan pelayanan klinik?</p></div>
            </div>
            <div class="mt-5">
                <input type="hidden" name="rating" :value="rating">
                <div class="flex items-center gap-1">
                    <template x-for="star in [1,2,3,4,5]" :key="star">
                        <button type="button" @click="rating = star" @mouseenter="hoverRating = star" @mouseleave="hoverRating = 0" class="rounded-lg p-1 transition hover:scale-110" :class="star <= (hoverRating || rating) ? 'text-amber-400' : 'text-slate-300 dark:text-slate-600'">
                            <svg class="size-9 fill-current" viewBox="0 0 24 24"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.9-6.2-3.3L5.8 21l1.2-6.9-5-4.9 6.9-1z"/></svg>
                        </button>
                    </template>
                    <span class="ml-3 text-sm font-bold" x-text="['', 'Sangat Buruk', 'Buruk', 'Cukup', 'Baik', 'Sangat Baik'][rating] || ''" :class="rating >= 4 ? 'text-[#0f8a7e]' : rating >= 3 ? 'text-amber-600' : rating >= 1 ? 'text-red-600' : 'text-slate-400'"></span>
                </div>
                @error('rating')<small class="form-error">{{ $message }}</small>@enderror
            </div>
        </section>

        {{-- Rating detail --}}
        <section class="soft-card p-5 sm:p-7">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-5 dark:border-slate-800">
                <span class="grid size-10 place-items-center rounded-xl bg-teal-50 text-[#0f8a7e] dark:bg-teal-950"><x-icon name="clipboard-heart" /></span>
                <div><h2 class="font-extrabold">Penilaian Detail (opsional)</h2><p class="text-xs text-slate-500">Berikan penilaian lebih spesifik</p></div>
            </div>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <label class="block"><span class="form-label">Keramahan staf</span>
                    <select name="staff_friendliness" class="form-input"><option value="">Pilih</option><option value="5" @selected(old('staff_friendliness') == '5')>Sangat Baik</option><option value="4" @selected(old('staff_friendliness') == '4')>Baik</option><option value="3" @selected(old('staff_friendliness') == '3')>Cukup</option><option value="2" @selected(old('staff_friendliness') == '2')>Kurang</option><option value="1" @selected(old('staff_friendliness') == '1')>Sangat Kurang</option></select>
                </label>
                <label class="block"><span class="form-label">Kebersihan fasilitas</span>
                    <select name="cleanliness" class="form-input"><option value="">Pilih</option><option value="5" @selected(old('cleanliness') == '5')>Sangat Baik</option><option value="4" @selected(old('cleanliness') == '4')>Baik</option><option value="3" @selected(old('cleanliness') == '3')>Cukup</option><option value="2" @selected(old('cleanliness') == '2')>Kurang</option><option value="1" @selected(old('cleanliness') == '1')>Sangat Kurang</option></select>
                </label>
                <label class="block"><span class="form-label">Waktu tunggu</span>
                    <select name="wait_time" class="form-input"><option value="">Pilih</option><option value="5" @selected(old('wait_time') == '5')>Sangat Cepat</option><option value="4" @selected(old('wait_time') == '4')>Cepat</option><option value="3" @selected(old('wait_time') == '3')>Cukup</option><option value="2" @selected(old('wait_time') == '2')>Lama</option><option value="1" @selected(old('wait_time') == '1')>Sangat Lama</option></select>
                </label>
                <label class="block"><span class="form-label">Kualitas penanganan dokter</span>
                    <select name="doctor_quality" class="form-input"><option value="">Pilih</option><option value="5" @selected(old('doctor_quality') == '5')>Sangat Baik</option><option value="4" @selected(old('doctor_quality') == '4')>Baik</option><option value="3" @selected(old('doctor_quality') == '3')>Cukup</option><option value="2" @selected(old('doctor_quality') == '2')>Kurang</option><option value="1" @selected(old('doctor_quality') == '1')>Sangat Kurang</option></select>
                </label>
            </div>
        </section>

        {{-- Komentar --}}
        <section class="soft-card p-5 sm:p-7">
            <div class="flex items-center gap-3 border-b border-slate-100 pb-5 dark:border-slate-800">
                <span class="grid size-10 place-items-center rounded-xl bg-blue-50 text-blue-600 dark:bg-blue-950"><x-icon name="message-circle" /></span>
                <div><h2 class="font-extrabold">Komentar Anda</h2><p class="text-xs text-slate-500">Ceritakan pengalaman Anda</p></div>
            </div>
            <div class="mt-5">
                <label class="block"><span class="form-label">Komentar (opsional)</span><textarea name="comment" rows="4" maxlength="2000" class="form-input" placeholder="Tulis pengalaman atau saran Anda...">{{ old('comment') }}</textarea>@error('comment')<small class="form-error">{{ $message }}</small>@enderror</label>
            </div>
        </section>

        <div class="flex gap-3">
            <button :disabled="rating === 0" :class="rating === 0 ? 'opacity-50 cursor-not-allowed' : ''" class="rounded-2xl bg-[#0f8a7e] px-7 py-4 font-extrabold text-white shadow-lg shadow-[#0f8a7e]/20 transition hover:-translate-y-0.5 hover:bg-[#0c756b]">Kirim ulasan</button>
            <a href="{{ route('member.dashboard') }}" class="rounded-2xl border border-slate-200 px-6 py-4 font-bold dark:border-slate-700">Batal</a>
        </div>
    </form>

    {{-- Ulasan sebelumnya --}}
    @if (isset($reviews) && $reviews->count())
        <section class="mt-10">
            <h2 class="text-xl font-extrabold">Ulasan Anda Sebelumnya</h2>
            <div class="mt-4 space-y-4">
                @foreach ($reviews as $review)
                    <article class="soft-card p-5 sm:p-6">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <svg class="size-5 {{ $i <= $review->rating ? 'text-amber-400' : 'text-slate-200 dark:text-slate-700' }} fill-current" viewBox="0 0 24 24"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.9-6.2-3.3L5.8 21l1.2-6.9-5-4.9 6.9-1z"/></svg>
                                @endfor
                            </div>
                            <span class="text-xs text-slate-500">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        @if ($review->comment)
                            <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300">{{ $review->comment }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</main>
@endsection
