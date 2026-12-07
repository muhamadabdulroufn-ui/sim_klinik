<?php

use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OpeningHoursController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;
use App\Http\Controllers\Doctor\MedicalRecordController;
use App\Http\Controllers\Doctor\ReportController;
use App\Http\Controllers\Doctor\ScheduleController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/media/{path}', function (string $path) {
    $disk = Storage::disk('public');
    abort_unless($disk->exists($path), 404);

    return $disk->response($path);
})->where('path', '.*')->name('media.serve');

Route::get('/', PublicController::class)->name('home');
Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');
Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('lang.switch');
Route::post('/chat', ChatController::class)->middleware('throttle:12,1')->name('chat');

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});
Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::post('/preferensi-tema', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate(['theme' => ['required', 'in:light,dark']]);
    $request->user()->update(['preferred_theme' => $validated['theme']]);

    return response()->noContent();
})->middleware('auth')->name('theme.preference');

Route::middleware(['auth', 'role:member'])->prefix('akun')->name('member.')->group(function (): void {
    Route::get('/', [MemberController::class, 'index'])->name('dashboard');
    Route::get('/skrining', [MemberController::class, 'screening'])->name('screening');
    Route::post('/skrining', [MemberController::class, 'storeScreening'])->middleware('throttle:10,1')->name('screening.store');
    Route::get('/konsultasi', [MemberController::class, 'consultation'])->name('consultation');
    Route::post('/konsultasi', [MemberController::class, 'storeConsultation'])->middleware('throttle:10,1')->name('consultation.store');
    Route::get('/ulasan', [MemberController::class, 'reviews'])->name('reviews');
    Route::post('/ulasan', [MemberController::class, 'storeReview'])->middleware('throttle:5,1')->name('reviews.store');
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
    Route::resource('/promo', PromoController::class)->except('show')->parameters(['promo' => 'promo'])->names('promos');
    Route::middleware('role:super_admin')->group(function (): void {
        Route::resource('/akun', AccountController::class)->except('show')->parameters(['akun' => 'user'])->names('accounts');
        Route::get('/konfigurasi', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/konfigurasi', [SettingController::class, 'update'])->name('settings.update');
    });
});

Route::prefix('dokter')->name('doctor.')->middleware(['auth', 'role:dokter'])->group(function (): void {
    Route::get('/', fn () => redirect()->route('doctor.reports.index'))->name('dashboard');
    Route::get('/rekam-medis', [MedicalRecordController::class, 'index'])->name('records.index');
    Route::get('/jadwal', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::patch('/laporan/konsultasi/{consultation}', [ReportController::class, 'updateConsultationStatus'])->name('reports.consultation.status');
    Route::get('/laporan/export', [ReportController::class, 'export'])->name('reports.export');
});
