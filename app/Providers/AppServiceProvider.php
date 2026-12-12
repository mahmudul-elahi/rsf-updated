<?php

namespace App\Providers;

use App\Models\Menu;
use App\Models\Page;
use App\Models\Project;
use App\Models\Setting;
use App\View\Composers\FrontendComposer;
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

        // Bind FrontendComposer to all frontend views
        View::composer('frontend.*', FrontendComposer::class);

        // Share cached settings with backend and auth layouts for logo/name
        View::composer(['backend.*', 'auth.*'], function ($view) {
            $settings = Cache::rememberForever('frontend_settings', function () {
                if (! Schema::hasTable('settings')) {
                    return [];
                }

                return Setting::select('key', 'value')->pluck('value', 'key')->toArray();
            });

            $view->with('settings', $settings);
        });

        // Invalidate caches on model mutation
        Setting::saved(fn () => Cache::forget('frontend_settings'));
        Setting::deleted(fn () => Cache::forget('frontend_settings'));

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
