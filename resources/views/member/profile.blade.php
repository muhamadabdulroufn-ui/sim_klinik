@extends('layouts.patient')

@section('title', __('Setting Profil'))

@section('content')
<div class="mx-auto max-w-4xl space-y-8">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end justify-between pb-2">
        <div>
            <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider block mb-1">
                {{ __('Kartu Identitas Pasien') }}
            </span>
            <h1 class="text-2xl sm:text-4xl lg:text-5xl font-display font-black tracking-tight text-onyx dark:text-white">
                {{ __('Setting') }} <span class="text-verdant dark:text-sprout">{{ __('Profil Saya') }}</span>
            </h1>
        </div>
        <div class="rounded-2xl border border-onyx/10 dark:border-fern/25 bg-white dark:bg-[#1a2d1d] px-4 py-2.5 shadow-sm self-start sm:self-end">
            <span class="block text-[10px] font-bold uppercase tracking-wider text-sage dark:text-fern">{{ __('No. Rekam Medis') }}</span>
            <strong class="font-mono text-sm font-black text-verdant dark:text-sprout">{{ $user->medical_record_number ?? __('Belum Diterbitkan') }}</strong>
        </div>
    </div>

    {{-- Form Pembaruan Profil --}}
    <section class="rounded-[28px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-6 sm:p-8 shadow-sm">
        <div class="flex items-center gap-3 border-b border-onyx/10 dark:border-fern/20 pb-5">
            <span class="grid size-10 place-items-center rounded-xl bg-sproutWash dark:bg-moss text-verdant dark:text-sprout">
                <x-icon name="user" />
            </span>
            <div>
                <h2 class="font-display font-extrabold text-onyx dark:text-white">{{ __('Data Identitas Pasien') }}</h2>
                <p class="text-xs text-sage dark:text-fern">{{ __('Data ini digunakan otomatis untuk skrining, antrean, dan WhatsApp klinik.') }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('member.profile.update') }}" class="mt-6 space-y-5">
            @csrf
            @method('PUT')

            <div class="grid gap-5 sm:grid-cols-2">
                <label class="block">
                    <span class="block text-xs font-bold text-onyx dark:text-fern mb-1.5">{{ __('Nama Lengkap') }}</span>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-3 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none">
                    @error('name')<small class="form-error">{{ $message }}</small>@enderror
                </label>

                <label class="block">
                    <span class="block text-xs font-bold text-onyx dark:text-fern mb-1.5">{{ __('Email Akun') }}</span>
                    <input type="email" value="{{ $user->email }}" disabled class="w-full rounded-xl border border-onyx/10 dark:border-fern/20 bg-bone/30 dark:bg-forest/50 px-4 py-3 text-sm text-sage dark:text-fern cursor-not-allowed">
                </label>

                <label class="block">
                    <span class="block text-xs font-bold text-onyx dark:text-fern mb-1.5">{{ __('No. WhatsApp / Telepon') }}</span>
                    <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="25" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-3 text-sm font-mono text-onyx dark:text-white focus:border-sprout focus:outline-none" placeholder="{{ __('Contoh: 081234567890') }}">
                    @error('phone')<small class="form-error">{{ $message }}</small>@enderror
                </label>

                <label class="block">
                    <span class="block text-xs font-bold text-onyx dark:text-fern mb-1.5">{{ __('NIK (16 Digit Angka)') }}</span>
                    <input type="text" name="nik" value="{{ old('nik', $user->nik) }}" inputmode="numeric" minlength="16" maxlength="16" pattern="[0-9]{16}" oninput="this.value = this.value.replace(/\D/g, '').slice(0, 16)" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-3 text-sm font-mono text-onyx dark:text-white focus:border-sprout focus:outline-none" placeholder="{{ __('Masukkan 16 digit NIK') }}">
                    @error('nik')<small class="form-error">{{ $message }}</small>@enderror
                </label>

                <label class="block">
                    <span class="block text-xs font-bold text-onyx dark:text-fern mb-1.5">{{ __('No. BPJS Kesehatan') }}</span>
                    <input type="text" name="bpjs" value="{{ old('bpjs', $user->bpjs) }}" maxlength="30" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-3 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none" placeholder="{{ __('Opsional jika memiliki BPJS') }}">
                    @error('bpjs')<small class="form-error">{{ $message }}</small>@enderror
                </label>

                <label class="block">
                    <span class="block text-xs font-bold text-onyx dark:text-fern mb-1.5">{{ __('Tempat Lahir') }}</span>
                    <input type="text" name="birth_place" value="{{ old('birth_place', $user->birth_place) }}" maxlength="100" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-3 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none" placeholder="{{ __('Contoh: Surabaya') }}">
                    @error('birth_place')<small class="form-error">{{ $message }}</small>@enderror
                </label>

                <label class="block">
                    <span class="block text-xs font-bold text-onyx dark:text-fern mb-1.5">{{ __('Tanggal Lahir') }}</span>
                    <input type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}" max="{{ today()->toDateString() }}" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-3 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none">
                    @error('birth_date')<small class="form-error">{{ $message }}</small>@enderror
                </label>

                <label class="block">
                    <span class="block text-xs font-bold text-onyx dark:text-fern mb-1.5">{{ __('Jenis Kelamin') }}</span>
                    <select name="gender" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-3 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none">
                        <option value="">{{ __('Pilih jenis kelamin') }}</option>
                        <option value="L" @selected(old('gender', $user->gender) === 'L')>{{ __('Laki-laki') }}</option>
                        <option value="P" @selected(old('gender', $user->gender) === 'P')>{{ __('Perempuan') }}</option>
                    </select>
                    @error('gender')<small class="form-error">{{ $message }}</small>@enderror
                </label>

                <label class="block sm:col-span-2">
                    <span class="block text-xs font-bold text-onyx dark:text-fern mb-1.5">{{ __('Alamat Lengkap') }}</span>
                    <textarea name="address" rows="3" maxlength="500" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-4 py-3 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none" placeholder="{{ __('Alamat domisili saat ini') }}">{{ old('address', $user->address) }}</textarea>
                    @error('address')<small class="form-error">{{ $message }}</small>@enderror
                </label>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-2">
                <button type="submit" class="rounded-2xl bg-sprout hover:bg-sprout/90 px-6 py-3 text-sm font-extrabold text-forest shadow-md transition cursor-pointer">
                    {{ __('Simpan Perubahan Profil') }}
                </button>
                <a href="{{ route('member.dashboard') }}" class="rounded-2xl border border-onyx/15 dark:border-fern/25 px-5 py-3 text-sm font-bold text-onyx dark:text-bone hover:border-sprout">
                    {{ __('Kembali ke Dashboard') }}
                </a>
            </div>
        </form>
    </section>
</div>
@endsection
