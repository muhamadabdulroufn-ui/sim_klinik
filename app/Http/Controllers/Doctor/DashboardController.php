<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorSchedule;
use App\Models\Screening;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = today();

        $todaySchedules = DoctorSchedule::query()
            ->where('doctor_id', auth()->id())
            ->where('day_of_week', $today->dayOfWeek)
            ->where('active', true)
            ->orderBy('starts_at')
            ->get();

        $weeklySchedules = DoctorSchedule::query()
            ->where('doctor_id', auth()->id())
            ->where('active', true)
            ->orderBy('day_of_week')
            ->orderBy('starts_at')
            ->get();

        $recentScreenings = Screening::query()
            ->with(['patient', 'repliedBy'])
            ->latest()
            ->limit(5)
            ->get();

        return view('doctor.dashboard', [
            'stats' => [
                ['label' => 'Total Skrining', 'value' => Screening::query()->count(), 'icon' => 'clipboard-heart', 'tone' => 'teal'],
                ['label' => 'Menunggu Balasan', 'value' => Screening::query()->where('status', Screening::STATUS_WAITING)->count(), 'icon' => 'clock-3', 'tone' => 'slate'],
                ['label' => 'Sedang Dibalas', 'value' => Screening::query()->where('status', Screening::STATUS_REPLYING)->count(), 'icon' => 'message-circle', 'tone' => 'amber'],
                ['label' => 'Selesai', 'value' => Screening::query()->where('status', Screening::STATUS_COMPLETED)->count(), 'icon' => 'circle-check', 'tone' => 'emerald'],
            ],
            'todaySchedules' => $todaySchedules,
            'weeklySchedules' => $weeklySchedules,
            'recentScreenings' => $recentScreenings,
        ]);
    }
}
