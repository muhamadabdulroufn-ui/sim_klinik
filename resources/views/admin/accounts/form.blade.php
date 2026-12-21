@extends('layouts.dashboard')

@section('title', $account->exists ? 'Edit Akun' : 'Tambah Akun')
@section('description', 'Akun admin, dokter, atau member')

@section('content')
<form method="POST" action="{{ $account->exists ? route('admin.accounts.update', $account) : route('admin.accounts.store') }}" class="soft-card max-w-3xl p-5 sm:p-8">
    @csrf @if ($account->exists) @method('PUT') @endif
    <div class="grid gap-5 sm:grid-cols-2">
        <label class="block sm:col-span-2"><span class="form-label">Nama lengkap</span><input name="name" value="{{ old('name', $account->name) }}" required class="form-input">@error('name')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block sm:col-span-2"><span class="form-label">Email</span><input type="email" name="email" value="{{ old('email', $account->email) }}" required class="form-input">@error('email')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block"><span class="form-label">Peran</span><select name="role" class="form-input">@foreach (['member' => 'Member', 'dokter' => 'Dokter', 'admin' => 'Admin'] as $role => $label)<option value="{{ $role }}" @selected(old('role', $account->role ?: 'member') === $role)>{{ $label }}</option>@endforeach</select></label>
        <label class="flex items-center gap-3 self-end pb-3"><input type="checkbox" name="active" value="1" @checked(old('active', $account->exists ? $account->active : true)) class="size-4 rounded border-slate-300 text-[#0f8a7e]"><span class="text-sm font-bold">Akun aktif</span></label>
        <label class="block"><span class="form-label">No. Telepon / WhatsApp</span><input name="phone" value="{{ old('phone', $account->phone) }}" maxlength="20" placeholder="08..." class="form-input">@error('phone')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block"><span class="form-label">Spesialisasi (khusus Dokter, opsional)</span><input name="specialization" value="{{ old('specialization', $account->specialization) }}" maxlength="120" placeholder="Contoh: Dokter Umum / Dokter Gigi" class="form-input">@error('specialization')<small class="form-error">{{ $message }}</small>@enderror</label>
        <p class="text-xs leading-5 text-slate-500 sm:col-span-2">Data identitas berikut wajib jika peran akun adalah member.</p>
        <label class="block"><span class="form-label">NIK (16 digit)</span><input name="nik" value="{{ old('nik', $account->nik) }}" inputmode="numeric" maxlength="16" pattern="[0-9]{16}" class="form-input">@error('nik')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block"><span class="form-label">BPJS (13 digit, opsional)</span><input name="bpjs" value="{{ old('bpjs', $account->bpjs) }}" inputmode="numeric" maxlength="13" pattern="[0-9]{13}" class="form-input">@error('bpjs')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block"><span class="form-label">Tempat lahir</span><input name="birth_place" value="{{ old('birth_place', $account->birth_place) }}" class="form-input">@error('birth_place')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block"><span class="form-label">Tanggal lahir</span><input type="date" name="birth_date" value="{{ old('birth_date', $account->birth_date?->format('Y-m-d')) }}" max="{{ today()->toDateString() }}" class="form-input">@error('birth_date')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block"><span class="form-label">Jenis kelamin</span><select name="gender" class="form-input"><option value="">Pilih</option><option value="perempuan" @selected(old('gender', $account->gender) === 'perempuan')>Perempuan</option><option value="laki-laki" @selected(old('gender', $account->gender) === 'laki-laki')>Laki-laki</option></select></label>
        <label class="block sm:col-span-2"><span class="form-label">Alamat</span><textarea name="address" rows="3" class="form-input">{{ old('address', $account->address) }}</textarea>@error('address')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block"><span class="form-label">Kata sandi {{ $account->exists ? '(kosongkan jika tidak diubah)' : '' }}</span><input type="password" name="password" minlength="6" {{ $account->exists ? '' : 'required' }} class="form-input">@error('password')<small class="form-error">{{ $message }}</small>@enderror</label>
        <label class="block"><span class="form-label">Ulangi kata sandi</span><input type="password" name="password_confirmation" minlength="6" class="form-input"></label>
    </div>
    <div class="mt-7 flex gap-3"><button class="rounded-xl bg-[#0f8a7e] px-5 py-3 font-extrabold text-white">Simpan akun</button><a href="{{ route('admin.accounts.index') }}" class="rounded-xl border border-slate-200 px-5 py-3 font-bold dark:border-slate-700">Batal</a></div>
</form>
@endsection
