@extends('layouts.dashboard')

@section('title', 'Layanan')
@section('description', 'Atur daftar layanan yang tampil pada halaman publik')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"><div><h2 class="text-lg font-extrabold">Daftar layanan klinik</h2><p class="mt-1 text-sm text-slate-500">Layanan aktif akan ditampilkan pada website publik.</p></div><a href="{{ route('admin.services.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0f8a7e] px-4 py-3 text-sm font-extrabold text-white hover:bg-[#0c756b]"><x-icon name="plus" class="size-4" /> Tambah layanan</a></div>
<div class="grid gap-4 lg:grid-cols-2">
    @forelse ($services as $service)
        <article class="soft-card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6"><div class="flex items-start gap-4"><span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-teal-50 text-[#0f8a7e] dark:bg-teal-950"><x-icon :name="$service->icon" /></span><div><div class="flex flex-wrap items-center gap-2"><h3 class="font-extrabold">{{ $service->title }}</h3><span class="status-pill {{ $service->active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400' }}">{{ $service->active ? 'Aktif' : 'Nonaktif' }}</span></div><p class="mt-2 max-w-xl text-sm leading-6 text-slate-500 dark:text-slate-400">{{ $service->description }}</p><p class="mt-2 text-xs text-slate-400">Urutan {{ $service->sort_order }}</p></div></div><div class="flex shrink-0 gap-2"><a href="{{ route('admin.services.edit', $service) }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">Edit</a><form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Hapus layanan ini?')">@csrf @method('DELETE')<button class="rounded-xl border border-red-200 px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 dark:border-red-900 dark:hover:bg-red-950">Hapus</button></form></div></article>
    @empty
        <div class="soft-card p-10 text-center text-slate-500 lg:col-span-2">Belum ada layanan klinik.</div>
    @endforelse
</div>
<div class="mt-6">{{ $services->links() }}</div>
@endsection
