<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_description' => ['required', 'string', 'max:1000'],
            'hero_title_en' => ['nullable', 'string', 'max:255'],
            'hero_description_en' => ['nullable', 'string', 'max:1000'],
            'vision' => ['required', 'string', 'max:2000'],
            'mission' => ['required', 'string', 'max:3000'],
            'motto' => ['required', 'string', 'max:255'],
            'purpose_description' => ['required', 'string', 'max:1000'],
            'vision_en' => ['nullable', 'string', 'max:2000'],
            'mission_en' => ['nullable', 'string', 'max:3000'],
            'motto_en' => ['nullable', 'string', 'max:255'],
            'purpose_description_en' => ['nullable', 'string', 'max:1000'],
            'organization_structure' => ['nullable', 'string', 'max:5000'],
            'organization_structure_en' => ['nullable', 'string', 'max:5000'],
            'phone' => ['required', 'string', 'max:32'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_youtube' => ['nullable', 'url', 'max:255'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_tiktok' => ['nullable', 'url', 'max:255'],
            'video_url' => ['nullable', 'url', 'max:2048'],
            'profile_video' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:20480'],
            'hero_bg' => ['nullable', 'image', 'max:4096'],
            'profile_bg' => ['nullable', 'image', 'max:4096'],
            'hours_bg' => ['nullable', 'image', 'max:4096'],
            'remove_hero_bg' => ['nullable', 'boolean'],
            'remove_profile_bg' => ['nullable', 'boolean'],
            'remove_hours_bg' => ['nullable', 'boolean'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($this->hasFile('profile_video') && $this->filled('video_url')) {
                    $validator->errors()->add('video_url', 'Pilih video unggahan atau tautan video, bukan keduanya.');
                }
            },
        ];
    }
}
