@extends('layouts.dashboard')

@section('title', $promo->exists ? 'Edit Promo' : 'Tambah Promo')
@section('description', 'Informasi promo dan banner klinik')

@section('content')
<form method="POST" action="{{ $promo->exists ? route('admin.promos.update', $promo) : route('admin.promos.store') }}" enctype="multipart/form-data" class="soft-card max-w-3xl p-5 sm:p-8">
    @csrf @if ($promo->exists) @method('PUT') @endif
    <div class="grid gap-5 sm:grid-cols-2">
        <label class="block sm:col-span-2"><span class="form-label">Judul promo</span><input name="title" value="{{ old('title', $promo->title) }}" required class="form-input" placeholder="Contoh: Promo Vaksin Flu 50%">@error('title')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block sm:col-span-2"><span class="form-label">Deskripsi</span><textarea name="description" rows="4" required class="form-input" placeholder="Jelaskan detail promo...">{{ old('description', $promo->description) }}</textarea>@error('description')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block sm:col-span-2"><span class="form-label">Promo title (English)</span><input name="title_en" value="{{ old('title_en', $promo->title_en) }}" class="form-input">@error('title_en')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block sm:col-span-2"><span class="form-label">Description (English)</span><textarea name="description_en" rows="3" class="form-input">{{ old('description_en', $promo->description_en) }}</textarea>@error('description_en')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block sm:col-span-2">
            <span class="form-label">Banner (gambar)</span>
            @if ($promo->banner_path)
                <div class="mb-3 overflow-hidden rounded-xl">
                    <img src="{{ Storage::disk('public')->url($promo->banner_path) }}" alt="Banner {{ $promo->title }}" class="aspect-video w-full max-w-md object-cover">
                </div>
                <label class="mb-3 flex items-center gap-2 text-xs font-bold text-red-600">
                    <input type="checkbox" name="remove_banner" value="1" class="size-4 rounded border-slate-300 text-red-600">
                    Hapus banner saat disimpan
                </label>
            @endif
            <input type="file" name="banner" accept="image/*" class="form-input file:mr-4 file:rounded-lg file:border-0 file:bg-teal-50 file:px-4 file:py-2 file:text-sm file:font-bold file:text-[#0f8a7e] dark:file:bg-teal-950">
            <small class="mt-1 block text-xs text-slate-500">Format: JPG, PNG, WebP. Maks 2 MB. Rasio 16:9 disarankan.</small>
            @error('banner')<small class="form-error">{{ $message }}</small>@enderror
        </label>
        <label class="block"><span class="form-label">Tanggal mulai (opsional)</span><input type="date" name="starts_at" value="{{ old('starts_at', $promo->starts_at?->toDateString()) }}" class="form-input">@error('starts_at')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block"><span class="form-label">Tanggal berakhir (opsional)</span><input type="date" name="ends_at" value="{{ old('ends_at', $promo->ends_at?->toDateString()) }}" class="form-input">@error('ends_at')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="flex items-center gap-3 sm:col-span-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $promo->exists ? $promo->is_active : true)) class="size-4 rounded border-slate-300 text-[#0f8a7e] focus:ring-[#0f8a7e]"><span class="text-sm font-bold">Tampilkan sebagai promo aktif</span></label>
    </div>
    <div class="mt-7 flex gap-3"><button class="rounded-xl bg-[#0f8a7e] px-5 py-3 font-extrabold text-white hover:bg-[#0c756b]">Simpan promo</button><a href="{{ route('admin.promos.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 font-bold dark:border-slate-700">Batal</a></div>
</form>
@endsection
