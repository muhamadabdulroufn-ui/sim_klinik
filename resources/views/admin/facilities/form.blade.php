@extends('layouts.dashboard')

@section('title', $facility->exists ? 'Edit Fasilitas' : 'Tambah Fasilitas')
@section('description', 'Informasi fasilitas klinik yang tampil di website')

@section('content')
<form method="POST" action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}" enctype="multipart/form-data" class="soft-card max-w-3xl p-5 sm:p-8">
    @csrf
    @if ($facility->exists)
        @method('PUT')
    @endif
    <div class="grid gap-5 sm:grid-cols-2">
        <label class="block sm:col-span-2">
            <span class="form-label">Nama fasilitas</span>
            <input name="name" value="{{ old('name', $facility->name) }}" required maxlength="160" class="form-input">
            @error('name')<small class="form-error">{{ $message }}</small>@enderror
        </label>
        <label class="block sm:col-span-2">
            <span class="form-label">Nama fasilitas (English, opsional)</span>
            <input name="name_en" value="{{ old('name_en', $facility->name_en) }}" maxlength="160" class="form-input">
            @error('name_en')<small class="form-error">{{ $message }}</small>@enderror
        </label>
        <div class="space-y-3 sm:col-span-2">
            <label class="block">
                <span class="form-label">Gambar fasilitas (akan dipotong otomatis ke 16:9; JPG, PNG, atau WebP; maksimal 5 MB)</span>
                <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="form-input">
                @error('image')<small class="form-error">{{ $message }}</small>@enderror
            </label>
            @if ($facility->image_path)
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($facility->image_path) }}" alt="Gambar {{ $facility->name }}" class="aspect-video max-h-64 w-full rounded-2xl object-cover">
                <label class="flex items-center gap-3 text-sm font-bold">
                    <input type="checkbox" name="remove_image" value="1" @checked(old('remove_image')) class="size-4 rounded border-slate-300 text-[#0f8a7e]">
                    Hapus gambar saat disimpan
                </label>
            @endif
        </div>
        <label class="block">
            <span class="form-label">Urutan tampil</span>
            <input type="number" name="sort_order" min="0" max="999" value="{{ old('sort_order', $facility->sort_order ?? 0) }}" required class="form-input">
            @error('sort_order')<small class="form-error">{{ $message }}</small>@enderror
        </label>
    </div>
    <div class="mt-7 flex gap-3">
        <button class="rounded-xl bg-[#0f8a7e] px-5 py-3 font-extrabold text-white">Simpan fasilitas</button>
        <a href="{{ route('admin.facilities.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 font-bold dark:border-slate-700">Batal</a>
    </div>
</form>
@endsection
