<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\Project;
use App\Services\SiteContentService;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(SiteContentService $content): View
    {
        return view('pages.home', [
            'content' => $content->page('home'),
            'projects' => Project::query()->featured()->orderBy('sort_order')->limit(3)->get(),
            'partners' => Partner::query()->orderBy('sort_order')->get(),
        ]);
    }

    public function about(SiteContentService $content): View
    {
        return view('pages.about', ['content' => $content->page('about')]);
    }

    public function project(SiteContentService $content): View
    {
        return view('pages.project', [
            'content' => $content->page('project'),
            'projects' => Project::query()->orderBy('sort_order')->orderBy('title')->get(),
        ]);
    }

    public function kerjasama(SiteContentService $content): View
    {
        return view('pages.kerjasama', [
            'content' => $content->page('kerjasama'),
            'partners' => Partner::query()->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact');
    }
}
