@extends('layouts.app')

@section('title', 'Skrining Kegawatdaruratan — KLIK UNUSA')

@section('content')
<div class="min-h-screen bg-[#f4f8f7] dark:bg-slate-950" x-data="screeningForm()">
    {{-- Header minimal --}}
    <header class="border-b border-slate-100 bg-white dark:border-slate-800 dark:bg-slate-900">
        <div class="mx-auto flex max-w-3xl items-center justify-between px-5 py-4 sm:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-xl bg-[#0f8a7e] text-white"><x-icon name="heart-pulse" /></span><span><strong class="block font-extrabold text-[#073f3d] dark:text-white">KLIK UNUSA</strong><small class="text-xs text-slate-500">Skrining Kesehatan</small></span></a>
            <span class="text-sm font-bold text-slate-500">{{ auth()->user()->name }}</span>
        </div>
    </header>

    <main class="mx-auto max-w-3xl px-4 py-9 sm:px-8">
        {{-- Pengantar --}}
        <div class="text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-4 py-2 text-xs font-extrabold text-red-600 dark:bg-red-950/50"><x-icon name="alert" class="size-4" /> Skrining wajib setiap sesi</span>
            <h1 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">Skrining Kegawatdaruratan</h1>
            <p class="mx-auto mt-3 max-w-lg text-sm leading-7 text-slate-500 dark:text-slate-400">Demi keselamatan Anda, mohon jawab pertanyaan berikut sebelum menggunakan layanan klinik. Skrining ini diperlukan setiap kali Anda masuk.</p>
        </div>

        {{-- Progress --}}
        <div class="mt-8 flex items-center justify-center gap-2">
            <template x-for="(q, i) in questions" :key="i">
                <div class="flex items-center gap-2">
                    <span class="grid size-8 place-items-center rounded-full text-xs font-extrabold transition-colors" :class="answers[i] !== null ? 'bg-[#0f8a7e] text-white' : 'bg-slate-200 text-slate-500 dark:bg-slate-700'" x-text="i + 1"></span>
                    <span x-show="i < questions.length - 1" class="h-0.5 w-5 rounded bg-slate-200 dark:bg-slate-700"></span>
                </div>
            </template>
        </div>

        {{-- Pertanyaan --}}
        <form method="POST" action="{{ route('member.screening.store') }}" class="mt-8 space-y-4">
            @csrf
            <input type="hidden" name="answers" :value="JSON.stringify(answers)">

            <template x-for="(question, index) in questions" :key="index">
                <div class="soft-card p-5 transition sm:p-6" :class="answers[index] !== null ? 'ring-2 ring-[#0f8a7e]/20' : ''">
                    <p class="font-bold leading-7" x-text="`${index + 1}. ${question}`"></p>
                    <div class="mt-4 flex gap-2">
                        <button type="button" @click="answers[index] = 'yes'" :class="answers[index] === 'yes' ? 'border-red-600 bg-red-50 text-red-700 dark:bg-red-950/50 dark:text-red-300 ring-2 ring-red-600/20' : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800'" class="flex items-center gap-2 rounded-xl border px-5 py-3 text-sm font-bold transition">
                            <x-icon name="alert" class="size-4" /> Ya
                        </button>
                        <button type="button" @click="answers[index] = 'no'" :class="answers[index] === 'no' ? 'border-[#0f8a7e] bg-teal-50 text-[#0f8a7e] dark:bg-teal-950/40 ring-2 ring-[#0f8a7e]/20' : 'border-slate-200 dark:border-slate-700 hover:bg-slate-50 dark:hover:bg-slate-800'" class="flex items-center gap-2 rounded-xl border px-5 py-3 text-sm font-bold transition">
                            <x-icon name="circle-check" class="size-4" /> Tidak
                        </button>
                    </div>
                </div>
            </template>

            {{-- Hasil --}}
            <div x-show="isComplete" x-cloak x-transition class="mt-5 rounded-[1.75rem] p-6 sm:p-8" :class="isEmergency ? 'bg-red-50 text-red-900 dark:bg-red-950/60 dark:text-red-100' : 'bg-emerald-50 text-emerald-900 dark:bg-emerald-950/60 dark:text-emerald-100'">
                <div class="flex items-start gap-4">
                    <span class="grid size-12 shrink-0 place-items-center rounded-2xl" :class="isEmergency ? 'bg-red-100 text-red-600 dark:bg-red-900' : 'bg-emerald-100 text-emerald-600 dark:bg-emerald-900'">
                        <x-icon name="alert" x-show="isEmergency" class="size-6" />
                        <x-icon name="circle-check" x-show="!isEmergency" class="size-6" />
                    </span>
                    <div>
                        <h3 class="text-xl font-extrabold" x-text="isEmergency ? 'Segera cari pertolongan darurat!' : 'Anda dapat melanjutkan ke layanan klinik'"></h3>
                        <p class="mt-2 text-sm leading-7" x-text="isEmergency ? 'Berdasarkan jawaban Anda, terdapat indikasi kondisi darurat. Segera menuju IGD terdekat atau hubungi 119.' : 'Berdasarkan jawaban Anda, tidak ditemukan indikasi kegawatdaruratan. Anda dapat melanjutkan untuk mengakses layanan klinik.'"></p>
                    </div>
                </div>
                <div class="mt-5 flex flex-wrap gap-3" x-show="isEmergency">
                    <a href="tel:119" class="inline-flex items-center gap-2 rounded-xl bg-red-600 px-5 py-3 font-extrabold text-white"><x-icon name="phone" class="size-4" /> Telepon 119</a>
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex flex-col gap-3 pt-3 sm:flex-row">
                <button type="submit" :disabled="!isComplete" :class="!isComplete ? 'opacity-50 cursor-not-allowed' : ''" class="w-full rounded-2xl bg-[#0f8a7e] px-7 py-4 font-extrabold text-white shadow-lg shadow-[#0f8a7e]/20 transition hover:-translate-y-0.5 hover:bg-[#0c756b] sm:w-auto">
                    <span x-show="isEmergency">Simpan hasil & lanjutkan</span>
                    <span x-show="!isEmergency">Lanjutkan ke dashboard</span>
                </button>
                <button type="button" @click="answers = questions.map(() => null)" class="rounded-2xl border border-slate-200 px-5 py-4 text-sm font-bold dark:border-slate-700">Ulangi skrining</button>
            </div>
        </form>

        <p class="mt-7 rounded-xl bg-slate-50 p-4 text-center text-xs leading-5 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
            <x-icon name="info" class="mb-0.5 inline size-3.5" /> Skrining ini bersifat asesmen awal dan bukan diagnosis. Hasil disimpan untuk rekap analisis dokter klinik.
        </p>
    </main>
</div>

@push('head')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('screeningForm', () => ({
            questions: @js([
                __('Apakah Anda mengalami sesak napas berat atau sulit bernapas?'),
                __('Apakah ada nyeri dada hebat atau terasa seperti tertindih?'),
                __('Apakah terjadi kelemahan mendadak, wajah mencong, atau bicara pelo?'),
                __('Apakah terjadi perdarahan berat, pingsan, atau penurunan kesadaran?'),
            ]),
            answers: [null, null, null, null],
            get isComplete() {
                return this.answers.every(a => a !== null);
            },
            get isEmergency() {
                return this.answers.some(a => a === 'yes');
            },
        }));
    });
</script>
@endpush
@endsection
