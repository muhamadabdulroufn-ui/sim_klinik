<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorSchedule;
use App\Models\Queue;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $today = today();
        $queues = Queue::query()->whereDate('date', $today);
        $doctorQueues = (clone $queues)->where(function ($query): void {
            $query->whereNull('doctor_id')->orWhere('doctor_id', auth()->id());
        });

        return view('doctor.dashboard', [
            'stats' => [
                ['label' => 'Total Pasien', 'value' => (clone $doctorQueues)->count(), 'icon' => 'users'],
                ['label' => 'Menunggu', 'value' => (clone $doctorQueues)->where('status', 'menunggu')->count(), 'icon' => 'clock-3'],
                ['label' => 'Diperiksa', 'value' => (clone $doctorQueues)->where('status', 'diperiksa')->count(), 'icon' => 'stethoscope'],
                ['label' => 'Selesai', 'value' => (clone $doctorQueues)->where('status', 'selesai')->count(), 'icon' => 'circle-check'],
            ],
            'nextQueue' => (clone $doctorQueues)->where('status', 'menunggu')->with('patient')->orderBy('created_at')->first(),
            'todayQueues' => (clone $doctorQueues)->with('patient')->orderBy('created_at')->limit(8)->get(),
            'todaySchedules' => DoctorSchedule::query()->where('doctor_id', auth()->id())->where('day_of_week', $today->dayOfWeek)->where('active', true)->orderBy('starts_at')->get(),
        ]);
    }
}
