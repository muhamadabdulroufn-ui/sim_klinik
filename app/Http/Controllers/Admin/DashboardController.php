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
        $isSuperAdmin = auth()->user()->role === 'super_admin';

        $stats = $isSuperAdmin
            ? [
                ['label' => __('Total Akun'), 'description' => __('Seluruh akun terdaftar'), 'value' => User::query()->count(), 'icon' => 'users', 'tone' => 'bg-sky-500'],
                ['label' => __('Admin Aktif'), 'description' => __('Admin berstatus aktif'), 'value' => User::query()->where('role', 'admin')->where('active', true)->count(), 'icon' => 'user', 'tone' => 'bg-emerald-500'],
                ['label' => __('Dokter Aktif'), 'description' => __('Dokter berstatus aktif'), 'value' => User::query()->where('role', 'dokter')->where('active', true)->count(), 'icon' => 'stethoscope', 'tone' => 'bg-amber-500'],
                ['label' => __('Akun Nonaktif'), 'description' => __('Perlu ditinjau'), 'value' => User::query()->where('active', false)->count(), 'icon' => 'alert', 'tone' => 'bg-slate-700'],
            ]
            : [
                ['label' => __('Total Pasien'), 'description' => __('Pasien terdaftar'), 'value' => User::query()->where('role', 'member')->count(), 'icon' => 'users', 'tone' => 'bg-sky-500'],
                ['label' => __('Skrining Hari Ini'), 'description' => __('Masuk hari ini'), 'value' => Screening::query()->whereDate('created_at', today())->count(), 'icon' => 'activity', 'tone' => 'bg-amber-500'],
                ['label' => __('Dokter Aktif'), 'description' => __('Dokter berstatus aktif'), 'value' => User::query()->where('role', 'dokter')->where('active', true)->count(), 'icon' => 'stethoscope', 'tone' => 'bg-emerald-500'],
                ['label' => __('Layanan Aktif'), 'description' => __('Layanan tersedia'), 'value' => Service::query()->where('active', true)->count(), 'icon' => 'heart-pulse', 'tone' => 'bg-slate-700'],
            ];

        $today = today();
        $screeningTotalsByDate = Screening::query()
            ->whereBetween('created_at', [$today->copy()->subDays(6)->startOfDay(), $today->copy()->endOfDay()])
            ->selectRaw('DATE(created_at) as activity_date, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')
            ->pluck('total', 'activity_date');

        $screeningActivity = collect(range(6, 0))
            ->map(function (int $daysAgo) use ($screeningTotalsByDate, $today): array {
                $date = $today->copy()->subDays($daysAgo);

                return [
                    'date' => $date->format('d/m'),
                    'value' => (int) $screeningTotalsByDate->get($date->toDateString(), 0),
                ];
            })
            ->all();

        $weeklyScreeningTotal = array_sum(array_column($screeningActivity, 'value'));
        $maximumScreeningCount = max(array_column($screeningActivity, 'value'));
        foreach ($screeningActivity as &$day) {
            $day['height'] = $maximumScreeningCount === 0 || $day['value'] === 0
                ? 0
                : max(8, (int) round($day['value'] / $maximumScreeningCount * 100));
        }
        unset($day);

        $dashboardData = [
            'stats' => $stats,
            'isSuperAdmin' => $isSuperAdmin,
            'screeningActivity' => $screeningActivity,
            'weeklyScreeningTotal' => $weeklyScreeningTotal,
        ];

        if ($isSuperAdmin) {
            $dashboardData['recentAccounts'] = User::query()
                ->select(['id', 'name', 'email', 'role', 'active', 'created_at'])
                ->latest()
                ->limit(6)
                ->get();
        } else {
            $dashboardData['recentScreenings'] = Screening::query()
                ->with('patient')
                ->latest()
                ->limit(6)
                ->get();
        }

        return view('admin.dashboard', $dashboardData);
    }
}
