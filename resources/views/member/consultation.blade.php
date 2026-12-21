@extends('layouts.app')

@section('title', 'Konsultasi Online — KLIK UNUSA')

@section('content')
<header class="border-b border-slate-100 bg-white dark:border-slate-800 dark:bg-slate-900"><div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8"><a href="{{ route('home') }}" class="flex items-center gap-3"><span class="grid size-10 place-items-center rounded-xl bg-[#0f8a7e] text-white"><x-icon name="heart-pulse" /></span><span><strong class="block font-extrabold text-[#122314] dark:text-white">KLIK UNUSA</strong><small class="text-xs text-slate-500">Konsultasi Online</small></span></a><div class="flex items-center gap-3"><span class="hidden text-sm font-bold sm:block">{{ auth()->user()->name }}</span><a href="{{ route('member.dashboard') }}" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold dark:border-slate-700">Kembali</a></div></div></header>

<main class="mx-auto max-w-4xl px-4 py-9 sm:px-8" x-data="consultationForm()">
    {{-- Hero --}}
    <div class="rounded-[1.75rem] bg-gradient-to-r from-[#0f8a7e] to-[#122314] p-7 text-white sm:p-9">
        <div class="flex items-center gap-3"><span class="grid size-12 place-items-center rounded-2xl bg-white/10"><x-icon name="phone" class="size-6 text-teal-200" /></span><div><p class="text-sm font-bold text-teal-100">Konsultasi Online</p><h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">Hubungi Dokter via WhatsApp</h1></div></div>
        <p class="mt-4 max-w-xl text-sm leading-7 text-white/75">Data Anda akan otomatis terisi dari profil. Cukup sampaikan keluhan, lalu Anda akan diarahkan ke WhatsApp klinik.</p>
    </div>

    {{-- Data pasien (otomatis dari CRM) --}}
    <section class="soft-card mt-7 p-5 sm:p-7">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-5 dark:border-slate-800">
            <span class="grid size-10 place-items-center rounded-xl bg-teal-50 text-[#0f8a7e] dark:bg-teal-950"><x-icon name="user" /></span>
            <div><h2 class="font-extrabold">Data Pasien</h2><p class="text-xs text-slate-500">Diambil otomatis dari profil Anda</p></div>
        </div>
        <dl class="mt-5 grid gap-4 sm:grid-cols-2">
            <div><dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Nama lengkap</dt><dd class="mt-1 font-extrabold">{{ auth()->user()->name }}</dd></div>
            <div><dt class="text-xs font-bold uppercase tracking-wider text-slate-500">NIK</dt><dd class="mt-1 font-semibold">{{ auth()->user()->nik ?? '—' }}</dd></div>
            <div><dt class="text-xs font-bold uppercase tracking-wider text-slate-500">No. BPJS</dt><dd class="mt-1 font-semibold">{{ auth()->user()->bpjs ?? 'Tidak terdaftar' }}</dd></div>
            <div><dt class="text-xs font-bold uppercase tracking-wider text-slate-500">Tanggal lahir</dt><dd class="mt-1 font-semibold">{{ auth()->user()->birth_date?->format('d M Y') ?? '—' }}</dd></div>
        </dl>
    </section>

    {{-- Form keluhan --}}
    <section class="soft-card mt-5 p-5 sm:p-7">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-5 dark:border-slate-800">
            <span class="grid size-10 place-items-center rounded-xl bg-amber-50 text-amber-600 dark:bg-amber-950"><x-icon name="clipboard-heart" /></span>
            <div><h2 class="font-extrabold">Sampaikan Keluhan</h2><p class="text-xs text-slate-500">Deskripsikan keluhan yang ingin dikonsultasikan</p></div>
        </div>
        <div class="mt-5 space-y-4">
            <label class="block"><span class="form-label">Keluhan utama</span><textarea x-model="complaint" rows="4" maxlength="2000" class="form-input" placeholder="Jelaskan keluhan Anda secara singkat..."></textarea></label>
            <label class="block"><span class="form-label">Sudah berapa lama keluhan dirasakan?</span>
                <select x-model="duration" class="form-input">
                    <option value="">Pilih durasi</option>
                    <option value="Hari ini">Hari ini</option>
                    <option value="1-3 hari">1-3 hari</option>
                    <option value="4-7 hari">4-7 hari</option>
                    <option value="1-2 minggu">1-2 minggu</option>
                    <option value="Lebih dari 2 minggu">Lebih dari 2 minggu</option>
                </select>
            </label>
        </div>
    </section>

    {{-- Preview pesan --}}
    <section class="soft-card mt-5 p-5 sm:p-7">
        <div class="flex items-center gap-3 border-b border-slate-100 pb-5 dark:border-slate-800">
            <span class="grid size-10 place-items-center rounded-xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950"><x-icon name="message-circle" /></span>
            <div><h2 class="font-extrabold">Pratinjau Pesan</h2><p class="text-xs text-slate-500">Pesan yang akan dikirim ke WhatsApp klinik</p></div>
        </div>
        <div class="mt-5 rounded-2xl bg-[#e8f5f1] p-5 dark:bg-teal-950/30">
            <p class="whitespace-pre-line text-sm leading-7" x-text="generatedMessage || 'Isi keluhan terlebih dahulu untuk melihat pratinjau pesan.'"></p>
        </div>
    </section>

    {{-- CTA Button --}}
    <div class="mt-7 flex flex-col gap-3 sm:flex-row">
        <a :href="whatsappUrl" @click="logConsultation()" :class="!complaint.trim() ? 'pointer-events-none opacity-50' : ''" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-3 rounded-2xl bg-emerald-600 px-7 py-4 font-extrabold text-white shadow-xl shadow-emerald-600/20 transition hover:-translate-y-0.5 hover:bg-emerald-700">
            <svg class="size-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.5 14.4l-2-1a1.3 1.3 0 0 0-1.3.2l-.5.5a9.7 9.7 0 0 1-3.8-3.8l.5-.5a1.3 1.3 0 0 0 .2-1.3l-1-2A1.3 1.3 0 0 0 8.3 6H7a2 2 0 0 0-2 2.3A14.4 14.4 0 0 0 17.7 21 2 2 0 0 0 20 19v-1.3a1.3 1.3 0 0 0-1.3-1.3h-1.2Z"/><path d="M2 3.5A.5.5 0 0 1 2.5 3H5a.5.5 0 0 1 .5.5V5h2V3.5A2.5 2.5 0 0 0 5 1H2.5A2.5 2.5 0 0 0 0 3.5v15A2.5 2.5 0 0 0 2.5 21H5a2.5 2.5 0 0 0 2.5-2.5V17h-2v1.5a.5.5 0 0 1-.5.5H2.5a.5.5 0 0 1-.5-.5Z" fill="none"/></svg>
            Lanjutkan ke WhatsApp
        </a>
        <a href="{{ route('member.dashboard') }}" class="inline-flex items-center justify-center gap-2 rounded-2xl border border-slate-200 px-6 py-4 font-bold dark:border-slate-700">Kembali ke dashboard</a>
    </div>

    <p class="mt-5 rounded-xl bg-slate-50 p-4 text-xs leading-5 text-slate-500 dark:bg-slate-800 dark:text-slate-400"><x-icon name="info" class="mb-0.5 inline size-3.5" /> Konsultasi melalui WhatsApp dilayani pada jam operasional klinik. Untuk kondisi gawat darurat, segera ke IGD terdekat atau hubungi 119.</p>

    @if (isset($consultations) && $consultations->isNotEmpty())
        <section class="soft-card mt-7 p-5 sm:p-7">
            <h2 class="font-extrabold">Riwayat Konsultasi WhatsApp</h2>
            <div class="mt-4 divide-y divide-slate-100 dark:divide-slate-800">
                @foreach ($consultations as $item)
                    <div class="py-3 text-sm">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-bold text-[#0f8a7e]">{{ $item->created_at->format('d M Y, H:i') }}</span>
                            @if ($item->duration)
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300">{{ $item->duration }}</span>
                            @endif
                        </div>
                        <p class="mt-1 text-slate-600 dark:text-slate-300">{{ $item->complaint }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</main>

@push('head')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('consultationForm', () => ({
            complaint: '',
            duration: '',
            get generatedMessage() {
                if (!this.complaint.trim()) return '';
                const name = @js(auth()->user()->name);
                const nik = @js(auth()->user()->nik ?? '—');
                const bpjs = @js(auth()->user()->bpjs ?? 'Tidak terdaftar');
                const birthDate = @js(auth()->user()->birth_date?->format('d M Y') ?? '—');
                let msg = `Halo, saya pasien KLIK Pratama UNUSA.\n\nNama: ${name}\nNIK: ${nik}\nNo. BPJS: ${bpjs}\nTgl Lahir: ${birthDate}`;
                msg += `\n\nKeluhan: ${this.complaint}`;
                if (this.duration) msg += `\nDurasi keluhan: ${this.duration}`;
                msg += `\n\nMohon arahan lebih lanjut. Terima kasih.`;
                return msg;
            },
            get whatsappUrl() {
                const phone = @js($whatsappNumber ?? '6281234567890');
                return `https://wa.me/${phone}?text=${encodeURIComponent(this.generatedMessage)}`;
            },
            logConsultation() {
                if (!this.complaint.trim()) return;
                fetch(@js(route('member.consultation.store')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        complaint: this.complaint,
                        duration: this.duration,
                        whatsapp_url: this.whatsappUrl,
                    }),
                }).catch(() => {});
            },
        }));
    });
</script>
@endpush
@endsection
