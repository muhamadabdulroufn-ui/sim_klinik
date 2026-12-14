# Arsip Fitur & Halaman Antrean Pasien

Dokumen ini menyimpan seluruh kode, rute, controller, tampilan, dan catatan dependensi halaman **Antrean Pasien** (`member.queues`) yang dinonaktifkan/dihapus sementara dari sistem.

> [!NOTE]
> Tabel database `queues`, file migrasi, model `App\Models\Queue`, form request `App\Http\Requests\StoreQueueRequest`, serta halaman antrean sisi dokter (`doctor.queues.*`) **tidak dihapus** sehingga data dan struktur backend tetap aman.

---

## Ringkasan Fitur yang Diarsipkan

1. **Halaman Antrean Pasien (`GET /akun/antrean`, route `member.queues`)**
   - Menampilkan badge live **Sedang Diperiksa Klinik** (nomor antrean hari ini dengan `status = 'diperiksa'`).
   - Bagian **Antrean yang Sedang Dilakukan**: kartu untuk antrean pasien aktif (`menunggu` / `diperiksa`) berisi nomor antrean, status pill, tanggal, penjamin (`BPJS`/`UMUM`), nama dokter, dan keluhan.
   - Bagian **Riwayat Antrean**: tabel centered (`text-center align-middle`) dengan kolom:
     `No. Antrean`, `Nama`, `NIK`, `Jenis Kelamin`, `Usia` (perhitungan bulat `now()->year - birth_date->year`), `Keluhan`, `Dokter`, `Status` (tanpa kolom tanggal dan pembayaran).
2. **Pendaftaran Antrean (`POST /akun/antrean`, route `member.queues.store`)**
   - Menggunakan `App\Http\Requests\StoreQueueRequest` (`complaint`, `payer`, `date`).
   - Membuat nomor antrean otomatis format `A000001` dalam `DB::transaction()`.
3. **Navigasi & Kartu Akses Cepat**
   - Link desktop & mobile **Antrean** di `resources/views/layouts/patient.blade.php`.
   - Kartu **Antrean Saya** (dengan hitungan `$activeQueueCount`) di `resources/views/member/dashboard.blade.php`.
4. **Dependensi Halaman Ulasan (`member.reviews`)**
   - Sebelumnya, form ulasan pasien dikunci dan hanya bisa diisi jika pasien memiliki minimal satu antrean dengan `status = 'selesai'` (`$hasCompletedQueue`).
   - Saat halaman Antrean dinonaktifkan sementara, penguncian `$hasCompletedQueue` di `MemberController::reviews()` & `storeReview()` serta link `route('member.queues')` di `resources/views/member/reviews.blade.php` dibuka/dihapus sementara agar pasien tetap bisa menggunakan halaman ulasan tanpa error rute.

---

## 1. Rute (`routes/web.php`)

Di dalam grup `Route::middleware(['auth', 'role:member'])->prefix('akun')->name('member.')`:

```php
Route::get('/antrean', [MemberController::class, 'queues'])->name('queues');
Route::post('/antrean', [MemberController::class, 'storeQueue'])->middleware('throttle:5,1')->name('queues.store');
```

---

## 2. Controller (`app/Http/Controllers/MemberController.php`)

### Import yang dipakai fitur Antrean
```php
use App\Http\Requests\StoreQueueRequest;
use App\Models\Queue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
```

### Baris di `index()`
```php
'activeQueueCount' => auth()->user()->patientQueues()->whereIn('status', ['menunggu', 'diperiksa'])->count(),
```

### Method `queues()`
```php
public function queues(): View
{
    $activeQueues = auth()->user()->patientQueues()
        ->with('doctor')
        ->whereIn('status', ['menunggu', 'diperiksa'])
        ->orderBy('date')
        ->orderBy('id')
        ->get();

    $currentClinicQueue = Queue::query()
        ->with('doctor')
        ->whereDate('date', today())
        ->where('status', 'diperiksa')
        ->latest('updated_at')
        ->first();

    $queueHistory = auth()->user()->patientQueues()
        ->with('doctor')
        ->latest('date')
        ->latest('id')
        ->get();

    return view('member.queues', compact('activeQueues', 'currentClinicQueue', 'queueHistory'));
}
```

### Method `storeQueue()`
```php
public function storeQueue(StoreQueueRequest $request): RedirectResponse
{
    $queue = DB::transaction(function () use ($request): Queue {
        $queue = Queue::create([
            'patient_id' => $request->user()->id,
            'number' => 'A'.Str::upper(Str::random(8)),
            'complaint' => $request->validated('complaint'),
            'payer' => $request->validated('payer'),
            'status' => 'menunggu',
            'date' => $request->validated('date'),
        ]);
        $queue->update(['number' => 'A'.str_pad((string) $queue->id, 6, '0', STR_PAD_LEFT)]);

        return $queue;
    });

    return redirect()->route('member.dashboard')->with('toast', "Pendaftaran berhasil. Nomor antrean Anda {$queue->number}.");
}
```

### Pembatasan di `reviews()` dan `storeReview()` (Asli Sebelum Dinonaktifkan)
```php
public function reviews(): View
{
    $hasCompletedQueue = auth()->user()->patientQueues()->where('status', 'selesai')->exists();

    $reviews = Review::query()
        ->where('patient_id', auth()->id())
        ->latest()
        ->get();

    return view('member.reviews', compact('reviews', 'hasCompletedQueue'));
}

public function storeReview(Request $request): RedirectResponse
{
    if (! $request->user()->patientQueues()->where('status', 'selesai')->exists()) {
        return redirect()->route('member.reviews')
            ->with('toast', 'Ulasan hanya dapat diberikan setelah antrean kunjungan Anda selesai.');
    }
    // ... lanjut validasi & Review::create()
}
```

---

## 3. View Lengkap (`resources/views/member/queues.blade.php`)

```blade
@extends('layouts.patient')

@section('title', 'Antrean Klinik')

@section('content')
@php
    $user = auth()->user();
    $patientAge = $user->birth_date ? (now()->year - $user->birth_date->year) : null;
    $patientGender = match (strtolower((string) $user->gender)) {
        'l', 'laki-laki' => 'Laki-laki',
        'p', 'perempuan' => 'Perempuan',
        default => $user->gender ? ucfirst($user->gender) : '—',
    };
@endphp
<div class="space-y-8">
    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end justify-between pb-6 border-b border-onyx/10 dark:border-fern/20">
        <div>
            <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider block mb-1">
                Informasi Antrean Pasien
            </span>
            <h1 class="text-3xl sm:text-5xl font-display font-black tracking-tight text-onyx dark:text-white">
                Antrean <span class="text-verdant dark:text-sprout">Sedang Berjalan &amp; Riwayat</span>
            </h1>
            <p class="mt-2 text-sm text-onyx/75 dark:text-fern">
                Pantau nomor antrean yang sedang diperiksa saat ini serta riwayat kunjungan Anda.
            </p>
        </div>

        @if ($currentClinicQueue)
            <div class="inline-flex items-center gap-3 rounded-2xl border border-verdant/25 dark:border-sprout/40 bg-sproutWash/70 dark:bg-moss px-4 py-2.5 self-start sm:self-end">
                <span class="size-2.5 rounded-full bg-verdant dark:bg-sprout animate-ping"></span>
                <div class="text-xs">
                    <span class="block text-sage dark:text-fern font-semibold">Sedang Diperiksa Klinik</span>
                    <strong class="font-mono text-sm font-black text-verdant dark:text-sprout">{{ $currentClinicQueue->number }}</strong>
                </div>
            </div>
        @endif
    </div>

    {{-- Antrean Yang Sedang Dilakukan --}}
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-display font-black text-onyx dark:text-white">Antrean yang Sedang Dilakukan</h2>
            <span class="text-xs font-bold text-verdant dark:text-sprout">{{ $activeQueues->count() }} Antrean Aktif</span>
        </div>

        @if ($activeQueues->count())
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($activeQueues as $queue)
                    <article class="rounded-[24px] border border-verdant/25 dark:border-sprout/35 bg-white dark:bg-[#1a2d1d] p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between gap-3">
                            <span class="font-mono text-2xl font-black text-verdant dark:text-sprout">{{ $queue->number }}</span>
                            <span class="status-pill {{ $queue->status === 'diperiksa' ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' : 'bg-sproutWash text-verdant dark:bg-moss dark:text-sprout' }}">
                                {{ $queue->status === 'diperiksa' ? 'Sedang Diperiksa' : 'Menunggu Panggilan' }}
                            </span>
                        </div>
                        <div class="space-y-1 text-xs text-sage dark:text-fern">
                            <p>{{ $queue->date->translatedFormat('l, d F Y') }} &middot; {{ strtoupper($queue->payer) }}</p>
                            <p>Dokter: <strong class="text-onyx dark:text-white">{{ $queue->doctor?->name ?? 'Menunggu penugasan dokter' }}</strong></p>
                        </div>
                        @if ($queue->complaint)
                            <p class="rounded-xl bg-bone/60 dark:bg-forest/70 px-3.5 py-2.5 text-xs text-onyx/90 dark:text-bone leading-5">
                                {{ $queue->complaint }}
                            </p>
                        @endif
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-[24px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-8 text-center">
                <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-bone dark:bg-forest text-sage dark:text-fern">
                    <x-icon name="list-ordered" class="size-6" />
                </span>
                <p class="mt-3 font-bold text-onyx dark:text-white">Tidak ada antrean yang sedang berlangsung</p>
                <p class="mt-1 text-xs text-sage dark:text-fern">Antrean aktif Anda (menunggu atau sedang diperiksa) akan tampil di bagian ini.</p>
            </div>
        @endif
    </section>

    {{-- Riwayat Antrean --}}
    <section class="rounded-[28px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] overflow-hidden shadow-sm">
        <div class="flex items-center justify-between border-b border-onyx/10 dark:border-fern/20 p-6 sm:p-7">
            <div>
                <span class="text-xs font-mono font-bold text-verdant dark:text-sprout uppercase tracking-wider">Kunjungan Anda</span>
                <h2 class="mt-1 text-xl font-display font-black text-onyx dark:text-white">Riwayat Antrean</h2>
            </div>
            <span class="grid size-11 place-items-center rounded-xl bg-sproutWash dark:bg-moss text-verdant dark:text-sprout">
                <x-icon name="calendar" />
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[960px] text-center text-sm">
                <thead class="border-b border-onyx/10 dark:border-fern/20 bg-bone/60 dark:bg-forest/70 text-[11px] font-extrabold uppercase tracking-wider text-sage dark:text-fern">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-3.5">No. Antrean</th>
                        <th class="whitespace-nowrap px-5 py-3.5">Nama</th>
                        <th class="whitespace-nowrap px-5 py-3.5">NIK</th>
                        <th class="whitespace-nowrap px-5 py-3.5">Jenis Kelamin</th>
                        <th class="whitespace-nowrap px-5 py-3.5">Usia</th>
                        <th class="whitespace-nowrap px-5 py-3.5 min-w-[200px]">Keluhan</th>
                        <th class="whitespace-nowrap px-5 py-3.5">Dokter</th>
                        <th class="whitespace-nowrap px-5 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-onyx/10 dark:divide-fern/15">
                    @forelse ($queueHistory as $queue)
                        <tr class="transition hover:bg-bone/40 dark:hover:bg-white/[0.03]">
                            <td class="whitespace-nowrap px-5 py-4 align-middle font-mono text-sm font-black text-verdant dark:text-sprout">
                                {{ $queue->number }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 align-middle text-sm font-bold text-onyx dark:text-white">
                                {{ $user->name }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 align-middle font-mono text-xs text-sage dark:text-fern">
                                {{ $user->nik ?? '—' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 align-middle text-xs font-semibold text-onyx dark:text-bone">
                                {{ $patientGender }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 align-middle text-sm font-bold text-onyx dark:text-white">
                                {{ $patientAge !== null ? $patientAge . ' tahun' : '—' }}
                            </td>
                            <td class="max-w-xs px-5 py-4 align-middle text-xs leading-5 text-onyx/90 dark:text-bone">
                                {{ $queue->complaint ?: '—' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 align-middle text-xs font-semibold text-sage dark:text-fern">
                                {{ $queue->doctor?->name ?? 'Menunggu dokter' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 align-middle">
                                <span class="status-pill {{ $queue->status === 'selesai' ? 'bg-emerald-100 text-emerald-700 dark:bg-moss dark:text-sprout' : ($queue->status === 'diperiksa' ? 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-300' : 'bg-bone text-onyx dark:bg-forest dark:text-fern') }}">
                                    {{ ucfirst($queue->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-bone dark:bg-forest text-sage dark:text-fern">
                                    <x-icon name="calendar" class="size-6" />
                                </span>
                                <p class="mt-3 font-bold text-onyx dark:text-white">Belum ada riwayat antrean</p>
                                <p class="mt-1 text-xs text-sage dark:text-fern">Riwayat antrean kunjungan Anda akan tercatat di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
```

---

## 4. Potongan Navigasi (`resources/views/layouts/patient.blade.php`)

### Desktop Menu
```blade
<a href="{{ route('member.queues') }}" class="{{ request()->routeIs('member.queues*') ? 'text-sprout font-extrabold' : 'text-white hover:text-sprout' }} transition-colors">
    Antrean
</a>
```

### Mobile Menu
```blade
<a href="{{ route('member.queues') }}" class="block px-3 py-2.5 text-base font-semibold {{ request()->routeIs('member.queues*') ? 'text-sprout bg-white/10' : 'text-white hover:text-sprout hover:bg-white/10' }} rounded-xl transition-colors">Antrean</a>
```

---

## 5. Kartu Dashboard (`resources/views/member/dashboard.blade.php`)

Ubah grid kembali dari `lg:grid-cols-2` ke `lg:grid-cols-3`, lalu tambahkan kartu ini sebagai kartu pertama:

```blade
<a href="{{ route('member.queues') }}" class="group flex items-start gap-4 rounded-[24px] border border-onyx/10 dark:border-fern/20 bg-white dark:bg-[#1a2d1d] p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-sprout/60 hover:shadow-lg">
    <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-sproutWash dark:bg-moss text-verdant dark:text-sprout transition group-hover:bg-sprout group-hover:text-forest">
        <x-icon name="list-ordered" class="size-6" />
    </span>
    <div>
        <h3 class="font-display font-extrabold text-onyx dark:text-white">Antrean Saya</h3>
        <p class="mt-1 text-xs text-sage dark:text-fern">{{ $activeQueueCount }} antrean aktif &amp; riwayat</p>
    </div>
</a>
```

---

## 6. Cara Mengembalikan Fitur Antrean

1. Buat ulang file `resources/views/member/queues.blade.php` dari bagian **3**.
2. Tambahkan kembali rute di bagian **1** ke `routes/web.php`.
3. Tambahkan kembali import, `activeQueueCount`, method `queues()`, `storeQueue()`, dan (jika diinginkan) validasi `$hasCompletedQueue` di `app/Http/Controllers/MemberController.php` dari bagian **2**.
4. Tambahkan kembali link desktop & mobile di `resources/views/layouts/patient.blade.php` dari bagian **4**.
5. Kembalikan grid `lg:grid-cols-3` dan kartu **Antrean Saya** di `resources/views/member/dashboard.blade.php` dari bagian **5**.
6. Kembalikan kondisi `@if ($hasCompletedQueue)` dan blok `@else` (beserta tombol ke `route('member.queues')`) di `resources/views/member/reviews.blade.php`.
7. Jalankan `php artisan view:clear` dan `php artisan route:clear`.

---

## 7. Form Request Referensi (`app/Http/Requests/StoreQueueRequest.php`)

```php
public function authorize(): bool
{
    return $this->user()?->role === 'member';
}

public function rules(): array
{
    return [
        'complaint' => ['required', 'string', 'max:2000'],
        'payer' => ['required', Rule::in(['bpjs', 'umum'])],
        'date' => ['required', 'date', 'after_or_equal:today'],
    ];
}
```
