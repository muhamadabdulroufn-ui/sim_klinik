<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate(['locale' => ['required', 'in:id,en']]);
        $request->session()->put('locale', $validated['locale']);
        if ($request->user()) {
            $request->user()->update(['preferred_locale' => $validated['locale']]);
        }

        return back();
    }

    public function switch(string $locale, Request $request): RedirectResponse
    {
        if (in_array($locale, ['id', 'en'], true)) {
            $request->session()->put('locale', $locale);
            if ($request->user()) {
                $request->user()->update(['preferred_locale' => $locale]);
            }
        }

        return back();
    }
}
