<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SiteContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        foreach ($content->fields($page) as $key => $field) {
            $rules["content.{$key}"] = [
                'required',
                'string',
                'max:'.($field['type'] === 'textarea' ? 10000 : 255),
            ];
        }

        $validated = $request->validate($rules);
        $content->savePage($page, $validated['content']);

        return back()->with('status', 'Konten berhasil diperbarui.');
    }
}
