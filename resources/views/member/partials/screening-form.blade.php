@php
    $user = auth()->user();
    $ownerAge = $user->birth_date ? (now()->year - $user->birth_date->year) : null;
    $ownerGender = match (strtolower((string) $user->gender)) {
        'l', 'laki-laki' => __('Laki-laki'),
        'p', 'perempuan' => __('Perempuan'),
        default => $user->gender ? ucfirst($user->gender) : '—',
    };
    $waNumber = $whatsappNumber ?? \App\Models\Setting::get('whatsapp_number', '6281234567890');
    $isModal = $isModal ?? false;
    $redirectTo = $redirectTo ?? ($isModal ? 'dashboard' : 'history');
@endphp

<div x-data="unifiedScreeningForm()" class="space-y-5">
    <form x-ref="screeningForm" method="POST" action="{{ route('member.screening.store') }}" class="space-y-5" @submit="if (!validateBeforeSubmit()) { $event.preventDefault(); }">
        @csrf
        @if ($redirectTo === 'dashboard')
            <input type="hidden" name="from_modal" value="1">
        @endif
        <input type="hidden" name="patient_type" :value="patientType">

        {{-- 1. Data Pasien (Opsi Diri Sendiri / Pasien Lain) --}}
        <div class="rounded-2xl border border-onyx/10 dark:border-fern/20 bg-bone/70 dark:bg-forest/70 p-4 sm:p-5 space-y-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between border-b border-onyx/10 dark:border-fern/20 pb-3">
                <div class="flex items-center gap-2.5">
                    <span class="grid size-8 place-items-center rounded-lg bg-sproutWash dark:bg-moss text-verdant dark:text-sprout">
                        <x-icon name="user" class="size-4" />
                    </span>
                    <div>
                        <h3 class="text-base font-extrabold text-onyx dark:text-white">{{ __('Data Pasien') }}</h3>
                        <p x-show="patientType === 'other'" x-cloak class="text-xs text-sage dark:text-fern">{{ __('Isi data pasien lain (tanpa No. BPJS pemilik akun)') }}</p>
                    </div>
                </div>

                {{-- Toggle Opsi Diri Sendiri / Daftarkan Pasien Lain --}}
                <div class="flex w-full sm:w-auto sm:inline-flex rounded-xl bg-white dark:bg-[#1a2d1d] p-1 border border-onyx/10 dark:border-fern/25">
                    <button
                        type="button"
                        @click="patientType = 'self'"
                        :class="patientType === 'self' ? 'bg-sprout text-forest font-extrabold shadow-xs' : 'text-sage dark:text-fern hover:text-onyx dark:hover:text-white font-semibold'"
                        class="flex-1 sm:flex-none rounded-lg px-3 py-2 text-xs sm:text-sm transition cursor-pointer whitespace-nowrap"
                    >
                        {{ __('Diri Sendiri') }}
                    </button>
                    <button
                        type="button"
                        @click="patientType = 'other'"
                        :class="patientType === 'other' ? 'bg-sprout text-forest font-extrabold shadow-xs' : 'text-sage dark:text-fern hover:text-onyx dark:hover:text-white font-semibold'"
                        class="flex-1 sm:flex-none rounded-lg px-3 py-2 text-xs sm:text-sm transition cursor-pointer whitespace-nowrap"
                    >
                        {{ __('Daftarkan Pasien Lain') }}
                    </button>
                </div>
            </div>

            {{-- Mode 1: Data Pemilik Akun (Otomatis) --}}
            <dl x-show="patientType === 'self'" class="grid grid-cols-2 gap-3.5 sm:gap-4 text-center text-xs sm:text-sm sm:grid-cols-3 lg:grid-cols-[1fr_1.4fr_1fr_1fr_0.8fr] items-start">
                <div class="col-span-2 sm:col-span-1">
                    <dt class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-sage dark:text-fern">{{ __('Nama Lengkap') }}</dt>
                    <dd class="mt-0.5 font-extrabold text-onyx dark:text-white break-words">{{ $user->name }}</dd>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <dt class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-sage dark:text-fern">NIK</dt>
                    <dd class="mt-0.5 font-mono font-semibold text-onyx dark:text-bone break-all sm:whitespace-nowrap">{{ $user->nik ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-sage dark:text-fern">{{ __('Jenis Kelamin') }}</dt>
                    <dd class="mt-0.5 font-semibold text-onyx dark:text-bone whitespace-nowrap">{{ $ownerGender }}</dd>
                </div>
                <div>
                    <dt class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-sage dark:text-fern">{{ __('No. BPJS') }}</dt>
                    <dd class="mt-0.5 font-semibold text-onyx dark:text-bone break-all sm:whitespace-nowrap">{{ $user->bpjs ?? __('Tidak terdaftar') }}</dd>
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <dt class="text-[11px] sm:text-xs font-bold uppercase tracking-wider text-sage dark:text-fern">{{ __('Usia') }}</dt>
                    <dd class="mt-0.5 font-bold text-verdant dark:text-sprout whitespace-nowrap">
                        {{ $ownerAge !== null ? $ownerAge . ' ' . __('tahun') : '—' }}
                    </dd>
                </div>
            </dl>

            {{-- Mode 2: Daftarkan Pasien Lain (Hanya Nama, NIK, Tgl Lahir/Usia, Jenis Kelamin — Tanpa No. BPJS Pemilik Akun) --}}
            <div x-show="patientType === 'other'" x-cloak class="space-y-3">
                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="block">
                        <span class="block text-sm font-bold text-onyx dark:text-fern mb-1">{{ __('Nama Pasien') }} <span class="text-rose-500">*</span></span>
                        <input type="text" name="other_name" x-model="otherName" :required="patientType === 'other'" maxlength="255" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-white dark:bg-forest px-3.5 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none" placeholder="{{ __('Nama lengkap pasien') }}">
                        @error('other_name')<small class="form-error">{{ $message }}</small>@enderror
                    </label>

                    <label class="block">
                        <span class="block text-sm font-bold text-onyx dark:text-fern mb-1">
                            {{ __('NIK (16 Digit)') }} <span class="text-rose-500">*</span>
                            <span class="ml-1 font-mono text-xs" :class="otherNik.length === 16 ? 'text-verdant dark:text-sprout' : 'text-sage dark:text-fern'" x-text="`(${otherNik.length}/16)`"></span>
                        </span>
                        <input type="text" name="other_nik" x-model="otherNik" @input="otherNik = otherNik.replace(/\D/g, '').slice(0, 16)" :required="patientType === 'other'" inputmode="numeric" minlength="16" maxlength="16" pattern="[0-9]{16}" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-white dark:bg-forest px-3.5 py-2.5 text-sm font-mono text-onyx dark:text-white focus:border-sprout focus:outline-none" placeholder="{{ __('Masukkan 16 digit NIK pasien') }}">
                        @error('other_nik')<small class="form-error">{{ $message }}</small>@enderror
                    </label>

                    <label class="block">
                        <span class="block text-sm font-bold text-onyx dark:text-fern mb-1">
                            {{ __('Tanggal Lahir') }} <span class="text-rose-500">*</span>
                            <span x-show="otherAge !== null" class="ml-1 font-extrabold text-verdant dark:text-sprout" x-text="`(${otherAge} ${@js(__('tahun'))})`"></span>
                        </span>
                        <input type="date" name="other_birth_date" x-model="otherBirthDate" :required="patientType === 'other'" max="{{ today()->toDateString() }}" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-white dark:bg-forest px-3.5 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none">
                        @error('other_birth_date')<small class="form-error">{{ $message }}</small>@enderror
                    </label>

                    <label class="block">
                        <span class="block text-sm font-bold text-onyx dark:text-fern mb-1">{{ __('Jenis Kelamin') }} <span class="text-rose-500">*</span></span>
                        <select name="other_gender" x-model="otherGender" :required="patientType === 'other'" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-white dark:bg-forest px-3.5 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none">
                            <option value="">{{ __('Pilih jenis kelamin') }}</option>
                            <option value="Laki-laki">{{ __('Laki-laki') }}</option>
                            <option value="Perempuan">{{ __('Perempuan') }}</option>
                        </select>
                        @error('other_gender')<small class="form-error">{{ $message }}</small>@enderror
                    </label>
                </div>

                <p class="rounded-xl border border-amber-300/60 dark:border-amber-500/30 bg-amber-50 dark:bg-amber-950/40 px-3.5 py-2 text-xs font-medium text-amber-800 dark:text-amber-200">
                    {{ __('Catatan: Pendaftaran pasien lain tidak dapat menggunakan No. BPJS milik akun ini apabila nama pasien tidak sesuai dengan pemilik akun.') }}
                </p>
            </div>
        </div>

        {{-- 2. Sampaikan Keluhan --}}
        <div class="rounded-2xl border border-onyx/10 dark:border-fern/20 bg-white dark:bg-forest/50 p-4 sm:p-5 space-y-3.5">
            <div class="flex items-center gap-2.5 border-b border-onyx/10 dark:border-fern/20 pb-3">
                <span class="grid size-8 place-items-center rounded-lg bg-sproutWash dark:bg-moss text-verdant dark:text-sprout">
                    <x-icon name="clipboard-heart" class="size-4" />
                </span>
                <div>
                    <h3 class="text-base font-extrabold text-onyx dark:text-white">{{ __('Sampaikan Keluhan') }}</h3>
                    <p class="text-xs text-sage dark:text-fern">{{ __('Deskripsikan keluhan yang ingin dikonsultasikan') }}</p>
                </div>
            </div>

            <div class="grid gap-3.5 sm:grid-cols-[1.4fr_1fr]">
                <label class="block">
                    <span class="block text-sm font-bold text-onyx dark:text-fern mb-1.5">{{ __('Keluhan utama') }} <span class="text-rose-500">*</span></span>
                    <textarea x-ref="complaintInput" name="complaint_note" x-model="complaint" @input="complaintError = ''" rows="3" required maxlength="2000" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-3.5 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none" :class="complaintError ? 'border-rose-500 focus:border-rose-500' : ''" placeholder="{{ __('Jelaskan keluhan Anda secara singkat...') }}">{{ old('complaint_note') }}</textarea>
                    <small x-show="complaintError" x-cloak class="mt-1 block text-xs font-bold text-rose-500" x-text="complaintError"></small>
                    @error('complaint_note')<small class="form-error">{{ $message }}</small>@enderror
                </label>
                <label class="block">
                    <span class="block text-sm font-bold text-onyx dark:text-fern mb-1.5">{{ __('Sudah berapa lama keluhan dirasakan?') }}</span>
                    <select name="duration" x-model="duration" class="w-full rounded-xl border border-onyx/15 dark:border-fern/25 bg-bone/50 dark:bg-forest px-3.5 py-2.5 text-sm text-onyx dark:text-white focus:border-sprout focus:outline-none">
                        <option value="">{{ __('Pilih durasi') }}</option>
                        <option value="Hari ini">{{ __('Hari ini') }}</option>
                        <option value="1-3 hari">{{ __('1-3 hari') }}</option>
                        <option value="4-7 hari">{{ __('4-7 hari') }}</option>
                        <option value="1-2 minggu">{{ __('1-2 minggu') }}</option>
                        <option value="Lebih dari 2 minggu">{{ __('Lebih dari 2 minggu') }}</option>
                    </select>
                </label>
            </div>
        </div>

        {{-- 3. Pratinjau Pesan WhatsApp --}}
        <div class="rounded-2xl border border-verdant/20 dark:border-sprout/25 bg-sproutWash/60 dark:bg-moss/60 p-4">
            <span class="block text-xs font-extrabold uppercase tracking-wider text-verdant dark:text-sprout">{{ __('Pratinjau Pesan WhatsApp') }}</span>
            <p class="mt-2 whitespace-pre-line text-sm leading-6 text-onyx dark:text-bone" x-text="generatedMessage || @js(__('Isi keluhan terlebih dahulu untuk melihat pratinjau pesan.'))"></p>
        </div>

        {{-- 4. Tombol Aksi --}}
        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <div class="flex flex-wrap items-center gap-2.5">
                <button
                    type="submit"
                    :disabled="!canSubmit || isSaving"
                    :class="(!canSubmit || isSaving) ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'"
                    class="inline-flex items-center gap-2 rounded-xl bg-sprout hover:bg-sprout/90 px-5 py-3 text-sm font-extrabold text-forest shadow-md transition"
                >
                    <x-icon name="circle-check" class="size-4" />
                    <span>{{ __('Simpan Skrining') }}</span>
                </button>
            </div>

            @if (!$isModal)
                <a href="{{ route('member.screening.history') }}" class="rounded-xl border border-onyx/15 dark:border-fern/25 px-4 py-3 text-sm font-bold text-onyx dark:text-bone hover:border-sprout">
                    {{ __('Kembali ke Riwayat') }}
                </a>
            @endif
        </div>
    </form>
</div>

@once
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('unifiedScreeningForm', () => ({
                patientType: @js(old('patient_type', 'self')),
                otherName: @js(old('other_name', '')),
                otherNik: @js(old('other_nik', '')),
                otherBirthDate: @js(old('other_birth_date', '')),
                otherGender: @js(old('other_gender', '')),
                complaint: @js(old('complaint_note', '')),
                duration: @js(old('duration', '')),
                complaintError: '',
                isSaving: false,
                validateBeforeSubmit() {
                    if (!this.complaint.trim()) {
                        this.complaintError = @js(__('Keluhan wajib diisi sebelum melanjutkan skrining.'));
                        this.$refs.complaintInput?.focus();
                        return false;
                    }
                    this.complaintError = '';
                    return this.canSubmit;
                },
                get otherAge() {
                    if (!this.otherBirthDate) return null;
                    const year = parseInt(this.otherBirthDate.split('-')[0], 10);
                    if (isNaN(year)) return null;
                    return Math.max(0, new Date().getFullYear() - year);
                },
                get canSubmit() {
                    if (!this.complaint.trim()) return false;
                    if (this.patientType === 'other') {
                        return Boolean(this.otherName.trim() && this.otherNik.trim().length === 16 && this.otherBirthDate && this.otherGender);
                    }
                    return true;
                },
                get generatedMessage() {
                    if (!this.complaint.trim()) return '';
                    const ownerName = @js($user->name);
                    const isSelf = this.patientType === 'self';
                    const name = isSelf ? ownerName : (this.otherName.trim() || '—');
                    const nik = isSelf ? @js($user->nik ?? '—') : (this.otherNik.trim() || '—');
                    const gender = isSelf ? @js($ownerGender) : (this.otherGender || '—');
                    const ageVal = isSelf ? @js($ownerAge) : this.otherAge;
                    const ageText = ageVal !== null ? `${ageVal} tahun` : '—';
                    const birthDate = isSelf ? @js($user->birth_date?->format('d M Y') ?? '—') : (this.otherBirthDate || '—');

                    // No. BPJS hanya dipakai jika mode diri sendiri & nama sesuai pemilik akun
                    const nameMatchesOwner = name.trim().toLowerCase() === ownerName.trim().toLowerCase();
                    const bpjsLine = (isSelf && nameMatchesOwner)
                        ? `\nNo. BPJS: ${@js($user->bpjs ?? 'Tidak terdaftar')}`
                        : '';

                    let msg = `Halo, saya pasien KLIK Pratama UNUSA.\n\nNama: ${name}\nNIK: ${nik}\nJenis Kelamin: ${gender}\nUsia: ${ageText}\nTgl Lahir: ${birthDate}${bpjsLine}`;
                    msg += `\n\nKeluhan: ${this.complaint.trim()}`;
                    if (this.duration) msg += `\nDurasi keluhan: ${this.duration}`;
                    msg += `\n\nMohon arahan lebih lanjut. Terima kasih.`;
                    return msg;
                },
                get whatsappUrl() {
                    const phone = @js($waNumber);
                    return `https://wa.me/${phone}?text=${encodeURIComponent(this.generatedMessage)}`;
                },
            }));
        });
    </script>
@endonce
