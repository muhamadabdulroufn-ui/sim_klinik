@extends('layouts.doctor')

@section('title', __('Laporan Skrining Pasien'))

@section('content')
<div class="space-y-8" x-data="{ exportOpen: false, showPreviewModal: false, previewMode: 'excel', detailModal: { open: false, name: '', nik: '', bpjs: '', phone: '', date: '', duration: '', status: '', complaint: '' } }">
    {{-- Header & Dropdown Ekspor --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end justify-between pb-2">
        <div>
            <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider block mb-1">
                {{ now()->translatedFormat('l, d F Y') }}
            </span>
            <h1 class="text-2xl sm:text-4xl lg:text-5xl font-display font-black tracking-tight text-onyx dark:text-white">
                {{ __('Laporan') }} <span class="text-verdant dark:text-sprout">{{ __('Skrining Pasien') }}</span>
            </h1>
        </div>

        {{-- Dropdown Ekspor Laporan (2 Pilihan: Excel & PDF) --}}
        <div class="relative self-start sm:self-end" @click.outside="exportOpen = false">
            <button
                type="button"
                @click="exportOpen = !exportOpen"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-2xl bg-sprout hover:bg-sprout/90 px-5 py-3 text-xs sm:text-sm font-extrabold text-forest shadow-md transition-transform hover:scale-[1.02] active:scale-95 cursor-pointer"
            >
                <x-icon name="download" class="size-4" />
                <span>{{ __('Ekspor Laporan') }}</span>
                <svg class="size-4 transition-transform duration-200" :class="exportOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7" />
                </svg>
            </button>

            <div
                x-show="exportOpen"
                x-cloak
                x-transition.origin.top.right
                class="absolute right-0 mt-2 w-56 rounded-2xl border border-onyx/10 dark:border-fern/25 bg-white dark:bg-[#1a2d1d] p-1.5 shadow-2xl z-30"
            >
                <button
                    type="button"
                    @click="previewMode = 'excel'; showPreviewModal = true; exportOpen = false"
                    class="w-full flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-left text-xs font-bold text-onyx dark:text-white hover:bg-sproutWash dark:hover:bg-moss transition cursor-pointer"
                >
                    <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2Z" />
                        </svg>
                    </span>
                    <div>
                        <span class="block font-extrabold">{{ __('Ekspor Excel (.xls)') }}</span>
                        <span class="block text-[10px] font-medium text-sage dark:text-fern">{{ __('Tabel berformat hijau sistem') }}</span>
                    </div>
                </button>

                <button
                    type="button"
                    @click="previewMode = 'pdf'; showPreviewModal = true; exportOpen = false"
                    class="w-full flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-left text-xs font-bold text-onyx dark:text-white hover:bg-sproutWash dark:hover:bg-moss transition cursor-pointer"
                >
                    <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-rose-100 text-rose-700 dark:bg-rose-950/70 dark:text-rose-300">
                        <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                    </span>
                    <div>
                        <span class="block font-extrabold">{{ __('Ekspor PDF') }}</span>
                        <span class="block text-[10px] font-medium text-sage dark:text-fern">{{ __('Siap cetak / simpan PDF') }}</span>
                    </div>
                </button>
            </div>
        </div>
    </div>

    {{-- Ringkasan Jumlah Pasien Skrining & Waktu Balas Dokter --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <article class="rounded-[24px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-sage dark:text-fern">{{ __('Jumlah Pasien Skrining') }}</p>
            <p class="mt-2 text-3xl font-display font-black text-onyx dark:text-white">{{ $screeningCount ?? 0 }}</p>
            <p class="mt-1 text-xs text-sage dark:text-fern">{{ __('Total pasien skrining sesuai filter') }}</p>
        </article>
        <article class="rounded-[24px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-amber-600 dark:text-amber-300">{{ __('Menunggu Balasan') }}</p>
            <p class="mt-2 text-3xl font-display font-black text-amber-600 dark:text-amber-300">{{ $waitingCount ?? 0 }}</p>
            <p class="mt-1 text-xs text-sage dark:text-fern">{{ __('Sedang dibalas:') }} {{ $replyingCount ?? 0 }}</p>
        </article>
        <article class="rounded-[24px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-verdant dark:text-sprout">{{ __('Skrining Selesai') }}</p>
            <p class="mt-2 text-3xl font-display font-black text-verdant dark:text-sprout">{{ $completedCount ?? 0 }}</p>
            <p class="mt-1 text-xs text-sage dark:text-fern">{{ __('Sudah ditindaklanjuti') }}</p>
        </article>
        <article class="rounded-[24px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-5 shadow-sm">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-verdant dark:text-sprout">{{ __('Rata-rata Waktu Balas') }}</p>
            <p class="mt-2 text-2xl font-display font-black text-verdant dark:text-sprout">{{ $averageResponseDuration ?? '—' }}</p>
            <p class="mt-1 text-xs text-sage dark:text-fern">{{ __('Dari') }} {{ $repliedCount ?? 0 }} {{ __('chat dibalas') }}</p>
        </article>
    </div>

    {{-- Kartu Terpadu: Filter + Tabel Hasil Skrining --}}
    <section class="rounded-[28px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] overflow-hidden shadow-sm">
        <form method="GET" action="{{ route('doctor.screenings.index') }}" class="border-b border-onyx/10 dark:border-fern/20 p-4 sm:p-5">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr_1fr_auto] lg:items-end">
                <label class="block">
                    <span class="mb-1.5 block text-xs font-bold text-onyx dark:text-fern">{{ __('Cari Pasien / Keluhan') }}</span>
                    <input
                        type="text"
                        name="q"
                        value="{{ $filters['q'] }}"
                        placeholder="{{ __('Nama, NIK, no. WA, keluhan...') }}"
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
                        <option value="menunggu" @selected($filters['status'] === 'menunggu')>{{ __('Menunggu Balasan') }}</option>
                        <option value="sedang_dibalas" @selected($filters['status'] === 'sedang_dibalas')>{{ __('Sedang Dibalas') }}</option>
                        <option value="selesai" @selected($filters['status'] === 'selesai')>{{ __('Selesai') }}</option>
                    </select>
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-bold text-onyx dark:text-fern">{{ __('Dari Tanggal') }}</span>
                    <input
                        type="date"
                        name="from"
                        value="{{ $filters['from'] }}"
                        class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none"
                    >
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-bold text-onyx dark:text-fern">{{ __('Sampai Tanggal') }}</span>
                    <input
                        type="date"
                        name="to"
                        value="{{ $filters['to'] }}"
                        class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none"
                    >
                </label>
                <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-1">
                    <button type="submit" class="flex-1 sm:flex-none rounded-xl bg-sprout hover:bg-sprout/90 px-5 py-2.5 text-sm font-extrabold text-forest shadow-sm transition cursor-pointer">
                        {{ __('Filter') }}
                    </button>
                    @if (array_filter($filters))
                        <a href="{{ route('doctor.screenings.index') }}" class="flex-1 sm:flex-none text-center rounded-xl border border-onyx/15 dark:border-fern/25 px-4 py-2.5 text-sm font-bold text-onyx dark:text-bone hover:border-sprout transition">
                            {{ __('Reset') }}
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1040px] text-center text-sm">
                <thead class="border-b border-onyx/10 dark:border-fern/20 bg-bone/60 dark:bg-forest/70 text-[11px] font-extrabold uppercase tracking-wider text-sage dark:text-fern">
                    <tr>
                        <th class="whitespace-nowrap px-3 py-3">{{ __('Tanggal & Waktu') }}</th>
                        <th class="whitespace-nowrap px-3 py-3">{{ __('Nama Pasien') }}</th>
                        <th class="whitespace-nowrap px-3 py-3">{{ __('NIK & Info') }}</th>
                        <th class="whitespace-nowrap px-3 py-3">{{ __('No. BPJS') }}</th>
                        <th class="whitespace-nowrap px-3 py-3">{{ __('No. WhatsApp') }}</th>
                        <th class="whitespace-nowrap px-3 py-3 min-w-[160px]">{{ __('Keluhan') }}</th>
                        <th class="whitespace-nowrap px-3 py-3">{{ __('Durasi') }}</th>
                        <th class="whitespace-nowrap px-3 py-3">{{ __('Waktu Balas') }}</th>
                        <th class="whitespace-nowrap px-3 py-3">{{ __('Status') }}</th>
                        <th class="whitespace-nowrap px-3 py-3">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-onyx/10 dark:divide-fern/15">
                    @forelse ($screenings as $screening)
                        @php
                            $ans = is_array($screening->answers) ? $screening->answers : [];
                            $rowName = ! empty($ans['patient_name']) ? $ans['patient_name'] : ($screening->patient?->name ?? __('Anonim'));
                            $rowNik = ! empty($ans['patient_nik']) ? $ans['patient_nik'] : ($screening->patient?->nik ?? '—');
                            $isOtherPatient = ($ans['patient_type'] ?? 'self') === 'other';
                            $rowBpjs = array_key_exists('patient_bpjs', $ans)
                                ? ($ans['patient_bpjs'] ?: '—')
                                : ($isOtherPatient ? '—' : ($screening->patient?->bpjs ?: '—'));
                            $rowGender = ! empty($ans['patient_gender']) ? $ans['patient_gender'] : match (strtolower((string) $screening->patient?->gender)) {
                                'l', 'laki-laki' => 'Laki-laki',
                                'p', 'perempuan' => 'Perempuan',
                                default => '—',
                            };
                            $rowAge = array_key_exists('patient_age', $ans) && $ans['patient_age'] !== null
                                ? $ans['patient_age'] . ' ' . __('th')
                                : ($screening->patient?->birth_date ? (now()->year - $screening->patient->birth_date->year) . ' ' . __('th') : '—');
                            $rowPhone = $screening->normalizedPhone();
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

                            $statusClasses = match ($screening->status) {
                                'sedang_dibalas' => 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300',
                                'selesai' => 'bg-emerald-100 text-emerald-700 dark:bg-moss dark:text-sprout',
                                default => 'bg-bone text-onyx dark:bg-forest dark:text-fern',
                            };
                        @endphp
                        <tr class="transition hover:bg-bone/40 dark:hover:bg-white/[0.03]" data-screening-row="{{ $screening->id }}">
                            <td class="whitespace-nowrap px-3 py-3.5 align-middle">
                                <span class="block font-bold text-onyx dark:text-white text-xs">{{ $screening->created_at->format('d M Y') }}</span>
                                <span class="block text-[11px] text-sage dark:text-fern">{{ $screening->created_at->format('H:i') }} WIB</span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3.5 align-middle text-xs font-bold text-onyx dark:text-white">
                                {{ $rowName }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-3.5 align-middle text-xs">
                                <span class="block font-mono text-sage dark:text-fern">{{ $rowNik }}</span>
                                <span class="mt-0.5 block text-onyx/80 dark:text-bone">{{ $rowGender !== '—' ? __($rowGender) : '—' }} &middot; {{ $rowAge }}</span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3.5 align-middle font-mono text-xs text-onyx/85 dark:text-bone">
                                {{ $rowBpjs }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-3.5 align-middle font-mono text-xs">
                                @if ($rowPhone)
                                    <span class="font-bold text-verdant dark:text-sprout">{{ $rowPhone }}</span>
                                @else
                                    <span class="text-sage dark:text-fern">{{ __('Belum diisi') }}</span>
                                @endif
                            </td>
                            <td class="max-w-[200px] px-3 py-3.5 align-middle text-xs leading-5">
                                @if ($complaintText)
                                    @php
                                        $isLongComplaint = str_contains($complaintText, "\n") || mb_strlen($complaintText) > 38;
                                    @endphp
                                    <p class="text-onyx/90 dark:text-bone {{ $isLongComplaint ? 'line-clamp-1' : '' }}">{{ $complaintText }}</p>
                                    @if ($isLongComplaint)
                                        <button
                                            type="button"
                                            @click="detailModal = {
                                                open: true,
                                                name: @js($rowName),
                                                nik: @js($rowNik),
                                                bpjs: @js($rowBpjs),
                                                phone: @js($rowPhone ?: __('Belum diisi')),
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
                                    <p class="text-onyx/90 dark:text-bone">—</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-3 py-3.5 align-middle text-xs font-semibold text-sage dark:text-fern">
                                {{ $durationText ? __($durationText) : '—' }}
                            </td>
                            <td class="whitespace-nowrap px-3 py-3.5 align-middle text-xs">
                                @php
                                    $replyDuration = $screening->formattedResponseDuration();
                                @endphp
                                @if ($replyDuration)
                                    <span class="inline-flex items-center rounded-full bg-emerald-100 dark:bg-moss px-2.5 py-1 text-[11px] font-extrabold text-emerald-700 dark:text-sprout">
                                        {{ $replyDuration }}
                                    </span>
                                    <span class="mt-1 block text-[10px] text-sage dark:text-fern">
                                        {{ $screening->replied_at->format('d M, H:i') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-bone dark:bg-forest px-2.5 py-1 text-[11px] font-bold text-sage dark:text-fern">
                                        {{ __('Belum dibalas') }}
                                    </span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-3 py-3.5 align-middle">
                                <span class="status-pill {{ $statusClasses }}">
                                    {{ __($screening->statusLabel()) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-3 py-3.5 align-middle">
                                <div class="flex items-center justify-center gap-1.5">
                                    @if ($screening->status !== 'selesai')
                                        <button
                                            type="button"
                                            onclick="replyScreeningViaWa(this, '{{ route('doctor.screenings.reply', $screening) }}')"
                                            class="inline-flex items-center gap-1 rounded-xl bg-sprout hover:bg-sprout/90 px-3 py-1.5 text-xs font-extrabold text-forest shadow-sm transition cursor-pointer"
                                        >
                                            <x-icon name="message-circle" class="size-3.5" />
                                            <span>{{ __('Balas') }}</span>
                                        </button>

                                        @if ($screening->status === 'sedang_dibalas')
                                            <form method="POST" action="{{ route('doctor.screenings.complete', $screening) }}">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center gap-1 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-3 py-1.5 text-xs font-extrabold text-white shadow-sm transition cursor-pointer"
                                                >
                                                    <x-icon name="circle-check" class="size-3.5" />
                                                    <span>{{ __('Selesai') }}</span>
                                                </button>
                                            </form>
                                        @else
                                            <button
                                                type="button"
                                                disabled
                                                title="{{ __('Klik Lanjut Balas WA terlebih dahulu agar status menjadi Sedang Dibalas') }}"
                                                class="inline-flex items-center gap-1 rounded-xl bg-onyx/10 dark:bg-forest/80 px-3 py-1.5 text-xs font-bold text-sage dark:text-fern/60 cursor-not-allowed"
                                            >
                                                <x-icon name="circle-check" class="size-3.5" />
                                                <span>{{ __('Selesai') }}</span>
                                            </button>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center gap-1 text-xs font-extrabold text-verdant dark:text-sprout">
                                            <x-icon name="circle-check" class="size-4" />
                                            {{ __('Terselesaikan') }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-6 py-12 text-center">
                                <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-bone dark:bg-forest text-sage dark:text-fern">
                                    <x-icon name="clipboard-heart" class="size-6" />
                                </span>
                                <p class="mt-3 font-bold text-onyx dark:text-white">{{ __('Belum ada data hasil skrining pasien') }}</p>
                                <p class="mt-1 text-xs text-sage dark:text-fern">{{ __('Data hasil skrining yang sesuai filter akan tampil di sini.') }}</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-col items-center justify-center gap-3 border-t border-onyx/10 dark:border-fern/20 px-5 py-4 text-center text-xs text-sage dark:text-fern">
            <div class="flex flex-wrap items-center justify-center gap-3">
                <form method="GET" action="{{ route('doctor.screenings.index') }}" class="inline-flex items-center gap-2">
                    @foreach (array_filter($filters) as $k => $v)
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

    {{-- Pop-Up Preview Ekspor (Excel & PDF) --}}
    <div
        x-show="showPreviewModal"
        x-cloak
        @keydown.escape.window="showPreviewModal = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-3 backdrop-blur-sm sm:p-6"
        role="dialog"
        aria-modal="true"
        aria-labelledby="exportPreviewModalTitle"
    >
        <div
            @click.outside="showPreviewModal = false"
            x-transition
            class="flex flex-col w-full max-w-[1280px] h-[90vh] overflow-hidden rounded-[28px] border border-emerald-200/30 bg-white dark:bg-[#1a2d1d] shadow-2xl"
        >
            {{-- Header Modal Preview --}}
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between bg-[#1e4d43] px-5 py-4 text-white">
                <div>
                    <p class="text-[10px] font-mono font-bold uppercase tracking-widest text-sprout">
                        {{ __('Preview Dokumen') }}
                    </p>
                    <h2 id="exportPreviewModalTitle" class="text-base sm:text-lg font-display font-black tracking-tight" x-text="previewMode === 'excel' ? @js(__('Preview Ekspor Excel (.xls)')) : @js(__('Preview Ekspor PDF'))"></h2>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <template x-if="previewMode === 'excel'">
                        <a
                            href="{{ route('doctor.screenings.export', array_filter($filters)) }}"
                            class="inline-flex items-center gap-2 rounded-xl bg-sprout hover:bg-sprout/90 px-4 py-2 text-xs font-extrabold text-forest shadow-sm transition"
                        >
                            <x-icon name="download" class="size-4" />
                            <span>{{ __('Unduh Excel (.xls)') }}</span>
                        </a>
                    </template>

                    <template x-if="previewMode === 'pdf'">
                        <button
                            type="button"
                            onclick="document.getElementById('exportPreviewFrame')?.contentWindow?.print()"
                            class="inline-flex items-center gap-2 rounded-xl bg-sprout hover:bg-sprout/90 px-4 py-2 text-xs font-extrabold text-forest shadow-sm transition cursor-pointer"
                        >
                            <x-icon name="printer" class="size-4" />
                            <span>{{ __('Cetak / Simpan PDF') }}</span>
                        </button>
                    </template>

                    <button
                        type="button"
                        @click="showPreviewModal = false"
                        class="inline-flex items-center gap-1.5 rounded-xl border border-white/30 hover:bg-white/10 px-3.5 py-2 text-xs font-bold text-white transition cursor-pointer"
                    >
                        <x-icon name="x" class="size-4" />
                        <span>{{ __('Tutup') }}</span>
                    </button>
                </div>
            </div>

            {{-- Iframe Preview Dokumen --}}
            <div class="flex-1 bg-[#f4f9f7] overflow-hidden">
                <iframe
                    id="exportPreviewFrame"
                    :src="showPreviewModal ? @js(route('doctor.screenings.export.preview', array_merge(array_filter($filters), ['embed' => 1]))) : ''"
                    class="w-full h-full border-0"
                    title="{{ __('Preview Ekspor Laporan Skrining') }}"
                ></iframe>
            </div>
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
        aria-labelledby="doctorComplaintDetailModalTitle"
    >
        <div
            @click.outside="detailModal.open = false"
            x-transition
            class="w-full max-w-lg rounded-[28px] border border-onyx/15 dark:border-fern/25 bg-bone dark:bg-[#1a2d1d] p-6 shadow-2xl space-y-4"
        >
            <div class="flex items-start justify-between gap-4 border-b border-onyx/10 dark:border-fern/20 pb-3.5">
                <div>
                    <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-verdant dark:text-sprout" x-text="detailModal.date"></span>
                    <h2 id="doctorComplaintDetailModalTitle" class="mt-0.5 text-lg font-display font-black text-onyx dark:text-white">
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

            <div class="grid gap-3 rounded-2xl border border-onyx/10 dark:border-fern/20 bg-white dark:bg-forest/60 p-4 text-xs sm:grid-cols-2">
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-sage dark:text-fern">{{ __('Nama Pasien') }}</span>
                    <strong class="mt-0.5 block text-onyx dark:text-white" x-text="detailModal.name"></strong>
                </div>
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-sage dark:text-fern">NIK</span>
                    <strong class="mt-0.5 block font-mono text-onyx dark:text-white" x-text="detailModal.nik"></strong>
                </div>
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-sage dark:text-fern">{{ __('No. BPJS') }}</span>
                    <strong class="mt-0.5 block font-mono text-onyx dark:text-white" x-text="detailModal.bpjs"></strong>
                </div>
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-sage dark:text-fern">{{ __('No. WhatsApp') }}</span>
                    <strong class="mt-0.5 block font-mono text-verdant dark:text-sprout" x-text="detailModal.phone"></strong>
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

<script>
    async function replyScreeningViaWa(button, url) {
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
                alert(data.message || @js(__('Gagal memperbarui status skrining.')));
                return;
            }

            window.open(data.wa_url, '_blank', 'noopener');
            window.location.reload();
        } catch (error) {
            alert(@js(__('Terjadi kesalahan jaringan. Silakan coba lagi.')));
        } finally {
            button.disabled = false;
            button.classList.remove('opacity-70');
        }
    }
</script>
@endsection
