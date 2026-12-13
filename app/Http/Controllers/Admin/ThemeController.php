<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteTheme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ThemeController extends Controller
{
    public function edit(): View
    {
        $theme = SiteTheme::query()->firstOrCreate(['id' => 1], config('cms.theme'));

        return view('dashboard.theme.edit', compact('theme'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'background_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'surface_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'logo' => ['nullable', 'image', 'max:5120'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $theme = SiteTheme::query()->firstOrCreate(['id' => 1], config('cms.theme'));
        $oldLogoPath = $theme->logo_path;

        if ($request->hasFile('logo')) {
            $validated['logo_path'] = $request->file('logo')->store('site', 'public');
        } elseif ($request->boolean('remove_logo')) {
            $validated['logo_path'] = null;
        }

        unset($validated['logo'], $validated['remove_logo']);
        $theme->update($validated);

        if ($oldLogoPath !== null && $oldLogoPath !== $theme->logo_path) {
            Storage::disk('public')->delete($oldLogoPath);
        }

        return back()->with('status', 'Warna tema berhasil diperbarui.');
    }
}
