@extends('layouts.dashboard')

@section('title', 'Konfigurasi Sistem')
@section('description', 'Pengaturan umum sistem KLIK Pratama UNUSA')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
    @csrf @method('PUT')

    {{-- Informasi Klinik --}}
    <section class="soft-card p-5 sm:p-8">
        <div class="flex items-center gap-4 border-b border-slate-100 pb-5 dark:border-slate-800">
            <span class="grid size-12 place-items-center rounded-2xl bg-teal-50 text-[#0f8a7e] dark:bg-teal-950"><x-icon name="building" class="size-6" /></span>
            <div><h2 class="text-lg font-extrabold">Informasi Klinik</h2><p class="mt-1 text-sm text-slate-500">Data dasar yang digunakan di seluruh sistem.</p></div>
        </div>
        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            <label class="block sm:col-span-2"><span class="form-label">Nama klinik</span><input name="clinic_name" value="{{ old('clinic_name', $settings->get('clinic_name', 'KLIK Pratama UNUSA')) }}" class="form-input">@error('clinic_name')<small class="form-error">{{ $message }}</small>@enderror</label>
            <label class="block"><span class="form-label">Nomor telepon</span><input type="tel" name="phone" value="{{ old('phone', $settings->get('phone', '+62 31 8472 800')) }}" class="form-input" placeholder="+62 31 xxxx xxxx">@error('phone')<small class="form-error">{{ $message }}</small>@enderror</label>
            <label class="block"><span class="form-label">Email klinik</span><input type="email" name="email" value="{{ old('email', $settings->get('email')) }}" class="form-input" placeholder="info@klinik.com">@error('email')<small class="form-error">{{ $message }}</small>@enderror</label>
            <label class="block sm:col-span-2"><span class="form-label">Alamat lengkap</span><textarea name="address" rows="2" class="form-input">{{ old('address', $settings->get('address')) }}</textarea>@error('address')<small class="form-error">{{ $message }}</small>@enderror</label>
        </div>
    </section>

    {{-- WhatsApp & Konsultasi --}}
    <section class="soft-card p-5 sm:p-8">
        <div class="flex items-center gap-4 border-b border-slate-100 pb-5 dark:border-slate-800">
            <span class="grid size-12 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 dark:bg-emerald-950"><x-icon name="phone" class="size-6" /></span>
            <div><h2 class="text-lg font-extrabold">WhatsApp & Konsultasi Online</h2><p class="mt-1 text-sm text-slate-500">Pengaturan nomor WhatsApp untuk Direct WhatsApp konsultasi.</p></div>
        </div>
        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            <label class="block"><span class="form-label">Nomor WhatsApp klinik</span><input type="tel" name="whatsapp_number" value="{{ old('whatsapp_number', $settings->get('whatsapp_number')) }}" class="form-input" placeholder="6281234567890 (tanpa + atau spasi)">@error('whatsapp_number')<small class="form-error">{{ $message }}</small>@enderror<small class="mt-1 block text-xs text-slate-500">Format: kode negara tanpa + diikuti nomor (contoh: 6281234567890)</small></label>
            <label class="block"><span class="form-label">Nama penerima WA</span><input name="whatsapp_receiver_name" value="{{ old('whatsapp_receiver_name', $settings->get('whatsapp_receiver_name', 'Admin Klinik')) }}" class="form-input" placeholder="Nama dokter/admin penerima">@error('whatsapp_receiver_name')<small class="form-error">{{ $message }}</small>@enderror</label>
            <label class="block sm:col-span-2"><span class="form-label">Template pesan awal WhatsApp</span><textarea name="whatsapp_template" rows="4" class="form-input" placeholder="Halo Klinik KLIK UNUSA, saya {nama}, NIK {nik}. Keluhan: {keluhan}">{{ old('whatsapp_template', $settings->get('whatsapp_template', 'Halo Klinik KLIK UNUSA, saya {nama} (NIK: {nik}). Keluhan saya: {keluhan}.')) }}</textarea>@error('whatsapp_template')<small class="form-error">{{ $message }}</small>@enderror<small class="mt-1 block text-xs text-slate-500">Variabel: {nama}, {nik}, {bpjs}, {keluhan}, {tanggal_lahir}</small></label>
        </div>
    </section>

    {{-- Chatbot AI --}}
    <section class="soft-card p-5 sm:p-8">
        <div class="flex items-center gap-4 border-b border-slate-100 pb-5 dark:border-slate-800">
            <span class="grid size-12 place-items-center rounded-2xl bg-blue-50 text-blue-600 dark:bg-blue-950"><x-icon name="message-circle" class="size-6" /></span>
            <div><h2 class="text-lg font-extrabold">Chatbot AI (Nusa)</h2><p class="mt-1 text-sm text-slate-500">Pengaturan chatbot AI untuk informasi klinik otomatis.</p></div>
        </div>
        <div class="mt-6 grid gap-5">
            <label class="flex items-center gap-3"><input type="checkbox" name="chatbot_enabled" value="1" @checked(old('chatbot_enabled', $settings->get('chatbot_enabled', true))) class="size-4 rounded border-slate-300 text-[#0f8a7e] focus:ring-[#0f8a7e]"><span class="text-sm font-bold">Aktifkan chatbot Nusa</span></label>
            <label class="block"><span class="form-label">Pesan sambutan chatbot</span><textarea name="chatbot_greeting" rows="3" class="form-input">{{ old('chatbot_greeting', $settings->get('chatbot_greeting', 'Halo, saya Nusa. Saya bisa membantu informasi layanan, jam klinik, pendaftaran, dan BPJS. Untuk kondisi darurat, segera ke IGD.')) }}</textarea>@error('chatbot_greeting')<small class="form-error">{{ $message }}</small>@enderror</label>
            <label class="block"><span class="form-label">Instruksi sistem chatbot (opsional)</span><textarea name="chatbot_system_prompt" rows="3" class="form-input" placeholder="Instruksi tambahan untuk perilaku AI...">{{ old('chatbot_system_prompt', $settings->get('chatbot_system_prompt')) }}</textarea>@error('chatbot_system_prompt')<small class="form-error">{{ $message }}</small>@enderror<small class="mt-1 block text-xs text-slate-500">Instruksi ini membatasi konteks jawaban AI agar sesuai dengan informasi klinik.</small></label>
        </div>
    </section>

    {{-- Media Sosial --}}
    <section class="soft-card p-5 sm:p-8">
        <div class="flex items-center gap-4 border-b border-slate-100 pb-5 dark:border-slate-800">
            <span class="grid size-12 place-items-center rounded-2xl bg-rose-50 text-rose-600 dark:bg-rose-950"><x-icon name="heart-pulse" class="size-6" /></span>
            <div><h2 class="text-lg font-extrabold">Media Sosial</h2><p class="mt-1 text-sm text-slate-500">Tautan ke akun media sosial klinik.</p></div>
        </div>
        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            <label class="block"><span class="form-label">URL YouTube</span><input type="url" name="youtube_url" value="{{ old('youtube_url', $settings->get('youtube_url')) }}" class="form-input" placeholder="https://youtube.com/@klinik">@error('youtube_url')<small class="form-error">{{ $message }}</small>@enderror</label>
            <label class="block"><span class="form-label">URL Instagram</span><input type="url" name="instagram_url" value="{{ old('instagram_url', $settings->get('instagram_url')) }}" class="form-input" placeholder="https://instagram.com/klinik">@error('instagram_url')<small class="form-error">{{ $message }}</small>@enderror</label>
            <label class="block"><span class="form-label">URL Facebook</span><input type="url" name="facebook_url" value="{{ old('facebook_url', $settings->get('facebook_url')) }}" class="form-input" placeholder="https://facebook.com/klinik">@error('facebook_url')<small class="form-error">{{ $message }}</small>@enderror</label>
            <label class="block"><span class="form-label">URL TikTok</span><input type="url" name="tiktok_url" value="{{ old('tiktok_url', $settings->get('tiktok_url')) }}" class="form-input" placeholder="https://tiktok.com/@klinik">@error('tiktok_url')<small class="form-error">{{ $message }}</small>@enderror</label>
        </div>
    </section>

    <div class="flex gap-3">
        <button class="rounded-xl bg-[#0f8a7e] px-6 py-3.5 font-extrabold text-white shadow-lg shadow-[#0f8a7e]/20 hover:bg-[#0c756b]">Simpan konfigurasi</button>
        <a href="{{ route('admin.dashboard') }}" class="rounded-xl border border-slate-200 px-5 py-3.5 font-bold dark:border-slate-700">Batal</a>
    </div>
</form>
@endsection
