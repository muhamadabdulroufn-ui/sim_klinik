@extends('layouts.patient')

@section('title', __('Tambah Skrining'))

@section('content')
<div class="mx-auto max-w-4xl space-y-8">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-2">
        <div>
            <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider block mb-1">
                {{ __('Skrining Keluhan Pasien') }}
            </span>
            <h1 class="text-3xl sm:text-4xl font-display font-black tracking-tight text-onyx dark:text-white">
                {{ __('Formulir') }} <span class="text-verdant dark:text-sprout">{{ __('Skrining Pasien') }}</span>
            </h1>
            <p class="mt-2 text-sm text-onyx/75 dark:text-fern">
                {{ __('Sampaikan keluhan Anda. Data identitas terisi otomatis dari profil dan dapat langsung dikirim ke WhatsApp klinik.') }}
            </p>
        </div>
    </div>

    <section class="rounded-[28px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-6 sm:p-8 shadow-sm">
        @include('member.partials.screening-form', ['isModal' => false])
    </section>
</div>
@endsection
