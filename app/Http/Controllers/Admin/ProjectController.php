<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('dashboard.projects.index', [
            'projects' => Project::query()->orderBy('sort_order')->orderBy('title')->paginate(12),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedProject($request);
        $validated['slug'] = $this->uniqueSlug($validated['title']);
        $validated['sort_order'] ??= (Project::query()->max('sort_order') ?? -1) + 1;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['image_path'] = $request->file('image')?->store('projects', 'public');

        unset($validated['image']);

        Project::query()->create($validated);

        return back()->with('status', 'Proyek berhasil ditambahkan.');
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $this->validatedProject($request, $project);
        $validated['slug'] = $this->uniqueSlug($validated['title'], $project);
        $validated['is_featured'] = $request->boolean('is_featured');
        if (array_key_exists('sort_order', $validated) && $validated['sort_order'] === null) {
            unset($validated['sort_order']);
        }
        unset($validated['image']);

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('projects', 'public');
            $oldImagePath = $project->image_path;
            $validated['image_path'] = $newImagePath;
        }

        $project->update($validated);

        if (isset($oldImagePath)) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return back()->with('status', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $imagePath = $project->image_path;
        $project->delete();

        if ($imagePath !== null) {
            Storage::disk('public')->delete($imagePath);
        }

        return back()->with('status', 'Proyek berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedProject(Request $request, ?Project $project = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('projects', 'title')->ignore($project)],
            'category' => ['required', Rule::in(['web', 'digital', 'monitoring', 'support'])],
            'description' => ['required', 'string', 'max:10000'],
            'client' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'string', 'max:24'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);
    }

    private function uniqueSlug(string $title, ?Project $project = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $suffix = 2;

        do {
            $query = Project::query()->where('slug', $slug);

            if ($project !== null) {
                $query->where('id', '!=', $project->getKey());
            }

            if (! $query->exists()) {
                return $slug;
            }

            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        } while (true);
    }
}
