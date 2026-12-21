@extends('layouts.dashboard')

@section('title', 'Jadwal Praktik')
@section('description', 'Jadwal praktik mingguan Anda')

@section('content')
@php $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']; @endphp
<div class="mb-6 rounded-2xl border border-teal-100 bg-teal-50 p-5 text-sm leading-6 text-teal-950 dark:border-teal-900 dark:bg-teal-950/40 dark:text-teal-100">Jadwal praktik dikelola administrator klinik. Hubungi admin jika ada perubahan jadwal.</div>
<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
    @foreach ($dayNames as $day => $label)
        @php $daySchedules = $schedules->where('day_of_week', $day); @endphp
        <article class="soft-card p-5"><div class="flex items-center justify-between"><h2 class="font-extrabold">{{ $label }}</h2><span class="grid size-10 place-items-center rounded-xl bg-teal-50 text-[#0f8a7e] dark:bg-teal-950"><x-icon name="calendar" class="size-5" /></span></div><div class="mt-4 space-y-2">@forelse ($daySchedules as $schedule)<div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-900"><p class="font-extrabold">{{ substr($schedule->starts_at, 0, 5) }}–{{ substr($schedule->ends_at, 0, 5) }}</p><p class="mt-1 text-xs text-slate-500">{{ $schedule->room ?: 'Ruang pemeriksaan' }}</p></div>@empty<p class="rounded-xl bg-slate-50 p-3 text-sm text-slate-500 dark:bg-slate-900">Tidak ada jadwal</p>@endforelse</div></article>
    @endforeach
</div>
@endsection
