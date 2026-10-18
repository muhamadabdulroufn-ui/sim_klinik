@extends('layouts.dashboard')

@section('title', 'Fasilitas')
@section('description', 'Atur daftar fasilitas yang tampil pada halaman publik')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h2 class="text-lg font-extrabold">Daftar fasilitas klinik</h2>
        <p class="mt-1 text-sm text-slate-500">Fasilitas di sini akan ditampilkan pada bagian Fasilitas di website.</p>
    </div>
    <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0f8a7e] px-4 py-3 text-sm font-extrabold text-white hover:bg-[#0c756b]"><x-icon name="plus" class="size-4" /> Tambah fasilitas</a>
</div>
<div class="grid gap-4 lg:grid-cols-2">
    @forelse ($facilities as $facility)
        <article class="soft-card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div class="flex items-start gap-4">
                @if ($facility->image_path)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($facility->image_path) }}" alt="Gambar {{ $facility->name }}" class="aspect-video w-28 shrink-0 rounded-xl object-cover">
                @else
                    <span class="grid aspect-video w-28 shrink-0 place-items-center rounded-2xl bg-teal-50 text-[#0f8a7e] dark:bg-teal-950"><x-icon name="check" /></span>
                @endif
                <div>
                    <h3 class="font-extrabold">{{ $facility->name }}</h3>
                    @if ($facility->name_en)
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $facility->name_en }}</p>
                    @endif
                    <p class="mt-2 text-xs text-slate-400">Urutan {{ $facility->sort_order }}</p>
                </div>
            </div>
            <div class="flex shrink-0 gap-2">
                <a href="{{ route('admin.facilities.edit', $facility) }}" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-bold hover:bg-slate-50 dark:border-slate-700 dark:hover:bg-slate-800">Edit</a>
                <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="rounded-xl border border-red-200 px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 dark:border-red-900 dark:hover:bg-red-950">Hapus</button>
                </form>
            </div>
        </article>
    @empty
        <div class="soft-card p-10 text-center text-slate-500 lg:col-span-2">Belum ada fasilitas klinik. Tambahkan fasilitas agar tampil di halaman publik.</div>
    @endforelse
</div>
<div class="mt-6">{{ $facilities->links() }}</div>
@endsection
