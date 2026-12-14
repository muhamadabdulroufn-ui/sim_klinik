@extends('layouts.patient')

@section('title', __('Riwayat Skrining'))

@section('content')
@php
    $user = auth()->user();
    $patientAge = $user->birth_date ? (now()->year - $user->birth_date->year) : null;
    $patientGender = match (strtolower((string) $user->gender)) {
        'l', 'laki-laki' => __('Laki-laki'),
        'p', 'perempuan' => __('Perempuan'),
        default => $user->gender ? ucfirst($user->gender) : '—',
    };
@endphp

<div class="space-y-8" x-data="{ showAddScreeningModal: {{ $errors->any() ? 'true' : 'false' }}, detailModal: { open: false, name: '', date: '', duration: '', status: '', complaint: '' } }">
    {{-- Header & Tombol Tambah Skrining di Kanan Atas Tabel --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end justify-between pb-2">
        <div>
            <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider block mb-1">
                {{ __('Skrining Pasien') }}
            </span>
            <h1 class="text-2xl sm:text-4xl lg:text-5xl font-display font-black tracking-tight text-onyx dark:text-white">
                {{ __('Riwayat') }} <span class="text-verdant dark:text-sprout">{{ __('Skrining Keluhan') }}</span>
            </h1>
        </div>
        <button
            type="button"
            @click="showAddScreeningModal = true"
            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-2xl bg-sprout hover:bg-sprout/90 px-5 py-3 text-xs sm:text-sm font-extrabold text-forest shadow-md transition-transform hover:scale-[1.02] active:scale-95 self-start sm:self-end cursor-pointer"
        >
            <x-icon name="plus" class="size-4" />
            <span>{{ __('Tambah Skrining') }}</span>
        </button>
    </div>

    {{-- Kartu Terpadu: Filter + Tabel Riwayat Skrining --}}
    <section class="rounded-[28px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] overflow-hidden shadow-sm">
        <form method="GET" action="{{ route('member.screening.history') }}" class="border-b border-onyx/10 dark:border-fern/20 p-4 sm:p-5">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1fr_auto] lg:items-end">
                <label class="block">
                    <span class="mb-1.5 block text-xs font-bold text-onyx dark:text-fern">{{ __('Cari Pasien / Keluhan') }}</span>
                    <input
                        type="text"
                        name="q"
                        value="{{ $filters['q'] ?? '' }}"
                        placeholder="{{ __('Nama, NIK, keluhan...') }}"
                        class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none"
                    >
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-bold text-onyx dark:text-fern">{{ __('Status') }}</span>
                    <select
                        name="status"
                        class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none"
                    >
                        <option value="">{{ __('Semua Status') }}</option>
                        <option value="menunggu" @selected(($filters['status'] ?? '') === 'menunggu')>{{ __('Menunggu Balasan') }}</option>
                        <option value="sedang_dibalas" @selected(($filters['status'] ?? '') === 'sedang_dibalas')>{{ __('Sedang Dibalas') }}</option>
                        <option value="selesai" @selected(($filters['status'] ?? '') === 'selesai')>{{ __('Selesai') }}</option>
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-bold text-onyx dark:text-fern">{{ __('Dari Tanggal') }}</span>
                    <input
                        type="date"
                        name="from"
                        value="{{ $filters['from'] ?? '' }}"
                        class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none"
                    >
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-bold text-onyx dark:text-fern">{{ __('Sampai Tanggal') }}</span>
                    <input
                        type="date"
                        name="to"
                        value="{{ $filters['to'] ?? '' }}"
                        class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none"
                    >
                </label>
                <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-1">
                    <button type="submit" class="flex-1 sm:flex-none rounded-xl bg-sprout hover:bg-sprout/90 px-5 py-2.5 text-sm font-extrabold text-forest shadow-sm transition cursor-pointer">
                        {{ __('Filter') }}
                    </button>
                    @if (array_filter($filters ?? []))
                        <a href="{{ route('member.screening.history') }}" class="flex-1 sm:flex-none text-center rounded-xl border border-onyx/15 dark:border-fern/25 px-4 py-2.5 text-sm font-bold text-onyx dark:text-bone hover:border-sprout transition">
                            {{ __('Reset') }}
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-center text-sm">
                <thead class="border-b border-onyx/10 dark:border-fern/20 bg-bone/60 dark:bg-forest/70 text-[11px] font-extrabold uppercase tracking-wider text-sage dark:text-fern">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-3.5">{{ __('Tanggal & Waktu') }}</th>
                        <th class="whitespace-nowrap px-5 py-3.5">{{ __('Nama') }}</th>
                        <th class="whitespace-nowrap px-5 py-3.5">NIK</th>
                        <th class="whitespace-nowrap px-5 py-3.5">{{ __('Jenis Kelamin') }}</th>
                        <th class="whitespace-nowrap px-5 py-3.5">{{ __('Usia') }}</th>
                        <th class="whitespace-nowrap px-5 py-3.5 min-w-[200px]">{{ __('Keluhan') }}</th>
                        <th class="whitespace-nowrap px-5 py-3.5">{{ __('Durasi') }}</th>
                        <th class="whitespace-nowrap px-5 py-3.5">{{ __('Status') }}</th>
                        <th class="whitespace-nowrap px-5 py-3.5">{{ __('Tindak Lanjut') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-onyx/10 dark:divide-fern/15">
                    @forelse ($screenings as $screening)
                        @php
                            $ans = is_array($screening->answers) ? $screening->answers : [];
                            $rowName = !empty($ans['patient_name']) ? $ans['patient_name'] : $user->name;
                            $rowNik = !empty($ans['patient_nik']) ? $ans['patient_nik'] : $user->nik;
                            $rawRowGender = $ans['patient_gender'] ?? null;
                            $rowGender = (!empty($rawRowGender) && $rawRowGender !== '—')
                                ? $rawRowGender
                                : (strcasecmp(trim($rowName), trim($user->name)) === 0 ? $patientGender : '—');
                            $rowAge = array_key_exists('patient_age', $ans) && $ans['patient_age'] !== null ? $ans['patient_age'] : $patientAge;
                            $rowBpjs = array_key_exists('patient_bpjs', $ans) ? $ans['patient_bpjs'] : $user->bpjs;
                            $complaintText = $ans['complaint'] ?? null;
                            $durationText = $ans['duration'] ?? null;

                            if ($complaintText === null) {
                                $rec = (string) $screening->recommendation;
                                if (preg_match('/\(Durasi:\s*([^)]+)\)/i', $rec, $m)) {
                                    $durationText = $durationText ?: trim($m[1]);
                                    $rec = trim(str_replace($m[0], '', $rec));
                                }
                                $complaintText = preg_replace('/^Keluhan:\s*/i', '', $rec);
                            }

                            $bpjsLine = ($rowBpjs && strcasecmp(trim($rowName), trim($user->name)) === 0)
                                ? "No. BPJS: {$rowBpjs}\n"
                                : '';

                            $waMessage = "Halo, saya pasien KLIK Pratama UNUSA.\n\n"
                                . "Nama: {$rowName}\n"
                                . "Usia: " . ($rowAge !== null ? $rowAge . ' tahun' : '—') . "\n"
                                . "NIK: " . ($rowNik ?? '—') . "\n"
                                . "Jenis Kelamin: " . ($rowGender ?? '—') . "\n"
                                . $bpjsLine
                                . "Keluhan: " . ($complaintText ?: '—') . "\n"
                                . ($durationText ? "Durasi: {$durationText}\n" : '')
                                . "\nMohon arahan lebih lanjut. Terima kasih.";
                            $waUrl = "https://wa.me/{$whatsappNumber}?text=" . rawurlencode($waMessage);
                        @endphp
                        <tr class="transition hover:bg-bone/40 dark:hover:bg-white/[0.03]">
                            <td class="whitespace-nowrap px-5 py-4 align-middle">
                                <span class="block text-sm font-bold text-onyx dark:text-white">{{ $screening->created_at->format('d M Y') }}</span>
                                <span class="block text-xs text-sage dark:text-fern">{{ $screening->created_at->format('H:i') }} WIB</span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 align-middle text-sm font-bold text-onyx dark:text-white">
                                {{ $rowName }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 align-middle font-mono text-xs text-sage dark:text-fern">
                                {{ $rowNik ?? '—' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 align-middle text-xs font-semibold text-onyx dark:text-bone">
                                {{ $rowGender ? __($rowGender) : '—' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 align-middle text-sm font-bold text-onyx dark:text-white">
                                {{ $rowAge !== null ? $rowAge . ' ' . __('tahun') : '—' }}
                            </td>
                            <td class="max-w-[220px] px-5 py-4 align-middle text-xs leading-5 text-onyx/90 dark:text-bone">
                                @if ($complaintText)
                                    @php
                                        $isLongComplaint = str_contains($complaintText, "\n") || mb_strlen($complaintText) > 38;
                                    @endphp
                                    <p class="{{ $isLongComplaint ? 'line-clamp-1' : '' }}">{{ $complaintText }}</p>
                                    @if ($isLongComplaint)
                                        <button
                                            type="button"
                                            @click="detailModal = {
                                                open: true,
                                                name: @js($rowName),
                                                date: @js($screening->created_at->format('d M Y, H:i') . ' WIB'),
                                                duration: @js($durationText ? __($durationText) : '—'),
                                                status: @js(__($screening->statusLabel())),
                                                complaint: @js($complaintText)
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
                                @else
                                    —
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 align-middle text-xs font-semibold text-sage dark:text-fern">
                                {{ $durationText ? __($durationText) : '—' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 align-middle">
                                @php
                                    $statusPillClass = match ($screening->status) {
                                        'sedang_dibalas' => 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300',
                                        'selesai' => 'bg-emerald-100 text-emerald-700 dark:bg-moss dark:text-sprout',
                                        default => 'bg-bone text-onyx dark:bg-forest dark:text-fern',
                                    };
                                @endphp
                                <span class="status-pill {{ $statusPillClass }}">
                                    {{ __($screening->statusLabel()) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 align-middle">
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-xl bg-sprout hover:bg-sprout/90 px-3.5 py-2 text-xs font-extrabold text-forest shadow-sm transition">
                                    <x-icon name="message-circle" class="size-3.5" /> WhatsApp
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center">
                                <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-bone dark:bg-forest text-sage dark:text-fern">
                                    <x-icon name="clipboard-heart" class="size-6" />
                                </span>
                                <p class="mt-3 font-bold text-onyx dark:text-white">{{ __('Belum ada riwayat skrining') }}</p>
                                <p class="mt-1 text-xs text-sage dark:text-fern">{{ __('Klik tombol Tambah Skrining di kanan atas untuk menyampaikan keluhan Anda.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-col items-center justify-center gap-3 border-t border-onyx/10 dark:border-fern/20 px-5 py-4 text-center text-xs text-sage dark:text-fern">
            <div class="flex flex-wrap items-center justify-center gap-3">
                <form method="GET" action="{{ route('member.screening.history') }}" class="inline-flex items-center gap-2">
                    @foreach (array_filter($filters ?? []) as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <span class="font-semibold">{{ __('Tampilkan') }}</span>
                    <select
                        name="per_page"
                        onchange="this.form.submit()"
                        class="rounded-lg border border-onyx/15 dark:border-fern/25 bg-bone/60 dark:bg-forest px-2.5 py-1.5 text-xs font-bold text-onyx dark:text-white focus:border-sprout focus:outline-none cursor-pointer"
                    >
                        @foreach ($allowedPerPage as $size)
                            <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }}</option>
                        @endforeach
                    </select>
                    <span>{{ __('data / halaman') }}</span>
                </form>
                <span class="hidden sm:inline text-onyx/20 dark:text-fern/30">|</span>
                <span>
                    {{ __('Menampilkan') }}
                    <strong class="text-onyx dark:text-white">{{ $screenings->firstItem() ?? 0 }}–{{ $screenings->lastItem() ?? 0 }}</strong>
                    {{ __('dari') }}
                    <strong class="text-onyx dark:text-white">{{ $screenings->total() }}</strong>
                    {{ __('data') }}
                </span>
            </div>
            @if ($screenings->hasPages())
                <div>{{ $screenings->links() }}</div>
            @endif
        </div>
    </section>

    {{-- Pop-Up Tambah Skrining --}}
    <div
        x-show="showAddScreeningModal"
        x-cloak
        @keydown.escape.window="showAddScreeningModal = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-3 backdrop-blur-sm sm:p-6"
        role="dialog"
        aria-modal="true"
        aria-labelledby="addScreeningModalTitle"
    >
        <div
            @click.outside="showAddScreeningModal = false"
            x-transition
            class="relative max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-[28px] border border-onyx/15 dark:border-fern/25 bg-bone dark:bg-[#1a2d1d] p-5 shadow-2xl sm:p-7"
        >
            <div class="mb-5 flex items-start justify-between gap-4 border-b border-onyx/10 dark:border-fern/20 pb-4">
                <div class="flex items-center gap-3">
                    <span class="grid size-11 shrink-0 place-items-center rounded-2xl bg-sprout/20 text-verdant dark:text-sprout">
                        <x-icon name="heart-pulse" class="size-6" />
                    </span>
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-sproutWash dark:bg-moss px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-verdant dark:text-sprout">
                            {{ __('Tambah Skrining') }}
                        </span>
                        <h2 id="addScreeningModalTitle" class="mt-1 text-lg font-display font-black tracking-tight text-onyx dark:text-white sm:text-xl">
                            {{ __('Skrining Keluhan Pasien') }}
                        </h2>
                    </div>
                </div>
                <button
                    type="button"
                    @click="showAddScreeningModal = false"
                    class="rounded-xl p-2 text-sage hover:bg-onyx/5 dark:hover:bg-white/10 hover:text-onyx dark:hover:text-white transition cursor-pointer"
                    aria-label="{{ __('Tutup') }}"
                >
                    <x-icon name="x" class="size-5" />
                </button>
            </div>

            @include('member.partials.screening-form', ['isModal' => true, 'redirectTo' => 'history'])
        </div>
    </div>

    {{-- Pop-Up Detail Keluhan --}}
    <div
        x-show="detailModal.open"
        x-cloak
        @keydown.escape.window="detailModal.open = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm"
        role="dialog"
        aria-modal="true"
        aria-labelledby="complaintDetailModalTitle"
    >
        <div
            @click.outside="detailModal.open = false"
            x-transition
            class="w-full max-w-lg rounded-[28px] border border-onyx/15 dark:border-fern/25 bg-bone dark:bg-[#1a2d1d] p-6 shadow-2xl space-y-4"
        >
            <div class="flex items-start justify-between gap-4 border-b border-onyx/10 dark:border-fern/20 pb-3.5">
                <div>
                    <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-verdant dark:text-sprout" x-text="detailModal.date"></span>
                    <h2 id="complaintDetailModalTitle" class="mt-0.5 text-lg font-display font-black text-onyx dark:text-white">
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
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-sage dark:text-fern">{{ __('Nama') }}</span>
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
