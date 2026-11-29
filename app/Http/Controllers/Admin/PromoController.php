<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PromoController extends Controller
{
    public function index(): View
    {
        return view('admin.promos.index', [
            'promos' => Promo::query()->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.promos.form', ['promo' => new Promo()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'description_en' => ['nullable', 'string'],
            'banner' => ['nullable', 'image', 'max:2048'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'title_en' => $validated['title_en'] ?? null,
            'description_en' => $validated['description_en'] ?? null,
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->hasFile('banner')) {
            $data['banner_path'] = $request->file('banner')->store('clinic/promos', 'public');
        }

        Promo::create($data);

        return redirect()->route('admin.promos.index')->with('toast', 'Promo berhasil ditambahkan.');
    }

    public function edit(Promo $promo): View
    {
        return view('admin.promos.form', compact('promo'));
    }

    public function update(Request $request, Promo $promo): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'description_en' => ['nullable', 'string'],
            'banner' => ['nullable', 'image', 'max:2048'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'],
            'title_en' => $validated['title_en'] ?? null,
            'description_en' => $validated['description_en'] ?? null,
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('banner')) {
            if ($promo->banner_path && Storage::disk('public')->exists($promo->banner_path)) {
                Storage::disk('public')->delete($promo->banner_path);
            }
            $data['banner_path'] = $request->file('banner')->store('clinic/promos', 'public');
        } elseif ($request->boolean('remove_banner')) {
            if ($promo->banner_path && Storage::disk('public')->exists($promo->banner_path)) {
                Storage::disk('public')->delete($promo->banner_path);
            }
            $data['banner_path'] = null;
        }

        $promo->update($data);

        return redirect()->route('admin.promos.index')->with('toast', 'Promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo): RedirectResponse
    {
        if ($promo->banner_path && Storage::disk('public')->exists($promo->banner_path)) {
            Storage::disk('public')->delete($promo->banner_path);
        }

        $promo->delete();

        return back()->with('toast', 'Promo berhasil dihapus.');
    }
}
