<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\OrganizationChart;
use App\Http\Requests\ContentRequest;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ContentController extends Controller
{
    public function edit(): View
    {
        $settings = Setting::query()->pluck('value', 'key');
        $storedMembers = $this->decodeOrganizationMembers($settings->get('organization_members'));
        $organizationMembers = $storedMembers ?? OrganizationChart::membersFromText(
            $settings->get('organization_structure') ?: OrganizationChart::defaultText()
        );
        $photoPathsById = [];

        foreach ($organizationMembers as $member) {
            if (is_array($member) && ! empty($member['photo'])) {
                $photoPathsById[$member['id']] = $member['photo'];
            }
        }

        $oldMembers = old('organization_members');
        if (is_array($oldMembers)) {
            $organizationMembers = array_map(function ($member) use ($photoPathsById): array {
                if (! is_array($member)) {
                    return [
                        'id' => '',
                        'level' => 0,
                        'role' => '',
                        'name' => '',
                        'photo' => null,
                    ];
                }

                $member += ['id' => '', 'level' => 0, 'role' => '', 'name' => '', 'photo' => null];
                $member['photo'] = $photoPathsById[$member['id'] ?? ''] ?? null;

                return $member;
            }, $oldMembers);
        }

        return view('admin.content', [
            'settings' => $settings,
            'organizationMembers' => $organizationMembers,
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
            'social_instagram', 'social_youtube', 'social_facebook', 'social_tiktok',
        ] as $key) {
            Setting::put($key, $data[$key] ?? null);
        }

        foreach (['organization_structure', 'organization_structure_en'] as $key) {
            if (array_key_exists($key, $data)) {
                Setting::put($key, $data[$key]);
            }
        }

        if (array_key_exists('organization_members', $data)) {
            $this->updateOrganizationMembers($data['organization_members']);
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
            } elseif ($request->boolean('remove_'.$input)) {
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

    /**
     * @param  array<int, array{id: string, level: int|string, role: string, name?: ?string, photo?: UploadedFile, remove_photo?: bool}>  $members
     */
    private function updateOrganizationMembers(array $members): void
    {
        $existingMembers = $this->decodeOrganizationMembers(Setting::get('organization_members')) ?? [];
        $existingById = [];
        $oldPhotoPaths = [];

        foreach ($existingMembers as $existingMember) {
            $existingById[$existingMember['id']] = $existingMember;
            if (! empty($existingMember['photo'])) {
                $oldPhotoPaths[] = $existingMember['photo'];
            }
        }

        $savedMembers = [];
        foreach ($members as $member) {
            $photoPath = $existingById[$member['id']]['photo'] ?? null;

            if ($member['remove_photo'] ?? false) {
                $photoPath = null;
            }

            if (($member['photo'] ?? null) instanceof UploadedFile) {
                $uploadedPath = $member['photo']->store('clinic/organization', 'public');
                if (! is_string($uploadedPath)) {
                    throw new \RuntimeException('Foto anggota tidak berhasil disimpan.');
                }

                $photoPath = $uploadedPath;
            }

            $savedMembers[] = [
                'id' => $member['id'],
                'level' => (int) $member['level'],
                'role' => trim($member['role']),
                'name' => trim($member['name'] ?? ''),
                'photo' => $photoPath,
            ];
        }

        $encodedMembers = json_encode(
            $savedMembers,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
        );
        if (! is_string($encodedMembers)) {
            throw new \RuntimeException('Data anggota organisasi tidak berhasil disimpan.');
        }

        Setting::put('organization_members', $encodedMembers);
        Setting::put(
            'organization_structure',
            implode("\n", array_map(
                fn (array $member): string => str_repeat('  ', $member['level'])
                    .$member['role'].' | '.$member['name'],
                $savedMembers
            ))
        );

        $retainedPhotoPaths = array_filter(array_column($savedMembers, 'photo'));
        foreach (array_diff(array_unique($oldPhotoPaths), $retainedPhotoPaths) as $oldPhotoPath) {
            if (Storage::disk('public')->exists($oldPhotoPath)) {
                Storage::disk('public')->delete($oldPhotoPath);
            }
        }
    }

    /**
     * @return array<int, array{id: string, level: int, role: string, name: string, photo: ?string}>|null
     */
    private function decodeOrganizationMembers(?string $json): ?array
    {
        if ($json === null) {
            return null;
        }

        $members = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        if (! is_array($members)) {
            throw new \UnexpectedValueException('Data anggota organisasi tersimpan dengan format yang tidak valid.');
        }

        foreach ($members as $member) {
            if (
                ! is_array($member)
                || ! is_string($member['id'] ?? null)
                || ! is_numeric($member['level'] ?? null)
                || ! is_string($member['role'] ?? null)
                || ! is_string($member['name'] ?? null)
                || (! is_string($member['photo'] ?? null) && ($member['photo'] ?? null) !== null)
            ) {
                throw new \UnexpectedValueException('Data anggota organisasi tersimpan dengan format yang tidak valid.');
            }
        }

        return $members;
    }
}
