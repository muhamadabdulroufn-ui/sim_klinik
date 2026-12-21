@extends('layouts.dashboard')

@section('title', 'Promo & Banner')
@section('description', 'Kelola promo dan banner yang tampil pada halaman publik')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-lg font-extrabold">Daftar promo klinik</h2>
        <p class="mt-1 text-sm text-slate-500">Banner promosi aktif akan ditampilkan pada halaman landing page.</p>
    </div>
    <a href="{{ route('admin.promos.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0f8a7e] px-4 py-3 text-sm font-extrabold text-white hover:bg-[#0c756b]"><x-icon name="plus" class="size-4" /> Tambah promo</a>
</div>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @forelse ($promos as $promo)
        <article class="soft-card overflow-hidden">
            @if ($promo->banner_path)
                <img src="{{ Storage::disk('public')->url($promo->banner_path) }}" alt="{{ $promo->title }}" class="aspect-video w-full object-cover" loading="lazy">
            @else
                <div class="grid aspect-video place-items-center bg-teal-50 text-[#0f8a7e] dark:bg-teal-950"><x-icon name="image" class="size-12" /></div>
            @endif
            <div class="p-5">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h3 class="truncate font-extrabold">{{ $promo->title }}</h3>
                            @if ($promo->is_active)
                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-extrabold text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300">Aktif</span>
                            @else
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-extrabold text-slate-500 dark:bg-slate-800 dark:text-slate-400">Nonaktif</span>
                            @endif
                        </div>
                        <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-500 dark:text-slate-400">{{ $promo->description }}</p>
                        @if ($promo->starts_at || $promo->ends_at)
                            <p class="mt-2 text-xs text-slate-400">
                                @if ($promo->starts_at) {{ $promo->starts_at->format('d M Y') }} @endif
                                @if ($promo->starts_at && $promo->ends_at) — @endif
                                @if ($promo->ends_at) {{ $promo->ends_at->format('d M Y') }} @endif
                            </p>
                        @endif
                    </div>
                </div>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('admin.promos.edit', $promo) }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">Edit</a>
                    <form method="POST" action="{{ route('admin.promos.destroy', $promo) }}" onsubmit="return confirm('Hapus promo ini?')">
                        @csrf @method('DELETE')
                        <button class="rounded-xl border border-red-200 px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 dark:border-red-900 dark:hover:bg-red-950">Hapus</button>
                    </form>
                </div>
            </div>
        </article>
    @empty
        <div class="soft-card p-10 text-center text-slate-500 sm:col-span-2 lg:col-span-3">
            <span class="mx-auto grid size-14 place-items-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800"><x-icon name="image" class="size-7" /></span>
            <p class="mt-3 font-bold">Belum ada promo</p>
            <p class="mt-1 text-sm">Buat promo pertama untuk ditampilkan di halaman utama.</p>
        </div>
    @endforelse
</div>
<div class="mt-6">{{ $promos->links() }}</div>
@endsection
