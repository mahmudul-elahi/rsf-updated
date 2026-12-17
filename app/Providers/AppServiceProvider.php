<?php

namespace App\Providers;

use App\Models\Email;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Project;
use App\Models\Setting;
use App\View\Composers\FrontendComposer;
use App\View\SiteSettings;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();

        // Bind FrontendComposer to the public layouts; their partials inherit the data
        View::composer('layouts::*', FrontendComposer::class);

        // Share cached settings with backend and auth layouts for logo/name
        View::composer(['backend.*', 'auth.*'], function ($view) {
            $view->with('settings', SiteSettings::all());
        });

        // Pages that already counted unread messages pass the number down, saving a query
        View::composer('backend.layout.sidenav', function ($view) {
            $view->with('sidebarUnreadMessages', $view->getData()['unreadMessages'] ?? Email::where('is_read', false)->count());
        });

        // Invalidate caches on model mutation
        Setting::saved(fn () => Cache::forget(SiteSettings::CACHE_KEY));
        Setting::deleted(fn () => Cache::forget(SiteSettings::CACHE_KEY));

        Page::saved(fn () => Cache::forget('frontend_pages'));
        Page::deleted(fn () => Cache::forget('frontend_pages'));

        Menu::saved(function () {
            Cache::forget('frontend_menus');
            Cache::forget('frontend_footer_menus');
            Menu::clearSlugCache();
        });
        Menu::deleted(function () {
            Cache::forget('frontend_menus');
            Cache::forget('frontend_footer_menus');
            Menu::clearSlugCache();
        });

        Project::saved(fn () => Cache::forget('frontend_event_projects'));
        Project::deleted(fn () => Cache::forget('frontend_event_projects'));
    }
}
