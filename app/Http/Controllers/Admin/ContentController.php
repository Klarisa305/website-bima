<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function edit(string $page, SiteContentService $content): View
    {
        abort_unless(array_key_exists($page, config('cms.pages')), 404);

        return view('dashboard.content.edit', [
            'page' => $page,
            'pageConfig' => config("cms.pages.{$page}"),
            'sections' => config("cms.pages.{$page}.sections"),
            'content' => $content->page($page),
        ]);
    }

    public function update(Request $request, string $page, SiteContentService $content): RedirectResponse
    {
        abort_unless(array_key_exists($page, config('cms.pages')), 404);

        $rules = [];
        $fields = $content->fields($page);

        foreach ($fields as $key => $field) {
            if ($field['type'] === 'image') {
                $rules["content.{$key}"] = $request->hasFile("content.{$key}")
                    ? ['required', 'image', 'max:5120']
                    : ['nullable', 'string'];

                continue;
            }

            $rules["content.{$key}"] = [
                'required',
                'string',
                'max:'.($field['type'] === 'textarea' ? 10000 : 255),
            ];
        }

        $validated = $request->validate($rules);
        $values = $validated['content'] ?? [];
        $current = $content->page($page);

        foreach ($fields as $key => $field) {
            if ($field['type'] !== 'image') {
                continue;
            }

            unset($values[$key]);

            $oldPath = $current[$key] ?? $field['default'];

            if ($request->hasFile("content.{$key}")) {
                $values[$key] = $request->file("content.{$key}")->store('site/'.$page, 'public');
                $this->deleteUploadedFile($oldPath, $field['default']);
            } elseif ($request->boolean("reset.{$key}")) {
                $values[$key] = $field['default'];
                $this->deleteUploadedFile($oldPath, $field['default']);
            }
        }

        $content->savePage($page, $values);

        return back()->with('status', 'Konten berhasil diperbarui.');
    }

    private function deleteUploadedFile(?string $path, string $default): void
    {
        if ($path === null || $path === $default || str_starts_with($path, 'image/')) {
            return;
        }

        Storage::disk('public')->delete($path);
    }
}
