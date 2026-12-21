@extends('layouts.dashboard')

@section('title', 'Laporan Konsultasi')
@section('description', 'Pantau status konsultasi dan hubungi pasien langsung via WhatsApp')

@section('content')
<div x-data="{ dateFrom: @js($dateFrom ?? ''), dateTo: @js($dateTo ?? '') }">
    {{-- Header --}}
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-bold text-[#0f8a7e]">Laporan dokter</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight">Laporan Konsultasi Pasien</h2>
            <p class="mt-1 text-sm text-slate-500">Kelola status sesi konsultasi pasien dan hubungi langsung melalui WhatsApp.</p>
        </div>
    </div>

    {{-- Filter Tanggal & Export PDF --}}
    <form method="GET" action="{{ route('doctor.reports.index') }}" class="mt-6 soft-card p-5 sm:p-7">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end">
            <label class="block flex-1">
                <span class="form-label">Dari tanggal</span>
                <input type="date" name="from" x-model="dateFrom" class="form-input min-h-[44px]">
            </label>
            <label class="block flex-1">
                <span class="form-label">Sampai tanggal</span>
                <input type="date" name="to" x-model="dateTo" class="form-input min-h-[44px]">
            </label>
            <div class="flex flex-wrap gap-2">
                <button type="submit" class="inline-flex min-h-[44px] flex-1 sm:flex-none items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-extrabold text-white transition hover:bg-slate-800 dark:bg-slate-700 dark:hover:bg-slate-600 cursor-pointer">
                    Filter Tanggal
                </button>
                @if ($dateFrom || $dateTo)
                    <a href="{{ route('doctor.reports.index') }}" class="inline-flex min-h-[44px] items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                        Reset
                    </a>
                @endif
            </div>
            <a :href="`{{ url('/dokter/laporan/export') }}?from=${dateFrom}&to=${dateTo}`" class="inline-flex min-h-[44px] w-full lg:w-auto items-center justify-center gap-2 rounded-xl bg-[#0f8a7e] px-5 py-3 text-sm font-extrabold text-white hover:bg-[#0c756b]">
                <x-icon name="arrow-up-right" class="size-4" /> Ekspor PDF
            </a>
        </div>
    </form>

    {{-- Summary cards --}}
    <div class="mt-5 grid gap-4 sm:grid-cols-3">
        <article class="soft-card p-5">
            <p class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Total Konsultasi</p>
            <p class="mt-2 text-3xl font-black text-slate-900 dark:text-white">{{ $consultationCount ?? 0 }}</p>
        </article>
        <article class="soft-card p-5">
            <p class="text-xs font-extrabold uppercase tracking-wider text-amber-600 dark:text-amber-400">Masih Konsultasi</p>
            <p class="mt-2 text-3xl font-black text-amber-600 dark:text-amber-400">{{ $ongoingCount ?? 0 }}</p>
        </article>
        <article class="soft-card p-5">
            <p class="text-xs font-extrabold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Sesi Konsultasi Selesai</p>
            <p class="mt-2 text-3xl font-black text-emerald-600 dark:text-emerald-400">{{ $completedCount ?? 0 }}</p>
        </article>
    </div>

    {{-- Consultations report --}}
    <section class="mt-5 soft-card overflow-hidden">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">
            <div>
                <h3 class="font-extrabold">Daftar Konsultasi Pasien</h3>
                <p class="mt-1 text-xs text-slate-500">Status sesi konsultasi dan tautan langsung WhatsApp pasien</p>
            </div>
            <span class="shrink-0 rounded-full bg-teal-50 px-3 py-1.5 text-xs font-extrabold text-[#0f8a7e] dark:bg-teal-950">{{ $consultationCount ?? 0 }} data</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[740px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900">
                    <tr>
                        <th class="px-5 py-4">Nama Pasien</th>
                        <th class="px-5 py-4">Keluhan &amp; Waktu</th>
                        <th class="px-5 py-4">Status Konsultasi</th>
                        <th class="px-5 py-4">WhatsApp Pasien</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($consultations ?? [] as $consultation)
                        @php
                            $isCompleted = $consultation->status === \App\Models\Consultation::STATUS_COMPLETED;
                            $waLink = $consultation->patientWhatsappUrl();
                        @endphp
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-900 dark:text-white">{{ $consultation->patient?->name ?? 'Pasien Anonim' }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $consultation->patient?->phone ?? 'No. HP belum diisi' }}</p>
                            </td>
                            <td class="max-w-[260px] px-5 py-4">
                                <p class="text-xs font-semibold text-slate-500">{{ $consultation->created_at->format('d M Y, H:i') }}</p>
                                <p class="mt-1 text-sm text-slate-700 dark:text-slate-200 line-clamp-2">{{ $consultation->complaint }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($isCompleted)
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-extrabold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">Sesi Konsultasi Selesai</span>
                                    @else
                                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-extrabold text-amber-700 dark:bg-amber-950 dark:text-amber-300">Masih Konsultasi</span>
                                    @endif

                                    <form method="POST" action="{{ route('doctor.reports.consultation.status', $consultation) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $isCompleted ? \App\Models\Consultation::STATUS_ONGOING : \App\Models\Consultation::STATUS_COMPLETED }}">
                                        <button type="submit" class="inline-flex min-h-[44px] sm:min-h-[36px] items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 cursor-pointer">
                                            {{ $isCompleted ? 'Buka Lagi' : 'Tandai Selesai' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                @if ($waLink)
                                    <a href="{{ $waLink }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex min-h-[44px] items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-extrabold text-white shadow-sm transition hover:bg-emerald-700">
                                        <x-icon name="message-circle" class="size-4" />
                                        <span>Chat WhatsApp</span>
                                    </a>
                                @else
                                    <span class="inline-flex items-center rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                        Nomor WA tidak tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-slate-500">Belum ada data konsultasi pasien pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Info disclaimer --}}
    <div class="mt-5 rounded-xl bg-slate-50 p-4 text-xs leading-5 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
        <x-icon name="info" class="mb-0.5 inline size-3.5" /> Data yang diekspor bersifat rahasia medis. Pastikan file disimpan sesuai ketentuan perlindungan data pasien yang berlaku.
    </div>
</div>
@endsection
