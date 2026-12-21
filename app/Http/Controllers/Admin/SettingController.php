<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = Setting::query()->pluck('value', 'key');

        return view('admin.settings', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $fields = [
            'clinic_name',
            'phone',
            'email',
            'address',
            'whatsapp_number',
            'whatsapp_receiver_name',
            'whatsapp_template',
            'chatbot_enabled',
            'chatbot_greeting',
            'chatbot_system_prompt',
            'youtube_url',
            'instagram_url',
            'facebook_url',
            'tiktok_url',
        ];

        foreach ($fields as $field) {
            if ($field === 'chatbot_enabled') {
                Setting::put($field, $request->boolean('chatbot_enabled') ? '1' : '0');
            } elseif ($request->has($field)) {
                Setting::put($field, $request->input($field));
            }
        }

        return redirect()->route('admin.settings.edit')->with('toast', 'Konfigurasi sistem berhasil diperbarui.');
    }
}
