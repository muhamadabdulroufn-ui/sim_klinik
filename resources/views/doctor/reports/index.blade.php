@extends('layouts.dashboard')

@section('title', 'Laporan & Ekspor Data')
@section('description', 'Rekap data dan hasil skrining untuk analisis medis')

@section('content')
<div x-data="{ tab: 'screening', format: 'xlsx', dateFrom: '', dateTo: '' }">
    {{-- Header --}}
    <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-bold text-[#0f8a7e]">Laporan analitik</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight">Rekap Data Klinik</h2>
            <p class="mt-1 text-sm text-slate-500">Pilih jenis laporan, periode, dan format ekspor yang diinginkan.</p>
        </div>
    </div>

    {{-- Tab selector --}}
    <div class="mt-7 flex gap-2 overflow-x-auto rounded-xl border border-slate-200 bg-white p-1.5 dark:border-slate-700 dark:bg-slate-900">
        <button @click="tab = 'screening'" :class="tab === 'screening' ? 'bg-[#0f8a7e] text-white shadow-lg shadow-[#0f8a7e]/20' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'" class="rounded-lg px-4 py-2.5 text-sm font-extrabold transition">
            <x-icon name="clipboard-heart" class="inline size-4" /> Hasil Skrining
        </button>
        <button @click="tab = 'queues'" :class="tab === 'queues' ? 'bg-[#0f8a7e] text-white shadow-lg shadow-[#0f8a7e]/20' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'" class="rounded-lg px-4 py-2.5 text-sm font-extrabold transition">
            <x-icon name="list-ordered" class="inline size-4" /> Kunjungan Pasien
        </button>
        <button @click="tab = 'records'" :class="tab === 'records' ? 'bg-[#0f8a7e] text-white shadow-lg shadow-[#0f8a7e]/20' : 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800'" class="rounded-lg px-4 py-2.5 text-sm font-extrabold transition">
            <x-icon name="activity" class="inline size-4" /> Rekam Medis
        </button>
    </div>

    {{-- Filter & Export --}}
    <div class="mt-5 soft-card p-5 sm:p-7">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
            <label class="block flex-1"><span class="form-label">Dari tanggal</span><input type="date" x-model="dateFrom" name="date_from" class="form-input"></label>
            <label class="block flex-1"><span class="form-label">Sampai tanggal</span><input type="date" x-model="dateTo" name="date_to" class="form-input"></label>
            <label class="block w-full sm:w-40"><span class="form-label">Format</span>
                <select x-model="format" class="form-input">
                    <option value="xlsx">Excel (.xlsx)</option>
                    <option value="pdf">PDF</option>
                    <option value="csv">CSV</option>
                </select>
            </label>
            <a :href="`{{ url('/dokter/laporan/export') }}?type=${tab}&format=${format}&from=${dateFrom}&to=${dateTo}`" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0f8a7e] px-5 py-3 font-extrabold text-white hover:bg-[#0c756b]"><x-icon name="arrow-up-right" class="size-4" /> Ekspor</a>
        </div>
    </div>

    {{-- Screening data preview --}}
    <section x-show="tab === 'screening'" class="mt-5 soft-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">
            <div><h3 class="font-extrabold">Pratinjau Hasil Skrining</h3><p class="mt-1 text-xs text-slate-500">Data skrining kegawatdaruratan pasien</p></div>
            <span class="rounded-full bg-teal-50 px-3 py-1.5 text-xs font-extrabold text-[#0f8a7e] dark:bg-teal-950">{{ $screeningCount ?? 0 }} data</span>
        </div>
        <div class="overflow-x-auto"><table class="w-full min-w-[700px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900"><tr><th class="px-5 py-4">Tanggal</th><th class="px-5 py-4">Pasien</th><th class="px-5 py-4">Hasil</th><th class="px-5 py-4">Arahan</th><th class="px-5 py-4">Detail</th></tr></thead><tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse ($screenings ?? [] as $screening)
                <tr>
                    <td class="px-5 py-4 text-slate-500">{{ $screening->created_at->format('d M Y H:i') }}</td>
                    <td class="px-5 py-4 font-semibold">{{ $screening->patient?->name ?? '—' }}</td>
                    <td class="px-5 py-4">
                        @if ($screening->is_emergency)
                            <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-extrabold text-red-700 dark:bg-red-950 dark:text-red-300">Darurat</span>
                        @else
                            <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-extrabold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">Normal</span>
                        @endif
                    </td>
                    <td class="max-w-[200px] px-5 py-4 text-sm text-slate-500">{{ $screening->recommendation }}</td>
                    <td class="px-5 py-4"><button class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold dark:border-slate-700">Lihat</button></td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada data skrining pada periode ini.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>

    {{-- Queue data preview --}}
    <section x-show="tab === 'queues'" x-cloak class="mt-5 soft-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">
            <div><h3 class="font-extrabold">Pratinjau Kunjungan Pasien</h3><p class="mt-1 text-xs text-slate-500">Data antrean dan kunjungan klinik</p></div>
            <span class="rounded-full bg-teal-50 px-3 py-1.5 text-xs font-extrabold text-[#0f8a7e] dark:bg-teal-950">{{ $queueCount ?? 0 }} data</span>
        </div>
        <div class="overflow-x-auto"><table class="w-full min-w-[700px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900"><tr><th class="px-5 py-4">Tanggal</th><th class="px-5 py-4">No.</th><th class="px-5 py-4">Pasien</th><th class="px-5 py-4">Keluhan</th><th class="px-5 py-4">Status</th></tr></thead><tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse ($queues ?? [] as $queue)
                <tr>
                    <td class="px-5 py-4 text-slate-500">{{ $queue->date->format('d M Y') }}</td>
                    <td class="px-5 py-4 font-extrabold text-[#0f8a7e]">{{ $queue->number }}</td>
                    <td class="px-5 py-4 font-semibold">{{ $queue->patient?->name ?? '—' }}</td>
                    <td class="max-w-[220px] px-5 py-4 text-slate-500">{{ Str::limit($queue->complaint, 50) }}</td>
                    <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-extrabold {{ $queue->status === 'selesai' ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300' }}">{{ ucfirst($queue->status) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada data kunjungan pada periode ini.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>

    {{-- Medical records preview --}}
    <section x-show="tab === 'records'" x-cloak class="mt-5 soft-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-5 dark:border-slate-800 sm:px-6">
            <div><h3 class="font-extrabold">Pratinjau Rekam Medis</h3><p class="mt-1 text-xs text-slate-500">Data rekam medis yang telah dibuat</p></div>
            <span class="rounded-full bg-teal-50 px-3 py-1.5 text-xs font-extrabold text-[#0f8a7e] dark:bg-teal-950">{{ $recordCount ?? 0 }} data</span>
        </div>
        <div class="overflow-x-auto"><table class="w-full min-w-[700px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900"><tr><th class="px-5 py-4">Tanggal</th><th class="px-5 py-4">Pasien</th><th class="px-5 py-4">Diagnosis</th><th class="px-5 py-4">Terapi</th><th class="px-5 py-4">Dokter</th></tr></thead><tbody class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse ($records ?? [] as $record)
                <tr>
                    <td class="px-5 py-4 text-slate-500">{{ $record->created_at->format('d M Y') }}</td>
                    <td class="px-5 py-4 font-semibold">{{ $record->patient?->name ?? '—' }}</td>
                    <td class="px-5 py-4 font-semibold">{{ $record->diagnosis }}</td>
                    <td class="max-w-[200px] px-5 py-4 text-slate-500">{{ Str::limit($record->therapy, 40) }}</td>
                    <td class="px-5 py-4 text-slate-500">{{ $record->doctor?->name ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada rekam medis pada periode ini.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>

    {{-- Info disclaimer --}}
    <div class="mt-5 rounded-xl bg-slate-50 p-4 text-xs leading-5 text-slate-500 dark:bg-slate-800 dark:text-slate-400">
        <x-icon name="info" class="mb-0.5 inline size-3.5" /> Data yang diekspor bersifat rahasia medis. Pastikan file disimpan sesuai ketentuan perlindungan data pasien yang berlaku.
    </div>
</div>
@endsection
