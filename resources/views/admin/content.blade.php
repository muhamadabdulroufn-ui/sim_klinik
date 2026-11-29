@extends('layouts.dashboard')

@section('title', 'Konten Utama')
@section('description', 'Perbarui informasi yang tampil di website klinik')

@section('content')
<form method="POST" action="{{ route('admin.content.update') }}" enctype="multipart/form-data" class="space-y-6">
    @csrf @method('PUT')
    <section class="soft-card p-5 sm:p-8">
        <div class="mb-6"><h2 class="text-lg font-extrabold">Informasi website</h2><p class="mt-1 text-sm text-slate-500">Teks ini ditampilkan pada halaman publik KLIK UNUSA.</p></div>
        <div class="grid gap-5 sm:grid-cols-2">
            @foreach (['hero_title' => 'Judul', 'phone' => 'Nomor telepon klinik', 'hero_description' => 'Deskripsi', 'vision' => 'Visi', 'mission' => 'Misi', 'motto' => 'Moto'] as $key => $label)
                <label class="block {{ in_array($key, ['hero_description', 'vision', 'mission'], true) ? 'sm:col-span-2' : '' }}"><span class="form-label">{{ $label }}</span>@if (in_array($key, ['hero_description', 'vision', 'mission'], true))<textarea name="{{ $key }}" rows="{{ $key === 'mission' ? 4 : 3 }}" required class="form-input">{{ old($key, $settings->get($key, match($key) {'hero_description' => 'Temukan layanan kesehatan yang ramah, profesional, dan nyaman untuk Anda dan keluarga.', 'vision' => 'Menjadi klinik pratama terpercaya yang memberikan pelayanan kesehatan berkualitas, profesional, dan berlandaskan nilai-nilai Islam.', 'mission' => "Memberikan pelayanan kesehatan yang aman dan bermutu.\nMengembangkan tenaga kesehatan yang kompeten dan empatik.\nMendorong edukasi serta perilaku hidup sehat.", default => ''})) }}</textarea>@else<input name="{{ $key }}" value="{{ old($key, $settings->get($key, match($key) {'hero_title' => 'Layanan kesehatan terpercaya, lebih dekat dengan Anda.', 'motto' => 'Melayani dengan ilmu, merawat dengan hati.', default => '+62 31 8472 800'})) }}" required class="form-input">@endif @error($key)<small class="form-error">{{ $message }}</small>@enderror</label>
            @endforeach
            <div class="border-t border-slate-100 pt-5 sm:col-span-2 dark:border-slate-800">
                <h3 class="font-extrabold">Tujuan klinik</h3>
                <p class="mt-1 text-sm text-slate-500">Konten ini ditampilkan pada bagian Tujuan di halaman Tentang.</p>
            </div>
            <label class="block sm:col-span-2"><span class="form-label">Deskripsi tujuan</span><textarea name="purpose_description" rows="3" required class="form-input">{{ old('purpose_description', $settings->get('purpose_description', 'Pelayanan yang tulus, mudah diakses, dan didukung tenaga kesehatan profesional.')) }}</textarea>@error('purpose_description')<small class="form-error">{{ $message }}</small>@enderror</label>
            <label class="block"><span class="form-label">Title (English)</span><input name="hero_title_en" value="{{ old('hero_title_en', $settings->get('hero_title_en')) }}" class="form-input"></label>
            <label class="block sm:col-span-2"><span class="form-label">Description (English)</span><textarea name="hero_description_en" rows="3" class="form-input">{{ old('hero_description_en', $settings->get('hero_description_en')) }}</textarea></label>
            <label class="block sm:col-span-2"><span class="form-label">Vision (English)</span><textarea name="vision_en" rows="3" class="form-input">{{ old('vision_en', $settings->get('vision_en')) }}</textarea></label>
            <label class="block sm:col-span-2"><span class="form-label">Mission (English)</span><textarea name="mission_en" rows="4" class="form-input">{{ old('mission_en', $settings->get('mission_en')) }}</textarea></label>
            <label class="block sm:col-span-2"><span class="form-label">Motto (English)</span><input name="motto_en" value="{{ old('motto_en', $settings->get('motto_en')) }}" class="form-input"></label>
            <label class="block sm:col-span-2"><span class="form-label">Purpose description (English)</span><textarea name="purpose_description_en" rows="3" class="form-input">{{ old('purpose_description_en', $settings->get('purpose_description_en')) }}</textarea>@error('purpose_description_en')<small class="form-error">{{ $message }}</small>@enderror</label>
            <div class="border-t border-slate-100 pt-5 sm:col-span-2 dark:border-slate-800">
                <h3 class="font-extrabold">Tautan Media Sosial Klinik</h3>
                <p class="mt-1 text-sm text-slate-500">Opsional. Tautan yang diisi akan tampil pada footer website.</p>
            </div>
            @foreach ([
                'social_instagram' => 'Instagram URL',
                'social_youtube' => 'YouTube URL',
                'social_facebook' => 'Facebook URL',
                'social_tiktok' => 'TikTok URL',
            ] as $socialKey => $socialLabel)
                <label class="block">
                    <span class="form-label">{{ $socialLabel }}</span>
                    <input type="url" name="{{ $socialKey }}" value="{{ old($socialKey, $settings->get($socialKey)) }}" placeholder="https://..." class="form-input">
                    @error($socialKey)<small class="form-error">{{ $message }}</small>@enderror
                </label>
            @endforeach
        </div>
    </section>
    <section class="soft-card p-5 sm:p-8">
        <div class="mb-6">
            <h2 class="text-lg font-extrabold">Susunan organisasi klinik</h2>
            <p class="mt-1 text-sm text-slate-500">Gunakan format Jabatan | Nama. Untuk posisi bawahan, tambahkan dua spasi di awal baris untuk setiap tingkat. Susunan ini akan ditampilkan sebagai bagan organisasi.</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="block sm:col-span-2">
                <span class="form-label">Susunan organisasi (Bahasa Indonesia)</span>
                <textarea name="organization_structure" rows="24" maxlength="5000" placeholder="Rektor | Nama&#10;  Kepala Klinik | Nama&#10;    Unit | Nama&#10;      Jabatan | Nama" class="form-input font-mono text-sm">{{ old('organization_structure', $settings->get('organization_structure', $organizationStructureDefault)) }}</textarea>
                @error('organization_structure')<small class="form-error">{{ $message }}</small>@enderror
            </label>
            <label class="block sm:col-span-2">
                <span class="form-label">Organizational structure (English, optional)</span>
                <textarea name="organization_structure_en" rows="24" maxlength="5000" placeholder="Leave empty to use the Indonesian structure." class="form-input font-mono text-sm">{{ old('organization_structure_en', $settings->get('organization_structure_en')) }}</textarea>
                @error('organization_structure_en')<small class="form-error">{{ $message }}</small>@enderror
            </label>
        </div>
    </section>
    <section class="soft-card p-5 sm:p-8">
        <div class="mb-6">
            <h2 class="text-lg font-extrabold">Susunan organisasi klinik</h2>
            <p class="mt-1 text-sm text-slate-500">Gunakan format Jabatan | Nama. Untuk posisi bawahan, tambahkan dua spasi di awal baris untuk setiap tingkat. Susunan ini akan ditampilkan sebagai bagan organisasi.</p>
        </div>
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="block sm:col-span-2">
                <span class="form-label">Susunan organisasi (Bahasa Indonesia)</span>
                <textarea name="organization_structure" rows="24" maxlength="5000" placeholder="Rektor | Nama&#10;  Kepala Klinik | Nama&#10;    Unit | Nama&#10;      Jabatan | Nama" class="form-input font-mono text-sm">{{ old('organization_structure', $settings->get('organization_structure', $organizationStructureDefault)) }}</textarea>
                @error('organization_structure')<small class="form-error">{{ $message }}</small>@enderror
            </label>
            <label class="block sm:col-span-2">
                <span class="form-label">Organizational structure (English, optional)</span>
                <textarea name="organization_structure_en" rows="24" maxlength="5000" placeholder="Leave empty to use the Indonesian structure." class="form-input font-mono text-sm">{{ old('organization_structure_en', $settings->get('organization_structure_en')) }}</textarea>
                @error('organization_structure_en')<small class="form-error">{{ $message }}</small>@enderror
            </label>
        </div>
    </section>
    <section class="soft-card p-5 sm:p-8">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between"><div><h2 class="text-lg font-extrabold">Video profil klinik</h2><p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">Unggah MP4/WebM maksimal 20 MB atau tempel URL YouTube/berkas video MP4/WebM. Gunakan salah satu sumber.</p></div>@if ($settings->get('hero_video_path') || $settings->get('hero_video_url'))<span class="w-fit rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-extrabold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">Aktif</span>@endif</div>
        @if ($settings->get('hero_video_path'))
            <div class="mt-5 overflow-hidden rounded-2xl bg-slate-950"><video controls class="aspect-video max-h-[360px] w-full" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($settings->get('hero_video_path')) }}"></video></div>
        @elseif ($settings->get('hero_video_url'))
            <div class="mt-5 rounded-2xl bg-teal-50 p-4 text-sm dark:bg-teal-950/40">Video aktif: <a class="break-all font-bold text-[#0f8a7e] underline" href="{{ $settings->get('hero_video_url') }}" target="_blank" rel="noopener noreferrer">{{ $settings->get('hero_video_url') }}</a></div>
        @endif
        <div class="mt-6 grid gap-5 sm:grid-cols-2"><label class="block"><span class="form-label">Unggah video</span><input type="file" name="profile_video" accept="video/mp4,video/webm" class="form-input file:mr-3 file:rounded-lg file:border-0 file:bg-teal-50 file:px-3 file:py-2 file:text-sm file:font-bold file:text-[#0f8a7e]">@error('profile_video')<small class="form-error">{{ $message }}</small>@enderror</label><label class="block"><span class="form-label">Atau tautan YouTube / MP4 / WebM</span><input type="url" name="video_url" value="{{ old('video_url') }}" placeholder="https://youtu.be/..." class="form-input">@error('video_url')<small class="form-error">{{ $message }}</small>@enderror</label></div>
    </section>
    <section class="soft-card p-5 sm:p-8">
        <div class="mb-6">
            <h2 class="text-lg font-extrabold">Foto &amp; Latar Landing Page</h2>
            <p class="mt-1 text-sm text-slate-500">Kelola foto latar belakang Hero, Gedung Profil, dan Jam Layanan (JPG/PNG/WebP maks 4 MB).</p>
        </div>
        <div class="grid gap-6 sm:grid-cols-3">
            @foreach ([
                ['input' => 'hero_bg', 'key' => 'hero_bg_path', 'label' => 'Foto Latar Hero / Promo'],
                ['input' => 'profile_bg', 'key' => 'profile_bg_path', 'label' => 'Foto Gedung / Profil Klinik'],
                ['input' => 'hours_bg', 'key' => 'hours_bg_path', 'label' => 'Foto Latar Jam Layanan'],
            ] as $bg)
                <div class="space-y-3 rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                    <span class="form-label">{{ $bg['label'] }}</span>
                    @if ($settings->get($bg['key']))
                        <img src="{{ Storage::disk('public')->url($settings->get($bg['key'])) }}" alt="{{ $bg['label'] }}" class="aspect-video w-full rounded-xl object-cover">
                        <label class="flex items-center gap-2 text-xs font-bold text-red-600">
                            <input type="checkbox" name="remove_{{ $bg['input'] }}" value="1" class="size-4 rounded border-slate-300 text-red-600">
                            Hapus foto saat disimpan
                        </label>
                    @endif
                    <input type="file" name="{{ $bg['input'] }}" accept="image/*" class="form-input text-xs file:mr-2 file:rounded-lg file:border-0 file:bg-teal-50 file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-[#0f8a7e]">
                    @error($bg['input'])<small class="form-error">{{ $message }}</small>@enderror
                </div>
            @endforeach
        </div>
    </section>
    <div class="flex flex-wrap items-center gap-3"><button class="rounded-xl bg-[#0f8a7e] px-6 py-3 font-extrabold text-white shadow-lg shadow-[#0f8a7e]/15 hover:bg-[#0c756b]">Simpan perubahan</button></div>
</form>
@if ($settings->get('hero_video_path') || $settings->get('hero_video_url'))
    <form method="POST" action="{{ route('admin.content.video.destroy') }}" class="mt-4" onsubmit="return confirm('Hapus video profil klinik?')">@csrf @method('DELETE')<button class="inline-flex items-center gap-2 rounded-xl border border-red-200 px-5 py-3 text-sm font-bold text-red-600 hover:bg-red-50 dark:border-red-900 dark:hover:bg-red-950/40"><x-icon name="trash" class="size-4" /> Hapus video</button></form>
@endif
@endsection
