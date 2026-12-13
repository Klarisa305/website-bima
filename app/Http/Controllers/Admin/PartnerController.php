<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        return view('dashboard.partners.index', [
            'partners' => Partner::query()->orderBy('sort_order')->orderBy('name')->paginate(12),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedPartner($request);
        $validated['slug'] = $this->uniqueSlug($validated['name']);
        $validated['sort_order'] ??= (Partner::query()->max('sort_order') ?? -1) + 1;
        $validated['logo_path'] = $request->file('logo')?->store('partners', 'public');

        unset($validated['logo']);

        Partner::query()->create($validated);

        return back()->with('status', 'Mitra berhasil ditambahkan.');
    }

    public function update(Request $request, Partner $partner): RedirectResponse
    {
        $validated = $this->validatedPartner($request, $partner);
        $validated['slug'] = $this->uniqueSlug($validated['name'], $partner);
        if (array_key_exists('sort_order', $validated) && $validated['sort_order'] === null) {
            unset($validated['sort_order']);
        }
        unset($validated['logo']);

        if ($request->hasFile('logo')) {
            $newLogoPath = $request->file('logo')->store('partners', 'public');
            $oldLogoPath = $partner->logo_path;
            $validated['logo_path'] = $newLogoPath;
        }

        $partner->update($validated);

        if (isset($oldLogoPath)) {
            Storage::disk('public')->delete($oldLogoPath);
        }

        return back()->with('status', 'Data mitra berhasil diperbarui.');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        $logoPath = $partner->logo_path;
        $partner->delete();

        if ($logoPath !== null && ! str_starts_with($logoPath, 'image/')) {
            Storage::disk('public')->delete($logoPath);
        }

        return back()->with('status', 'Mitra berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedPartner(Request $request, ?Partner $partner = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('partners', 'name')->ignore($partner)],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'logo' => ['nullable', 'image', 'max:5120'],
        ]);
    }

    private function uniqueSlug(string $name, ?Partner $partner = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $suffix = 2;

        do {
            $query = Partner::query()->where('slug', $slug);

            if ($partner !== null) {
                $query->where('id', '!=', $partner->getKey());
            }

            if (! $query->exists()) {
                return $slug;
            }

            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        } while (true);
    }
}
