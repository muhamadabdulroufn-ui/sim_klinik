<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\DoctorSchedule;
use Illuminate\Contracts\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        return view('doctor.schedules.index', [
            'schedules' => DoctorSchedule::query()
                ->where('doctor_id', auth()->id())
                ->where('active', true)
                ->orderBy('day_of_week')
                ->orderBy('starts_at')
                ->get(),
        ]);
    }
}
