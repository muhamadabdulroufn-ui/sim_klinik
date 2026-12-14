<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Preview Ekspor Laporan Skrining') }} — Klinik Pratama UNUSA</title>
    @vite(['resources/css/app.css'])
    <style>
        body {
            background-color: #f4f9f7;
            color: #1e2f2b;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        @page {
            size: A4 landscape;
            margin: 12mm;
        }
        @media print {
            body {
                background-color: #ffffff !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
            .print-sheet {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
            thead {
                display: table-header-group;
            }
            tr {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="min-h-screen {{ request()->boolean('embed') ? 'p-3 sm:p-4 bg-white' : 'py-6 px-4 sm:px-6' }}">
    @if (!request()->boolean('embed'))
    {{-- Toolbar Aksi (Disembunyikan saat cetak / simpan PDF / mode embed modal) --}}
    <div class="no-print mx-auto mb-5 max-w-[1280px] rounded-[24px] bg-[#1e4d43] px-5 py-4 text-white shadow-lg flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-[11px] font-mono uppercase tracking-widest text-[#68ef3f] font-bold">
                {{ __('Preview Dokumen') }}
            </p>
            <h1 class="text-base sm:text-lg font-extrabold tracking-tight">
                {{ __('Preview Ekspor Laporan Skrining') }} ({{ $rows->count() }} {{ __('Data') }})
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a
                href="{{ route('doctor.screenings.export', array_filter($filters)) }}"
                class="inline-flex items-center gap-2 rounded-xl bg-[#68ef3f] hover:bg-[#5ae033] px-4 py-2.5 text-xs font-extrabold text-[#122314] shadow-sm transition"
            >
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                </svg>
                <span>{{ __('Unduh Excel (.xls)') }}</span>
            </a>

            <button
                type="button"
                onclick="window.print()"
                class="inline-flex items-center gap-2 rounded-xl bg-white hover:bg-emerald-50 px-4 py-2.5 text-xs font-extrabold text-[#1e4d43] shadow-sm transition cursor-pointer"
            >
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                </svg>
                <span>{{ __('Cetak / Simpan PDF') }}</span>
            </button>

            <a
                href="{{ route('doctor.screenings.index', array_filter($filters)) }}"
                class="inline-flex items-center gap-1.5 rounded-xl border border-white/30 hover:bg-white/10 px-4 py-2.5 text-xs font-bold text-white transition"
            >
                {{ __('Kembali') }}
            </a>
        </div>
    </div>
    @endif

    {{-- Lembar Dokumen Preview (Tampilan Identik Excel & PDF) --}}
    <div class="print-sheet mx-auto max-w-[1280px] overflow-hidden rounded-[24px] border border-[#c9e2cf] bg-white shadow-xl">
        {{-- Header Dokumen --}}
        <div class="bg-[#1e4d43] px-6 py-5 text-white flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3.5">
                <div class="size-12 shrink-0 rounded-2xl bg-white/10 p-2 flex items-center justify-center">
                    <x-clinic-logo iconClass="size-8 text-[#68ef3f]" />
                </div>
                <div>
                    <h2 class="text-lg sm:text-xl font-black tracking-tight">KLINIK PRATAMA UNUSA</h2>
                    <p class="text-xs sm:text-sm text-emerald-100">{{ __('Laporan Hasil Skrining Keluhan Pasien') }}</p>
                </div>
            </div>
            <div class="text-xs text-emerald-100 sm:text-right space-y-0.5">
                <p><strong>{{ __('Dicetak oleh') }}:</strong> dr. {{ $doctorName }}</p>
                <p><strong>{{ __('Tanggal Cetak') }}:</strong> {{ $generatedAt->format('d M Y, H:i') }} WIB</p>
            </div>
        </div>

        {{-- Garis Aksen Palet Sistem --}}
        <div class="h-1.5 w-full bg-[#68ef3f]"></div>

        {{-- Info Filter Aktif --}}
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#c9e2cf] bg-[#eef7ee] px-6 py-3 text-xs text-[#1e2f2b]">
            <div>
                <strong>{{ __('Periode') }}:</strong>
                {{ !empty($filters['from']) ? $filters['from'] : __('Awal') }}
                &ndash;
                {{ !empty($filters['to']) ? $filters['to'] : __('Sekarang') }}
                @if (!empty($filters['status']))
                    &nbsp;|&nbsp;
                    <strong>{{ __('Status') }}:</strong> {{ ucfirst(str_replace('_', ' ', $filters['status'])) }}
                @endif
                @if (!empty($filters['q']))
                    &nbsp;|&nbsp;
                    <strong>{{ __('Pencarian') }}:</strong> "{{ $filters['q'] }}"
                @endif
            </div>
            <div>
                <strong>{{ __('Total Data') }}:</strong> {{ $rows->count() }} {{ __('Data') }}
            </div>
        </div>

        {{-- Tabel Data --}}
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-center text-xs">
                <thead>
                    <tr class="bg-[#1e4d43] text-white">
                        <th class="border border-[#14362f] px-2.5 py-3 font-bold">No</th>
                        <th class="border border-[#14362f] px-3 py-3 font-bold whitespace-nowrap">{{ __('Tanggal') }}</th>
                        <th class="border border-[#14362f] px-3 py-3 font-bold whitespace-nowrap">{{ __('Waktu') }}</th>
                        <th class="border border-[#14362f] px-3 py-3 font-bold whitespace-nowrap">{{ __('Nama Pasien') }}</th>
                        <th class="border border-[#14362f] px-3 py-3 font-bold whitespace-nowrap">NIK</th>
                        <th class="border border-[#14362f] px-3 py-3 font-bold whitespace-nowrap">{{ __('No. BPJS') }}</th>
                        <th class="border border-[#14362f] px-3 py-3 font-bold whitespace-nowrap">{{ __('Jenis Kelamin') }}</th>
                        <th class="border border-[#14362f] px-2.5 py-3 font-bold whitespace-nowrap">{{ __('Usia') }}</th>
                        <th class="border border-[#14362f] px-3 py-3 font-bold whitespace-nowrap">{{ __('No. WhatsApp') }}</th>
                        <th class="border border-[#14362f] px-3 py-3 font-bold min-w-[200px]">{{ __('Keluhan') }}</th>
                        <th class="border border-[#14362f] px-3 py-3 font-bold whitespace-nowrap">{{ __('Durasi') }}</th>
                        <th class="border border-[#14362f] px-3 py-3 font-bold whitespace-nowrap">{{ __('Status') }}</th>
                        <th class="border border-[#14362f] px-3 py-3 font-bold whitespace-nowrap">{{ __('Dibalas Oleh') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        @php
                            $badgeClass = match ($row['status']) {
                                'sedang_dibalas' => 'bg-amber-100 text-amber-800',
                                'selesai' => 'bg-emerald-100 text-emerald-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr class="{{ $loop->even ? 'bg-[#f4f9f7]' : 'bg-white' }}">
                            <td class="border border-[#cfe0d4] px-2.5 py-2.5">{{ $row['no'] }}</td>
                            <td class="border border-[#cfe0d4] px-3 py-2.5 whitespace-nowrap">{{ $row['date'] }}</td>
                            <td class="border border-[#cfe0d4] px-3 py-2.5 whitespace-nowrap">{{ $row['time'] }}</td>
                            <td class="border border-[#cfe0d4] px-3 py-2.5 text-left font-bold whitespace-nowrap">{{ $row['name'] }}</td>
                            <td class="border border-[#cfe0d4] px-3 py-2.5 font-mono whitespace-nowrap">{{ $row['nik'] }}</td>
                            <td class="border border-[#cfe0d4] px-3 py-2.5 font-mono whitespace-nowrap">{{ $row['bpjs'] }}</td>
                            <td class="border border-[#cfe0d4] px-3 py-2.5 whitespace-nowrap">{{ $row['gender'] !== '—' ? __($row['gender']) : '—' }}</td>
                            <td class="border border-[#cfe0d4] px-2.5 py-2.5 whitespace-nowrap">{{ $row['age'] }}</td>
                            <td class="border border-[#cfe0d4] px-3 py-2.5 font-mono whitespace-nowrap">{{ $row['phone'] }}</td>
                            <td class="border border-[#cfe0d4] px-3 py-2.5 text-left leading-relaxed">{{ $row['complaint'] }}</td>
                            <td class="border border-[#cfe0d4] px-3 py-2.5 whitespace-nowrap">{{ $row['duration'] !== '—' ? __($row['duration']) : '—' }}</td>
                            <td class="border border-[#cfe0d4] px-3 py-2.5 whitespace-nowrap">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ $badgeClass }}">
                                    {{ __($row['status_label']) }}
                                </span>
                            </td>
                            <td class="border border-[#cfe0d4] px-3 py-2.5 whitespace-nowrap">{{ $row['replied_by'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="13" class="border border-[#cfe0d4] px-4 py-10 text-center text-slate-500">
                                {{ __('Belum ada data hasil skrining pasien') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer Dokumen --}}
        <div class="border-t border-[#cfe0d4] bg-[#eef7ee] px-6 py-3 text-[11px] text-[#4b5563] flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <span>{{ __('Sistem Informasi Manajemen Klinik Pratama UNUSA') }}</span>
            <span>{{ __('Dokumen resmi hasil skrining pasien') }}</span>
        </div>
    </div>
</body>
</html>
