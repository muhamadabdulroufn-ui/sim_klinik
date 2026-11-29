<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Screening;
use App\Models\Service;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Total Pasien', 'value' => User::query()->where('role', 'member')->count(), 'icon' => 'users'],
                ['label' => 'Skrining Hari Ini', 'value' => Screening::query()->whereDate('created_at', today())->count(), 'icon' => 'activity'],
                ['label' => 'Dokter Aktif', 'value' => User::query()->where('role', 'dokter')->where('active', true)->count(), 'icon' => 'stethoscope'],
                ['label' => 'Layanan Aktif', 'value' => Service::query()->where('active', true)->count(), 'icon' => 'heart-pulse'],
            ],
            'recentScreenings' => Screening::query()->with('patient')->latest()->limit(6)->get(),
        ]);
    }
}
