<?php

namespace App\Providers;

use App\Models\SiteTheme;
use App\Services\SiteContentService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(SiteContentService $content): void
    {
        View::composer('layouts.app', function (ViewInstance $view) use ($content): void {
            $theme = SiteTheme::query()->first() ?? new SiteTheme(config('cms.theme'));

            $view->with('siteTheme', $theme);
            $view->with(
                'siteLogoUrl',
                $theme->logo_path ? Storage::disk('public')->url($theme->logo_path) : asset('image/bima-technologies.png'),
            );
            $view->with('footerContent', $content->page('footer'));
        });
    }
}
