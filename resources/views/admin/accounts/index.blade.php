@extends('layouts.dashboard')

@section('title', 'Kelola Akun')
@section('description', 'Kelola akun member, dokter, dan administrator')

@section('content')
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between"><div><h2 class="text-lg font-extrabold">Akun pengguna</h2><p class="mt-1 text-sm text-slate-500">Halaman ini hanya tersedia untuk super administrator.</p></div><a href="{{ route('admin.accounts.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0f8a7e] px-4 py-3 text-sm font-extrabold text-white"><x-icon name="plus" class="size-4" /> Tambah akun</a></div>
<form method="GET" role="search" class="account-search">
    <label class="account-search__field">
        <span class="account-search__icon"><x-icon name="search" /></span>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email" aria-label="Cari nama atau email" class="account-search__input">
    </label>
    <button type="submit" class="account-search__submit">Cari</button>
</form>
<section class="soft-card overflow-hidden"><div class="overflow-x-auto"><table class="w-full min-w-[700px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500 dark:bg-slate-900"><tr><th class="px-5 py-4">Nama</th><th class="px-5 py-4">Email</th><th class="px-5 py-4">Peran</th><th class="px-5 py-4">Status</th><th class="px-5 py-4 text-right">Aksi</th></tr></thead><tbody class="divide-y divide-slate-100 dark:divide-slate-800">
    @forelse ($users as $user)
        <tr><td class="px-5 py-4 font-bold">{{ $user->name }}</td><td class="px-5 py-4 text-slate-500">{{ $user->email }}</td><td class="px-5 py-4 capitalize">{{ str_replace('_', ' ', $user->role) }}</td><td class="px-5 py-4"><span class="status-pill {{ $user->active ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950 dark:text-emerald-300' : 'bg-red-50 text-red-700 dark:bg-red-950 dark:text-red-300' }}">{{ $user->active ? 'Aktif' : 'Nonaktif' }}</span></td><td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.accounts.edit', $user) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold dark:border-slate-700">Edit</a><form method="POST" action="{{ route('admin.accounts.destroy', $user) }}" onsubmit="return confirm('Hapus akun ini? Rekam medis pasien tetap disimpan.')">@csrf @method('DELETE')<button class="rounded-lg border border-red-200 px-3 py-2 text-xs font-bold text-red-600 dark:border-red-900">Hapus</button></form></div></td></tr>
    @empty
        <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Akun belum tersedia.</td></tr>
    @endforelse
</tbody></table></div></section>
<div class="mt-5">{{ $users->links() }}</div>
@endsection
