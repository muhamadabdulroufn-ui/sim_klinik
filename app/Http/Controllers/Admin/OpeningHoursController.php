<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\OpeningHoursRequest;
use App\Models\OpeningHour;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class OpeningHoursController extends Controller
{
    public function edit(): View
    {
        return view('admin.opening-hours', [
            'hours' => OpeningHour::query()->orderBy('day_of_week')->get()->keyBy('day_of_week'),
        ]);
    }

    public function update(OpeningHoursRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            foreach ($request->validated('hours') as $hour) {
                OpeningHour::query()->updateOrCreate(
                    ['day_of_week' => $hour['day_of_week']],
                    [
                        'opens_at' => $hour['opens_at'] ?? null,
                        'closes_at' => $hour['closes_at'] ?? null,
                        'is_closed' => (bool) ($hour['is_closed'] ?? false),
                    ],
                );
            }
        });

        return back()->with('toast', 'Jam pelayanan berhasil disimpan.');
    }
}
