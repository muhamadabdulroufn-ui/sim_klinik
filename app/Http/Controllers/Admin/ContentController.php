<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\OrganizationChart;
use App\Http\Requests\ContentRequest;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ContentController extends Controller
{
    public function edit(): View
    {
        return view('admin.content', [
            'settings' => Setting::query()->pluck('value', 'key'),
            'organizationStructureDefault' => OrganizationChart::defaultText(),
        ]);
    }

    public function update(ContentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if (! $request->hasFile('profile_video') && $request->filled('video_url')) {
            $host = parse_url($data['video_url'], PHP_URL_HOST);
            $extension = strtolower(pathinfo((string) parse_url($data['video_url'], PHP_URL_PATH), PATHINFO_EXTENSION));
            $youtubeHost = in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtu.be'], true);

            if (! $youtubeHost && ! in_array($extension, ['mp4', 'webm'], true)) {
                throw ValidationException::withMessages([
                    'video_url' => 'Tautan harus berupa YouTube atau berkas video MP4/WebM.',
                ]);
            }
        }

        foreach ([
            'hero_title', 'hero_description', 'vision', 'mission', 'motto', 'phone',
            'purpose_description',
            'hero_title_en', 'hero_description_en', 'vision_en', 'mission_en', 'motto_en',
            'purpose_description_en',
            'organization_structure', 'organization_structure_en',
            'social_instagram', 'social_youtube', 'social_facebook', 'social_tiktok',
        ] as $key) {
            Setting::put($key, $data[$key] ?? null);
        }

        if ($request->hasFile('profile_video')) {
            $oldVideo = Setting::get('hero_video_path');
            if ($oldVideo) {
                Storage::disk('public')->delete($oldVideo);
            }

            Setting::put('hero_video_path', $request->file('profile_video')->store('clinic/profile', 'public'));
            Setting::put('hero_video_url', null);
        } elseif ($request->filled('video_url')) {
            $oldVideo = Setting::get('hero_video_path');
            if ($oldVideo) {
                Storage::disk('public')->delete($oldVideo);
            }

            Setting::put('hero_video_path', null);
            Setting::put('hero_video_url', $data['video_url']);
        }

        foreach ([
            'hero_bg' => 'hero_bg_path',
            'profile_bg' => 'profile_bg_path',
            'hours_bg' => 'hours_bg_path',
        ] as $input => $settingKey) {
            if ($request->hasFile($input)) {
                $old = Setting::get($settingKey);
                if ($old && Storage::disk('public')->exists($old)) {
                    Storage::disk('public')->delete($old);
                }
                Setting::put($settingKey, $request->file($input)->store('clinic/banners', 'public'));
            } elseif ($request->boolean('remove_' . $input)) {
                $old = Setting::get($settingKey);
                if ($old && Storage::disk('public')->exists($old)) {
                    Storage::disk('public')->delete($old);
                }
                Setting::put($settingKey, null);
            }
        }

        return back()->with('toast', 'Konten klinik berhasil diperbarui.');
    }

    public function removeVideo(): RedirectResponse
    {
        $path = Setting::get('hero_video_path');
        if ($path) {
            Storage::disk('public')->delete($path);
        }
        Setting::put('hero_video_path', null);
        Setting::put('hero_video_url', null);

        return back()->with('toast', 'Video profil telah dihapus.');
    }
}
