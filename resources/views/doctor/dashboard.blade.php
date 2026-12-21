@extends('layouts.doctor')

@section('title', __('Dashboard Dokter'))

@section('content')
@php
    $dayNames = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    $getShiftLabel = function (string $startsAt): string {
        $hour = (int) substr($startsAt, 0, 2);
        return match (true) {
            $hour < 11 => 'Shift Pagi',
            $hour < 15 => 'Shift Siang',
            $hour < 19 => 'Shift Sore',
            default => 'Shift Malam',
        };
    };
@endphp

<div class="space-y-8" x-data="{ detailModal: { open: false, name: '', date: '', duration: '', status: '', complaint: '' } }">
    {{-- Header Sambutan --}}
    <div class="pb-2">
        <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider block mb-1">
            {{ now()->translatedFormat('l, d F Y') }}
        </span>
        <h1 class="text-2xl sm:text-4xl lg:text-5xl font-display font-black tracking-tight text-onyx dark:text-white break-words">
            {{ __('Selamat bertugas') }}, <span class="text-verdant dark:text-sprout">dr. {{ auth()->user()->name }}</span>
        </h1>
    </div>

    {{-- Statistik Ringkasan Skrining --}}
    <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @foreach ($stats as $stat)
            @php
                $badgeClass = match ($stat['tone']) {
                    'amber' => 'bg-amber-100 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300',
                    'emerald' => 'bg-emerald-100 text-emerald-700 dark:bg-moss dark:text-sprout',
                    'slate' => 'bg-bone text-sage dark:bg-forest dark:text-fern',
                    default => 'bg-sproutWash text-verdant dark:bg-moss dark:text-sprout',
                };
            @endphp
            <article class="rounded-[24px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-sage dark:text-fern">{{ __($stat['label']) }}</span>
                    <span class="grid size-10 place-items-center rounded-xl {{ $badgeClass }}">
                        <x-icon :name="$stat['icon']" class="size-5" />
                    </span>
                </div>
                <p class="mt-4 text-3xl font-display font-black text-onyx dark:text-white">{{ $stat['value'] }}</p>
            </article>
        @endforeach
    </div>

    {{-- Kalender & Jadwal Shift Mingguan --}}
    @php
        $weekStart = today()->startOfWeek(\Carbon\Carbon::MONDAY);
        $schedulesByDay = $weeklySchedules->groupBy('day_of_week');
        $activeShiftDays = $schedulesByDay->keys()->map(fn ($d) => (int) $d)->values()->all();
        $weekOrder = [1, 2, 3, 4, 5, 6, 0]; // Senin - Minggu
    @endphp
    <div class="grid gap-6 lg:grid-cols-[0.85fr_1.15fr]">
        {{-- Kalender Bulanan (Kiri) --}}
        <section
            x-data="{
                year: {{ today()->year }},
                month: {{ today()->month - 1 }},
                todayYear: {{ today()->year }},
                todayMonth: {{ today()->month - 1 }},
                todayDate: {{ today()->day }},
                activeDays: @js($activeShiftDays),
                monthNames: @js(app()->getLocale() === 'en'
                    ? ['January','February','March','April','May','June','July','August','September','October','November','December']
                    : ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember']),
                dayHeaders: @js(app()->getLocale() === 'en'
                    ? ['Mon','Tue','Wed','Thu','Fri','Sat','Sun']
                    : ['Sen','Sel','Rab','Kam','Jum','Sab','Min']),
                get cells() {
                    const first = new Date(this.year, this.month, 1);
                    const startOffset = (first.getDay() + 6) % 7; // Senin = 0
                    const daysInMonth = new Date(this.year, this.month + 1, 0).getDate();
                    const list = [];
                    for (let i = 0; i < startOffset; i++) list.push(null);
                    for (let d = 1; d <= daysInMonth; d++) {
                        const jsDay = new Date(this.year, this.month, d).getDay();
                        list.push({
                            day: d,
                            isToday: d === this.todayDate && this.month === this.todayMonth && this.year === this.todayYear,
                            hasShift: this.activeDays.includes(jsDay),
                        });
                    }
                    return list;
                },
                prevMonth() {
                    if (this.month === 0) { this.month = 11; this.year--; } else { this.month--; }
                },
                nextMonth() {
                    if (this.month === 11) { this.month = 0; this.year++; } else { this.month++; }
                }
            }"
            class="rounded-[28px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-6 shadow-sm flex flex-col justify-between"
        >
            <div>
                <div class="flex items-center justify-between gap-2 border-b border-onyx/10 dark:border-fern/20 pb-4">
                    <div>
                        <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider">
                            {{ __('Kalender') }}
                        </span>
                        <h2 class="mt-0.5 text-lg font-display font-black text-onyx dark:text-white" x-text="`${monthNames[month]} ${year}`"></h2>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button
                            type="button"
                            @click="prevMonth()"
                            class="grid size-8 place-items-center rounded-xl border border-onyx/10 dark:border-fern/25 text-onyx dark:text-white hover:bg-sproutWash dark:hover:bg-moss transition cursor-pointer"
                            aria-label="Bulan sebelumnya"
                        >
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button
                            type="button"
                            @click="nextMonth()"
                            class="grid size-8 place-items-center rounded-xl border border-onyx/10 dark:border-fern/25 text-onyx dark:text-white hover:bg-sproutWash dark:hover:bg-moss transition cursor-pointer"
                            aria-label="Bulan berikutnya"
                        >
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>

                {{-- Nama Hari --}}
                <div class="mt-4 grid grid-cols-7 gap-1 text-center">
                    <template x-for="dh in dayHeaders" :key="dh">
                        <div class="py-1.5 text-[10px] font-extrabold uppercase tracking-wider text-sage dark:text-fern" x-text="dh"></div>
                    </template>
                </div>

                {{-- Grid Tanggal --}}
                <div class="mt-1 grid grid-cols-7 gap-1 text-center">
                    <template x-for="(cell, idx) in cells" :key="idx">
                        <div class="flex flex-col items-center justify-center h-9 rounded-xl text-xs font-bold transition"
                             :class="cell ? (cell.isToday ? 'bg-sprout text-forest font-black shadow-sm' : 'text-onyx dark:text-bone hover:bg-bone/70 dark:hover:bg-forest/70') : ''">
                            <span x-show="cell" x-text="cell?.day"></span>
                            <span
                                x-show="cell && cell.hasShift"
                                class="mt-0.5 size-1 rounded-full"
                                :class="cell?.isToday ? 'bg-forest' : 'bg-verdant dark:bg-sprout'"
                            ></span>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Legenda --}}
            <div class="mt-4 flex items-center justify-center gap-4 border-t border-onyx/10 dark:border-fern/20 pt-3 text-[11px] font-semibold text-sage dark:text-fern">
                <span class="inline-flex items-center gap-1.5">
                    <span class="size-2.5 rounded-full bg-sprout"></span>
                    {{ __('Hari ini') }}
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="size-1.5 rounded-full bg-verdant dark:bg-sprout"></span>
                    {{ __('Ada Shift') }}
                </span>
            </div>
        </section>

        {{-- Seluruh Jadwal Shift Dalam Seminggu (Kanan) --}}
        <section class="rounded-[28px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] overflow-hidden shadow-sm">
            <div class="flex items-center justify-between border-b border-onyx/10 dark:border-fern/20 p-6">
                <div>
                    <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider">{{ __('Jam Kerja Praktik') }}</span>
                    <h2 class="mt-0.5 text-xl font-display font-black text-onyx dark:text-white">{{ __('Jadwal Shift Mingguan') }}</h2>
                </div>
                <span class="grid size-11 place-items-center rounded-xl bg-sproutWash dark:bg-moss text-verdant dark:text-sprout">
                    <x-icon name="calendar" />
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-center text-sm">
                    <thead class="border-b border-onyx/10 dark:border-fern/20 bg-bone/60 dark:bg-forest/70 text-[11px] font-extrabold uppercase tracking-wider text-sage dark:text-fern">
                        <tr>
                            <th class="px-4 py-3">{{ __('Hari') }}</th>
                            <th class="px-4 py-3">{{ __('Shift') }}</th>
                            <th class="px-4 py-3">{{ __('Jam Kerja') }}</th>
                            <th class="px-4 py-3">{{ __('Tanggal') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-onyx/10 dark:divide-fern/15">
                        @foreach ($weekOrder as $offset => $dayNum)
                            @php
                                $dateObj = $weekStart->copy()->addDays($offset);
                                $isToday = $dayNum === today()->dayOfWeek;
                                $daySchedules = $schedulesByDay->get($dayNum, collect());
                            @endphp
                            @if ($daySchedules->count())
                                @foreach ($daySchedules as $schedule)
                                    <tr class="{{ $isToday ? 'bg-sproutWash/50 dark:bg-moss/45' : 'hover:bg-bone/40 dark:hover:bg-white/[0.03]' }} transition">
                                        <td class="whitespace-nowrap px-4 py-3 font-bold text-onyx dark:text-white">
                                            {{ __($dayNames[$dayNum]) }}
                                            @if ($isToday)
                                                <span class="ml-1 inline-flex rounded-full bg-sprout px-2 py-0.5 text-[9px] font-extrabold text-forest uppercase">{{ __('Hari ini') }}</span>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3">
                                            <span class="inline-flex rounded-full bg-sproutWash dark:bg-moss px-2.5 py-0.5 text-[11px] font-bold text-verdant dark:text-sprout">
                                                {{ __($getShiftLabel($schedule->starts_at)) }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-bold text-onyx dark:text-bone">
                                            {{ substr($schedule->starts_at, 0, 5) }} – {{ substr($schedule->ends_at, 0, 5) }} WIB
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-xs font-semibold text-sage dark:text-fern">
                                            {{ $dateObj->translatedFormat('d F Y') }}
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr class="{{ $isToday ? 'bg-sproutWash/35 dark:bg-moss/30' : 'hover:bg-bone/40 dark:hover:bg-white/[0.03]' }} transition">
                                    <td class="whitespace-nowrap px-4 py-3 font-bold text-onyx dark:text-white">
                                        {{ __($dayNames[$dayNum]) }}
                                        @if ($isToday)
                                            <span class="ml-1 inline-flex rounded-full bg-sprout px-2 py-0.5 text-[9px] font-extrabold text-forest uppercase">{{ __('Hari ini') }}</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <span class="inline-flex rounded-full bg-bone dark:bg-forest px-2.5 py-0.5 text-[11px] font-semibold text-sage dark:text-fern">
                                            {{ __('Libur') }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-sage dark:text-fern">
                                        —
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-xs font-semibold text-sage dark:text-fern">
                                        {{ $dateObj->translatedFormat('d F Y') }}
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    {{-- Ringkasan Skrining Terbaru --}}
    <section class="rounded-[28px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] overflow-hidden shadow-sm">
        <div class="flex items-center justify-between border-b border-onyx/10 dark:border-fern/20 p-6 sm:p-7">
            <div>
                <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider">{{ __('Aktivitas Terbaru') }}</span>
                <h2 class="mt-0.5 text-xl font-display font-black text-onyx dark:text-white">{{ __('Skrining Pasien Terbaru') }}</h2>
            </div>
            <a href="{{ route('doctor.screenings.index') }}" class="text-xs font-extrabold text-verdant dark:text-sprout hover:underline">
                {{ __('Lihat Semua') }}
            </a>
        </div>

        <div class="divide-y divide-onyx/10 dark:divide-fern/15">
            @forelse ($recentScreenings as $screening)
                @php
                    $ans = is_array($screening->answers) ? $screening->answers : [];
                    $rowName = ! empty($ans['patient_name']) ? $ans['patient_name'] : ($screening->patient?->name ?? __('Anonim'));
                    $complaint = $ans['complaint'] ?? preg_replace('/^Keluhan:\s*/i', '', (string) $screening->recommendation);
                    $durationText = $ans['duration'] ?? null;
                    $isLongComplaint = $complaint && (str_contains($complaint, "\n") || mb_strlen($complaint) > 55);
                    $statusClasses = match ($screening->status) {
                        'sedang_dibalas' => 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300',
                        'selesai' => 'bg-emerald-100 text-emerald-700 dark:bg-moss dark:text-sprout',
                        default => 'bg-bone text-onyx dark:bg-forest dark:text-fern',
                    };
                @endphp
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between px-6 py-4">
                    <div class="min-w-0">
                        <p class="font-bold text-onyx dark:text-white truncate">{{ $rowName }}</p>
                        <p class="mt-0.5 text-xs text-sage dark:text-fern line-clamp-1">{{ $complaint ?: '—' }}</p>
                        @if ($isLongComplaint)
                            <button
                                type="button"
                                @click="detailModal = {
                                    open: true,
                                    name: @js($rowName),
                                    date: @js($screening->created_at->format('d M Y, H:i') . ' WIB'),
                                    duration: @js($durationText ? __($durationText) : '—'),
                                    status: @js(__($screening->statusLabel())),
                                    complaint: @js($complaint)
                                }"
                                class="mt-1 inline-flex items-center gap-1 text-[11px] font-extrabold text-verdant dark:text-sprout hover:underline cursor-pointer"
                            >
                                <svg class="size-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <span>{{ __('Lihat Detail') }}</span>
                            </button>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span class="text-xs text-sage dark:text-fern">{{ $screening->created_at->format('d M Y, H:i') }}</span>
                        <span class="status-pill {{ $statusClasses }}">
                            {{ __($screening->statusLabel()) }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="px-6 py-10 text-center text-sm text-sage dark:text-fern">
                    {{ __('Belum ada data skrining pasien masuk.') }}
                </div>
            @endforelse
        </div>
    </section>

    {{-- Pop-Up Detail Keluhan --}}
    <div
        x-show="detailModal.open"
        x-cloak
        @keydown.escape.window="detailModal.open = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="dashboardComplaintDetailModalTitle"
    >
        <div
            @click.outside="detailModal.open = false"
            x-transition
            class="w-full max-w-lg rounded-[28px] border border-onyx/15 dark:border-fern/25 bg-bone dark:bg-[#1a2d1d] p-6 shadow-2xl space-y-4"
        >
            <div class="flex items-start justify-between gap-4 border-b border-onyx/10 dark:border-fern/20 pb-3.5">
                <div>
                    <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-verdant dark:text-sprout" x-text="detailModal.date"></span>
                    <h2 id="dashboardComplaintDetailModalTitle" class="mt-0.5 text-lg font-display font-black text-onyx dark:text-white">
                        {{ __('Detail Keluhan') }}
                    </h2>
                </div>
                <button
                    type="button"
                    @click="detailModal.open = false"
                    class="rounded-xl p-2 text-sage hover:bg-onyx/5 dark:hover:bg-white/10 hover:text-onyx dark:hover:text-white transition cursor-pointer"
                    aria-label="{{ __('Tutup') }}"
                >
                    <x-icon name="x" class="size-5" />
                </button>
            </div>

            <div class="grid gap-3 rounded-2xl border border-onyx/10 dark:border-fern/20 bg-white dark:bg-forest/60 p-4 text-xs sm:grid-cols-3">
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-sage dark:text-fern">{{ __('Nama Pasien') }}</span>
                    <strong class="mt-0.5 block text-onyx dark:text-white" x-text="detailModal.name"></strong>
                </div>
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-sage dark:text-fern">{{ __('Durasi') }}</span>
                    <strong class="mt-0.5 block text-onyx dark:text-white" x-text="detailModal.duration"></strong>
                </div>
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-sage dark:text-fern">{{ __('Status') }}</span>
                    <strong class="mt-0.5 block text-verdant dark:text-sprout" x-text="detailModal.status"></strong>
                </div>
            </div>

            <div class="rounded-2xl border border-onyx/10 dark:border-fern/20 bg-white dark:bg-forest/60 p-4">
                <span class="block text-[10px] font-bold uppercase tracking-wider text-sage dark:text-fern mb-1.5">{{ __('Keluhan') }}</span>
                <p class="whitespace-pre-line text-sm leading-relaxed text-onyx dark:text-bone" x-text="detailModal.complaint"></p>
            </div>

            <div class="flex justify-end pt-1">
                <button
                    type="button"
                    @click="detailModal.open = false"
                    class="rounded-xl bg-sprout hover:bg-sprout/90 px-5 py-2.5 text-xs font-extrabold text-forest shadow-sm transition cursor-pointer"
                >
                    {{ __('Tutup') }}
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
