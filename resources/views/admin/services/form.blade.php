@extends('layouts.dashboard')

@section('title', $service->exists ? 'Edit Layanan' : 'Tambah Layanan')
@section('description', 'Informasi layanan kesehatan klinik')

@section('content')
<form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" enctype="multipart/form-data" class="soft-card max-w-3xl p-5 sm:p-8">
    @csrf @if ($service->exists) @method('PUT') @endif
    <div class="grid gap-5 sm:grid-cols-2">
        <label class="block sm:col-span-2"><span class="form-label">Nama layanan</span><input name="title" value="{{ old('title', $service->title) }}" required class="form-input">@error('title')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block sm:col-span-2"><span class="form-label">Deskripsi</span><textarea name="description" rows="4" required class="form-input">{{ old('description', $service->description) }}</textarea>@error('description')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block sm:col-span-2"><span class="form-label">Service name (English)</span><input name="title_en" value="{{ old('title_en', $service->title_en) }}" class="form-input">@error('title_en')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block sm:col-span-2"><span class="form-label">Description (English)</span><textarea name="description_en" rows="3" class="form-input">{{ old('description_en', $service->description_en) }}</textarea>@error('description_en')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block"><span class="form-label">Ikon</span><select name="icon" class="form-input">@foreach (['heart-pulse' => 'Kesehatan', 'stethoscope' => 'Dokter', 'baby' => 'Ibu dan anak', 'syringe' => 'Imunisasi', 'flask' => 'Laboratorium', 'activity' => 'Pemeriksaan', 'shield-plus' => 'Pencegahan', 'clipboard-heart' => 'Rekam medis', 'scan-heart' => 'Jantung'] as $icon => $label)<option value="{{ $icon }}" @selected(old('icon', $service->icon ?: 'heart-pulse') === $icon)>{{ $label }}</option>@endforeach</select></label>
        <label class="block"><span class="form-label">Urutan tampil</span><input type="number" name="sort_order" min="0" max="999" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="form-input"></label>
        <div class="space-y-3 sm:col-span-2">
            <label class="block">
                <span class="form-label">Foto layanan (opsional; JPG, PNG, WebP maks 2 MB)</span>
                <input type="file" name="image" accept="image/*" class="form-input file:mr-4 file:rounded-lg file:border-0 file:bg-teal-50 file:px-4 file:py-2 file:text-sm file:font-bold file:text-[#0f8a7e]">
                @error('image')<small class="form-error">{{ $message }}</small>@enderror
            </label>
            @if ($service->image_path)
                <img src="{{ Storage::disk('public')->url($service->image_path) }}" alt="{{ $service->title }}" class="h-36 w-56 rounded-xl object-cover">
                <label class="flex items-center gap-2 text-xs font-bold text-red-600">
                    <input type="checkbox" name="remove_image" value="1" class="size-4 rounded border-slate-300 text-red-600">
                    Hapus foto saat disimpan
                </label>
            @endif
        </div>
        <label class="flex items-center gap-3 sm:col-span-2"><input type="checkbox" name="active" value="1" @checked(old('active', $service->exists ? $service->active : true)) class="size-4 rounded border-slate-300 text-[#0f8a7e] focus:ring-[#0f8a7e]"><span class="text-sm font-bold">Tampilkan sebagai layanan aktif</span></label>
    </div>
    <div class="mt-7 flex gap-3"><button class="rounded-xl bg-[#0f8a7e] px-5 py-3 font-extrabold text-white">Simpan layanan</button><a href="{{ route('admin.services.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 font-bold dark:border-slate-700">Batal</a></div>
</form>
@endsection
