@extends('layouts.dashboard')

@section('title', 'Laporan Konsultasi')
@section('description', 'Pantau waktu balas dokter, status konsultasi, dan jumlah pasien skrining')

@section('content')
<div x-data="{ dateFrom: @js($dateFrom ?? ''), dateTo: @js($dateTo ?? '') }">
    {{-- Header --}}
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-bold text-[#0f8a7e]">Laporan dokter</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight">Laporan Konsultasi &amp; Skrining Pasien</h2>
            <p class="mt-1 text-sm text-slate-500">Pantau durasi waktu balas dokter terhadap chat konsultasi pasien serta jumlah pasien skrining.</p>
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
    <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <article class="soft-card p-5">
            <p class="text-xs font-extrabold uppercase tracking-wider text-slate-400">Total Konsultasi</p>
            <p class="mt-2 text-3xl font-black text-slate-900 dark:text-white">{{ $consultationCount ?? 0 }}</p>
            <p class="mt-1 text-xs text-slate-500">Chat masuk</p>
        </article>
        <article class="soft-card p-5">
            <p class="text-xs font-extrabold uppercase tracking-wider text-amber-600 dark:text-amber-400">Masih Konsultasi</p>
            <p class="mt-2 text-3xl font-black text-amber-600 dark:text-amber-400">{{ $ongoingCount ?? 0 }}</p>
            <p class="mt-1 text-xs text-slate-500">Sesi berjalan</p>
        </article>
        <article class="soft-card p-5">
            <p class="text-xs font-extrabold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">Konsultasi Selesai</p>
            <p class="mt-2 text-3xl font-black text-emerald-600 dark:text-emerald-400">{{ $completedCount ?? 0 }}</p>
            <p class="mt-1 text-xs text-slate-500">Sesi ditutup</p>
        </article>
        <article class="soft-card p-5">
            <p class="text-xs font-extrabold uppercase tracking-wider text-[#0f8a7e]">Rata-rata Waktu Balas</p>
            <p class="mt-2 text-2xl font-black text-[#0f8a7e]">{{ $averageResponseDuration ?? '-' }}</p>
            <p class="mt-1 text-xs text-slate-500">Dari {{ $repliedCount ?? 0 }} chat dibalas</p>
        </article>
        <article class="soft-card p-5">
            <p class="text-xs font-extrabold uppercase tracking-wider text-indigo-600 dark:text-indigo-400">Jumlah Pasien Skrining</p>
            <p class="mt-2 text-3xl font-black text-indigo-600 dark:text-indigo-400">{{ $screeningCount ?? 0 }}</p>
            <p class="mt-1 text-xs text-slate-500">
                <a href="{{ route('doctor.screenings.index') }}" class="font-semibold text-indigo-600 hover:underline dark:text-indigo-400">
                    Menunggu: {{ $screeningWaitingCount ?? 0 }} &bull; Selesai: {{ $screeningCompletedCount ?? 0 }}
                </a>
            </p>
        </article>
    </div>

    {{-- Consultations report --}}
    <section class="mt-5 soft-card overflow-hidden">
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">
            <div>
                <h3 class="font-extrabold">Daftar Konsultasi Pasien</h3>
                <p class="mt-1 text-xs text-slate-500">Durasi dihitung sejak pasien mengirim chat konsultasi hingga dokter membalas</p>
            </div>
            <span class="shrink-0 rounded-full bg-teal-50 px-3 py-1.5 text-xs font-extrabold text-[#0f8a7e] dark:bg-teal-950">{{ $consultationCount ?? 0 }} data</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900">
                    <tr>
                        <th class="px-5 py-4">Nama Pasien</th>
                        <th class="px-5 py-4">Keluhan &amp; Waktu Kirim</th>
                        <th class="px-5 py-4">Waktu Balas Dokter</th>
                        <th class="px-5 py-4">Status Konsultasi</th>
                        <th class="px-5 py-4">WhatsApp Pasien</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($consultations ?? [] as $consultation)
                        @php
                            $isCompleted = $consultation->status === \App\Models\Consultation::STATUS_COMPLETED;
                            $waLink = $consultation->patientWhatsappUrl();
                            $responseDuration = $consultation->formattedResponseDuration();
                        @endphp
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-900 dark:text-white">{{ $consultation->patient?->name ?? 'Pasien Anonim' }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">{{ $consultation->patient?->phone ?? 'No. HP belum diisi' }}</p>
                            </td>
                            <td class="max-w-[250px] px-5 py-4">
                                <p class="text-xs font-semibold text-slate-500">Kirim: {{ $consultation->created_at->format('d M Y, H:i') }}</p>
                                <p class="mt-1 text-sm text-slate-700 dark:text-slate-200 line-clamp-2">{{ $consultation->complaint }}</p>
                            </td>
                            <td class="px-5 py-4">
                                @if ($responseDuration)
                                    <span class="inline-flex items-center rounded-full bg-teal-50 px-3 py-1 text-xs font-extrabold text-[#0f8a7e] dark:bg-teal-950 dark:text-teal-300">
                                        {{ $responseDuration }}
                                    </span>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Dibalas: {{ $consultation->replied_at->format('d M Y, H:i') }}
                                        @if ($consultation->repliedBy)
                                            &bull; {{ $consultation->repliedBy->name }}
                                        @endif
                                    </p>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                                        Belum dibalas
                                    </span>
                                    <p class="mt-1 text-xs text-slate-400">
                                        Menunggu {{ \App\Models\Consultation::formatDuration((int) $consultation->created_at->diffInSeconds(now())) }}
                                    </p>
                                @endif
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
                                    <button type="button"
                                            onclick="replyConsultationViaWa(this, '{{ route('doctor.reports.consultation.reply', $consultation) }}')"
                                            class="inline-flex min-h-[44px] items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-extrabold text-white shadow-sm transition hover:bg-emerald-700 cursor-pointer">
                                        <x-icon name="message-circle" class="size-4" />
                                        <span>{{ $consultation->replied_at ? 'Chat Ulang WA' : 'Balas WhatsApp' }}</span>
                                    </button>
                                @else
                                    <span class="inline-flex items-center rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-500 dark:bg-slate-800 dark:text-slate-400">
                                        Nomor WA tidak tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada data konsultasi pasien pada periode ini.</td>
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

@push('scripts')
<script>
    async function replyConsultationViaWa(button, url) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        button.disabled = true;
        button.classList.add('opacity-70');

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });

            const data = await response.json();

            if (!response.ok || !data.ok) {
                alert(data.message || 'Gagal mencatat waktu balas dokter.');
                return;
            }

            if (data.wa_url) {
                window.open(data.wa_url, '_blank', 'noopener');
            }
            window.location.reload();
        } catch (error) {
            alert('Terjadi kesalahan jaringan. Silakan coba lagi.');
        } finally {
            button.disabled = false;
            button.classList.remove('opacity-70');
        }
    }
</script>
@endpush
@endsection
