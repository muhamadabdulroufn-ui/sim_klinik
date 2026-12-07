<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorSchedule;
use App\Models\MedicalRecord;
use App\Models\Screening;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = today();

        return view('doctor.dashboard', [
            'stats' => [
                ['label' => __('Skrining Hari Ini'), 'value' => Screening::query()->whereDate('created_at', $today)->count(), 'icon' => 'activity', 'tone' => 'bg-sky-500'],
                ['label' => __('Indikasi Darurat'), 'value' => Screening::query()->whereDate('created_at', $today)->where('is_emergency', true)->count(), 'icon' => 'shield-plus', 'tone' => 'bg-rose-500'],
                ['label' => __('Rekam Medis Saya'), 'value' => MedicalRecord::query()->where('doctor_id', auth()->id())->count(), 'icon' => 'clipboard-heart', 'tone' => 'bg-emerald-500'],
                ['label' => __('Pasien Terdaftar'), 'value' => User::query()->where('role', 'member')->count(), 'icon' => 'users', 'tone' => 'bg-slate-700'],
            ],
            'recentScreenings' => Screening::query()->with('patient')->latest()->limit(8)->get(),
            'todaySchedules' => DoctorSchedule::query()->where('doctor_id', auth()->id())->where('day_of_week', $today->dayOfWeek)->where('active', true)->orderBy('starts_at')->get(),
        ]);
    }
}
