@extends('layouts.dashboard')

@section('title', 'Jam Pelayanan')
@section('description', 'Atur jadwal buka klinik yang tampil pada website')

@section('content')
@php
    $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $defaults = [0 => [null, null, true], 1 => ['08:00', '20:00', false], 2 => ['08:00', '20:00', false], 3 => ['08:00', '20:00', false], 4 => ['08:00', '20:00', false], 5 => ['08:00', '20:00', false], 6 => ['08:00', '14:00', false]];
@endphp
<form method="POST" action="{{ route('admin.opening-hours.update') }}" class="soft-card max-w-4xl p-5 sm:p-8">
    @csrf @method('PUT')
    <div class="mb-6"><h2 class="text-lg font-extrabold">Jadwal mingguan</h2><p class="mt-1 text-sm text-slate-500">Jam yang disimpan akan langsung terlihat pada halaman publik.</p></div>
    <div class="space-y-3">
        @foreach ($days as $day => $label)
            @php $hour = $hours->get($day); @endphp
            <div class="grid items-center gap-3 rounded-2xl bg-slate-50 p-4 dark:bg-slate-900 sm:grid-cols-[1fr_1fr_1fr_auto]">
                <input type="hidden" name="hours[{{ $day }}][day_of_week]" value="{{ $day }}">
                <span class="font-extrabold">{{ $label }}</span>
                <label class="block"><span class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-500">Buka</span><input type="time" name="hours[{{ $day }}][opens_at]" value="{{ old("hours.$day.opens_at", $hour?->opens_at ? substr($hour->opens_at, 0, 5) : $defaults[$day][0]) }}" class="form-input"></label>
                <label class="block"><span class="mb-1 block text-[10px] font-bold uppercase tracking-wider text-slate-500">Tutup</span><input type="time" name="hours[{{ $day }}][closes_at]" value="{{ old("hours.$day.closes_at", $hour?->closes_at ? substr($hour->closes_at, 0, 5) : $defaults[$day][1]) }}" class="form-input"></label>
                <label class="flex items-center gap-2 text-sm font-bold"><input type="checkbox" name="hours[{{ $day }}][is_closed]" value="1" @checked(old("hours.$day.is_closed", $hour?->is_closed ?? $defaults[$day][2])) class="size-4 rounded border-slate-300 text-[#0f8a7e]"> Tutup</label>
            </div>
        @endforeach
    </div>
    @error('hours.*.closes_at')<small class="form-error">{{ $message }}</small>@enderror
    <button class="mt-6 rounded-xl bg-[#0f8a7e] px-6 py-3 font-extrabold text-white">Simpan jadwal</button>
</form>
@endsection
