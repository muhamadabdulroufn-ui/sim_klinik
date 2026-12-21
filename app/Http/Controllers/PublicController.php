<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\OpeningHour;
use App\Models\Promo;
use App\Models\Review;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Contracts\View\View;

class PublicController extends Controller
{
    public function __invoke(): View
    {
        return $this->promo();
    }

    public function promo(): View
    {
        $showEmergencyScreening = ! session()->has('emergency_screening_seen');
        session()->put('emergency_screening_seen', true);

        $promos = Promo::query()
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhereDate('ends_at', '>=', today());
            })
            ->latest()
            ->get();

        return view('public.promo', [
            'promos' => $promos,
            'settings' => Setting::query()->pluck('value', 'key'),
            'showEmergencyScreening' => $showEmergencyScreening,
        ]);
    }

    public function profil(): View
    {
        return view('public.profil', [
            'settings' => Setting::query()->pluck('value', 'key'),
        ]);
    }

    public function video(): View
    {
        return view('public.video', [
            'settings' => Setting::query()->pluck('value', 'key'),
        ]);
    }

    public function struktur(): View
    {
        $settings = Setting::query()->pluck('value', 'key');
        $organizationStructure = (app()->getLocale() === 'en'
            ? ($settings->get('organization_structure_en') ?: $settings->get('organization_structure'))
            : $settings->get('organization_structure')) ?: OrganizationChart::defaultText();

        return view('public.struktur', [
            'settings' => $settings,
            'organizationChart' => OrganizationChart::parse($organizationStructure),
        ]);
    }

    public function layanan(): View
    {
        return view('public.layanan', [
            'services' => Service::query()->where('active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'settings' => Setting::query()->pluck('value', 'key'),
        ]);
    }

    public function fasilitas(): View
    {
        return view('public.fasilitas', [
            'facilities' => Facility::query()->orderBy('sort_order')->orderBy('id')->get(),
            'settings' => Setting::query()->pluck('value', 'key'),
        ]);
    }

    public function kalkulator(): View
    {
        return view('public.kalkulator', [
            'settings' => Setting::query()->pluck('value', 'key'),
        ]);
    }

    public function jamLayanan(): View
    {
        return view('public.jam-layanan', [
            'openingHours' => OpeningHour::query()->orderBy('day_of_week')->get(),
            'settings' => Setting::query()->pluck('value', 'key'),
        ]);
    }

    public function letakKami(): View
    {
        return view('public.letak-kami', [
            'settings' => Setting::query()->pluck('value', 'key'),
        ]);
    }

    public function ulasan(): View
    {
        $allReviews = Review::query();
        $totalReviews = (clone $allReviews)->count();
        $averageRating = $totalReviews > 0 ? round((float) (clone $allReviews)->avg('rating'), 1) : 0.0;

        $breakdown = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = (clone $allReviews)->where('rating', $star)->count();
            $breakdown[$star] = [
                'count' => $count,
                'percent' => $totalReviews > 0 ? (int) round(($count / $totalReviews) * 100) : 0,
            ];
        }

        $criteria = [
            ['label' => 'Keramahan staf', 'avg' => round((float) (clone $allReviews)->whereNotNull('staff_friendliness')->avg('staff_friendliness'), 1)],
            ['label' => 'Kebersihan fasilitas', 'avg' => round((float) (clone $allReviews)->whereNotNull('cleanliness')->avg('cleanliness'), 1)],
            ['label' => 'Waktu tunggu', 'avg' => round((float) (clone $allReviews)->whereNotNull('wait_time')->avg('wait_time'), 1)],
            ['label' => 'Kualitas penanganan dokter', 'avg' => round((float) (clone $allReviews)->whereNotNull('doctor_quality')->avg('doctor_quality'), 1)],
        ];

        $reviews = Review::query()
            ->with('patient:id,name')
            ->latest()
            ->paginate(9);

        return view('public.ulasan', [
            'reviews' => $reviews,
            'totalReviews' => $totalReviews,
            'averageRating' => $averageRating,
            'breakdown' => $breakdown,
            'criteria' => $criteria,
            'settings' => Setting::query()->pluck('value', 'key'),
        ]);
    }
}
