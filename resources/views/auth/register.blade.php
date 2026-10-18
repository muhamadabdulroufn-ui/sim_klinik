@extends('layouts.app')

@section('title', 'Daftar Pasien — KLIK UNUSA')

@section('content')
<main class="min-h-screen px-4 py-10 sm:px-6">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#0f8a7e]"><x-icon name="arrow-right" class="rotate-180" /> Kembali ke beranda</a>
        <div class="mt-7 rounded-[2rem] border border-slate-100 bg-white p-6 shadow-xl shadow-slate-900/5 dark:border-slate-800 dark:bg-slate-900 sm:p-10">
            <p class="text-sm font-bold uppercase tracking-[.18em] text-[#0f8a7e]">Akun pasien</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight">Daftar sebagai member</h1>
            <p class="mt-2 text-slate-500 dark:text-slate-400">Lengkapi data berikut untuk mengakses layanan KLIK Pratama UNUSA.</p>
            <form method="POST" action="{{ route('register.store') }}" class="mt-8 grid gap-5 sm:grid-cols-2">
                @csrf
                <label class="block sm:col-span-2"><span class="form-label">Nama lengkap</span><input name="name" value="{{ old('name') }}" required class="form-input">@error('name')<small class="form-error">{{ $message }}</small>@enderror</label>
                <label class="block"><span class="form-label">NIK (16 digit)</span><input name="nik" value="{{ old('nik') }}" inputmode="numeric" minlength="16" maxlength="16" pattern="[0-9]{16}" required class="form-input">@error('nik')<small class="form-error">{{ $message }}</small>@enderror</label>
                <label class="block"><span class="form-label">Nomor BPJS (opsional)</span><input name="bpjs" value="{{ old('bpjs') }}" inputmode="numeric" minlength="13" maxlength="13" pattern="[0-9]{13}" class="form-input">@error('bpjs')<small class="form-error">{{ $message }}</small>@enderror</label>
                <label class="block"><span class="form-label">Tempat lahir</span><input name="birth_place" value="{{ old('birth_place') }}" required class="form-input">@error('birth_place')<small class="form-error">{{ $message }}</small>@enderror</label>
                <label class="block"><span class="form-label">Tanggal lahir</span><input type="date" name="birth_date" value="{{ old('birth_date') }}" max="{{ today()->toDateString() }}" required class="form-input">@error('birth_date')<small class="form-error">{{ $message }}</small>@enderror</label>
                <label class="block"><span class="form-label">Jenis kelamin (opsional)</span><select name="gender" class="form-input"><option value="">Pilih jenis kelamin</option><option value="perempuan" @selected(old('gender') === 'perempuan')>Perempuan</option><option value="laki-laki" @selected(old('gender') === 'laki-laki')>Laki-laki</option></select>@error('gender')<small class="form-error">{{ $message }}</small>@enderror</label>
                <label class="block sm:col-span-2"><span class="form-label">Alamat</span><textarea name="address" rows="3" required class="form-input">{{ old('address') }}</textarea>@error('address')<small class="form-error">{{ $message }}</small>@enderror</label>
                <label class="block sm:col-span-2"><span class="form-label">Email</span><input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required class="form-input">@error('email')<small class="form-error">{{ $message }}</small>@enderror</label>
                <label class="block"><span class="form-label">Kata sandi</span><input type="password" name="password" minlength="6" autocomplete="new-password" required class="form-input">@error('password')<small class="form-error">{{ $message }}</small>@enderror</label>
                <label class="block"><span class="form-label">Ulangi kata sandi</span><input type="password" name="password_confirmation" minlength="6" autocomplete="new-password" required class="form-input"></label>
                <div class="sm:col-span-2"><button class="w-full rounded-2xl bg-[#0f8a7e] px-5 py-3.5 font-bold text-white shadow-lg shadow-[#0f8a7e]/20 hover:bg-[#0c756b]">Buat akun pasien</button><p class="mt-4 text-center text-sm text-slate-500">Sudah terdaftar? <a href="{{ route('login') }}" class="font-bold text-[#0f8a7e]">Masuk</a></p></div>
            </form>
        </div>
    </div>
</main>
@endsection
