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
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-lg font-extrabold">Anggota struktur organisasi</h2>
                <p class="mt-1 max-w-2xl text-sm leading-6 text-slate-500">Atur jabatan, nama, tingkat posisi, dan foto setiap anggota. Foto opsional, JPG/PNG/WebP maksimal 4 MB. Susunan ini langsung digunakan pada bagan website.</p>
            </div>
            <button type="button" data-add-organization-member class="inline-flex min-h-11 items-center justify-center rounded-xl bg-[#0f8a7e] px-4 text-sm font-semibold text-white transition hover:bg-[#0b7269]">
                Tambah anggota
            </button>
        </div>
        @error('organization_members')<small class="form-error">{{ $message }}</small>@enderror
        <div class="organization-member-list" data-organization-members data-next-index="{{ $organizationMembers === [] ? 0 : max(array_keys($organizationMembers)) + 1 }}">
            @foreach ($organizationMembers as $index => $member)
                <article class="organization-member-row" data-organization-member>
                    <input type="hidden" name="organization_members[{{ $index }}][id]" value="{{ $member['id'] }}">
                    <div class="organization-member-row__avatar" data-member-photo-preview>
                        @if (! empty($member['photo']))
                            <img src="{{ Storage::disk('public')->url($member['photo']) }}" alt="">
                        @else
                            {{ mb_strtoupper(mb_substr($member['name'] ?: $member['role'], 0, 1)) }}
                        @endif
                    </div>
                    <div class="organization-member-row__fields">
                        <label class="organization-member-row__role">
                            <span class="form-label">Jabatan</span>
                            <input name="organization_members[{{ $index }}][role]" value="{{ old("organization_members.{$index}.role", $member['role']) }}" maxlength="120" required class="form-input">
                            @error("organization_members.{$index}.role")<small class="form-error">{{ $message }}</small>@enderror
                        </label>
                        <label class="organization-member-row__name">
                            <span class="form-label">Nama anggota</span>
                            <input name="organization_members[{{ $index }}][name]" value="{{ old("organization_members.{$index}.name", $member['name']) }}" maxlength="255" placeholder="Nama lengkap (opsional)" class="form-input">
                            @error("organization_members.{$index}.name")<small class="form-error">{{ $message }}</small>@enderror
                        </label>
                        <label class="organization-member-row__level">
                            <span class="form-label">Tingkat jabatan</span>
                            <select name="organization_members[{{ $index }}][level]" class="form-input">
                                @foreach (range(0, 6) as $level)
                                    <option value="{{ $level }}" @selected((int) $member['level'] === $level)>Tingkat {{ $level + 1 }}</option>
                                @endforeach
                            </select>
                            @error("organization_members.{$index}.level")<small class="form-error">{{ $message }}</small>@enderror
                        </label>
                        <div class="organization-member-row__photo">
                            <label>
                                <span class="form-label">Foto anggota</span>
                                <input type="file" name="organization_members[{{ $index }}][photo]" accept="image/jpeg,image/png,image/webp" data-member-photo class="form-input">
                            </label>
                            @if (! empty($member['photo']))
                                <label class="mt-2 inline-flex items-center gap-2 text-xs text-slate-500">
                                    <input type="checkbox" name="organization_members[{{ $index }}][remove_photo]" value="1" @checked(old("organization_members.{$index}.remove_photo")) class="size-4 rounded border-slate-300 text-red-600">
                                    Hapus foto saat disimpan
                                </label>
                            @endif
                            @error("organization_members.{$index}.photo")<small class="form-error">{{ $message }}</small>@enderror
                        </div>
                    </div>
                    <button type="button" data-remove-organization-member class="organization-member-row__remove">Hapus</button>
                </article>
            @endforeach
        </div>
    </section>
    <template id="organization-member-template">
        <article class="organization-member-row" data-organization-member>
            <input type="hidden" name="organization_members[__INDEX__][id]" value="__ID__">
            <div class="organization-member-row__avatar" data-member-photo-preview>?</div>
            <div class="organization-member-row__fields">
                <label class="organization-member-row__role">
                    <span class="form-label">Jabatan</span>
                    <input name="organization_members[__INDEX__][role]" maxlength="120" required placeholder="Contoh: Dokter Umum" class="form-input">
                </label>
                <label class="organization-member-row__name">
                    <span class="form-label">Nama anggota</span>
                    <input name="organization_members[__INDEX__][name]" maxlength="255" placeholder="Nama lengkap (opsional)" class="form-input">
                </label>
                <label class="organization-member-row__level">
                    <span class="form-label">Tingkat jabatan</span>
                    <select name="organization_members[__INDEX__][level]" class="form-input">
                        <option value="0">Tingkat 1</option>
                        <option value="1">Tingkat 2</option>
                        <option value="2">Tingkat 3</option>
                        <option value="3">Tingkat 4</option>
                        <option value="4">Tingkat 5</option>
                        <option value="5">Tingkat 6</option>
                        <option value="6">Tingkat 7</option>
                    </select>
                </label>
                <label class="organization-member-row__photo">
                    <span class="form-label">Foto anggota</span>
                    <input type="file" name="organization_members[__INDEX__][photo]" accept="image/jpeg,image/png,image/webp" data-member-photo class="form-input">
                </label>
            </div>
            <button type="button" data-remove-organization-member class="organization-member-row__remove">Hapus</button>
        </article>
    </template>
    <script>
        (() => {
            const list = document.querySelector('[data-organization-members]');
            const template = document.getElementById('organization-member-template');
            const addButton = document.querySelector('[data-add-organization-member]');

            if (!list || !template || !addButton) {
                return;
            }

            let nextIndex = Number(list.dataset.nextIndex);

            const createId = () => 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, (character) => {
                const random = Math.random() * 16 | 0;
                return (character === 'x' ? random : random & 0x3 | 0x8).toString(16);
            });

            addButton.addEventListener('click', () => {
                const row = template.innerHTML
                    .replaceAll('__INDEX__', String(nextIndex++))
                    .replace('__ID__', createId())
                    .trim();
                list.insertAdjacentHTML('beforeend', row);
            });

            list.addEventListener('click', (event) => {
                const removeButton = event.target.closest('[data-remove-organization-member]');
                if (removeButton) {
                    removeButton.closest('[data-organization-member]').remove();
                }
            });

            list.addEventListener('change', (event) => {
                const input = event.target.closest('[data-member-photo]');
                const file = input?.files?.[0];
                if (!file) {
                    return;
                }

                const preview = input.closest('[data-organization-member]').querySelector('[data-member-photo-preview]');
                const image = document.createElement('img');
                image.src = URL.createObjectURL(file);
                image.alt = '';
                preview.replaceChildren(image);
            });
        })();
    </script>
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
