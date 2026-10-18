<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OpeningHoursController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;
use App\Http\Controllers\Doctor\MedicalRecordController;
use App\Http\Controllers\Doctor\QueueController as DoctorQueueController;
use App\Http\Controllers\Doctor\ScheduleController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', PublicController::class)->name('home');
Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');
Route::post('/chat', ChatController::class)->middleware('throttle:12,1')->name('chat');

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:member'])->prefix('akun')->name('member.')->group(function (): void {
    Route::get('/', [MemberController::class, 'index'])->name('dashboard');
    Route::post('/antrean', [MemberController::class, 'storeQueue'])->middleware('throttle:5,1')->name('queues.store');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,super_admin'])->group(function (): void {
    Route::get('/', AdminDashboardController::class)->name('dashboard');
    Route::get('/konten', [ContentController::class, 'edit'])->name('content.edit');
    Route::put('/konten', [ContentController::class, 'update'])->name('content.update');
    Route::delete('/konten/video', [ContentController::class, 'removeVideo'])->name('content.video.destroy');
    Route::get('/jam-pelayanan', [OpeningHoursController::class, 'edit'])->name('opening-hours.edit');
    Route::put('/jam-pelayanan', [OpeningHoursController::class, 'update'])->name('opening-hours.update');
    Route::resource('/layanan', AdminServiceController::class)->except('show')->names('services');
    Route::resource('/fasilitas', FacilityController::class)->except('show')->parameters(['fasilitas' => 'facility'])->names('facilities');
    Route::middleware('role:super_admin')->group(function (): void {
        Route::resource('/akun', AccountController::class)->except('show')->parameters(['akun' => 'user'])->names('accounts');
    });
});

Route::prefix('dokter')->name('doctor.')->middleware(['auth', 'role:dokter'])->group(function (): void {
    Route::get('/', DoctorDashboardController::class)->name('dashboard');
    Route::get('/antrean', [DoctorQueueController::class, 'index'])->name('queues.index');
    Route::post('/antrean/{queue}/panggil', [DoctorQueueController::class, 'call'])->name('queues.call');
    Route::get('/antrean/{queue}/periksa', [DoctorQueueController::class, 'exam'])->name('queues.exam');
    Route::post('/antrean/{queue}/rekam-medis', [MedicalRecordController::class, 'store'])->name('records.store');
    Route::get('/rekam-medis', [MedicalRecordController::class, 'index'])->name('records.index');
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedules.index');
});
