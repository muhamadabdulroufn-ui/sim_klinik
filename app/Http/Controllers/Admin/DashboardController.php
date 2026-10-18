<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Queue;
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
                ['label' => 'Antrean Hari Ini', 'value' => Queue::query()->whereDate('date', today())->count(), 'icon' => 'list-ordered'],
                ['label' => 'Dokter Aktif', 'value' => User::query()->where('role', 'dokter')->where('active', true)->count(), 'icon' => 'stethoscope'],
                ['label' => 'Layanan Aktif', 'value' => Service::query()->where('active', true)->count(), 'icon' => 'heart-pulse'],
            ],
            'recentQueues' => Queue::query()->with(['patient', 'doctor'])->whereDate('date', today())->latest()->limit(6)->get(),
        ]);
    }
}
