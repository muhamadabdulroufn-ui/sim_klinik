<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\OpeningHour;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Contracts\View\View;

class PublicController extends Controller
{
    public function __invoke(): View
    {
        $showEmergencyScreening = ! session()->has('emergency_screening_seen');
        session()->put('emergency_screening_seen', true);

        $settings = Setting::query()->pluck('value', 'key');
        $organizationStructure = (app()->getLocale() === 'en'
            ? ($settings->get('organization_structure_en') ?: $settings->get('organization_structure'))
            : $settings->get('organization_structure')) ?: OrganizationChart::defaultText();

        return view('public.home', [
            'services' => Service::query()->where('active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'openingHours' => OpeningHour::query()->orderBy('day_of_week')->get(),
            'facilities' => Facility::query()->orderBy('sort_order')->orderBy('id')->get(),
            'settings' => $settings,
            'organizationChart' => OrganizationChart::parse($organizationStructure),
            'showEmergencyScreening' => $showEmergencyScreening,
        ]);
    }
}
