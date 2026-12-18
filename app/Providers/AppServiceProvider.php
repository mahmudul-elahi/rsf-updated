<?php

namespace App\Providers;

use App\Actions\Backend\NotifySearchEngines;
use App\Models\Accessibility;
use App\Models\Blog;
use App\Models\Email;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\TeamMember;
use App\View\Composers\FrontendComposer;
use App\View\SiteSettings;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(NotifySearchEngines::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Catch N+1 queries while developing and testing; the live site never throws for them
        Model::preventLazyLoading(! $this->app->isProduction());

        // One address for every page: canonical tags, the sitemap and structured data all use APP_URL, whichever host or scheme a visitor typed
        if ($this->app->isProduction()) {
            URL::forceRootUrl(config('app.url'));

            if (str_starts_with((string) config('app.url'), 'https://')) {
                URL::forceScheme('https');
            }
        }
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

        Menu::saved(fn () => Menu::forgetFrontendCache());
        Menu::deleted(fn () => Menu::forgetFrontendCache());

        Project::saved(fn () => Cache::forget('frontend_event_projects'));
        Project::deleted(fn () => Cache::forget('frontend_event_projects'));

        $this->notifySearchEnginesOfChanges();
    }

    /**
     * When public content is saved or deleted, tell the search engines which addresses to crawl again.
     */
    private function notifySearchEnginesOfChanges(): void
    {
        $addresses = [
            Blog::class => fn (Blog $blog): array => [route('blogs.show_detail', $blog), route('blogs.all')],
            Product::class => fn (Product $product): array => [route('products.show_detail', $product), route('products.all'), route('home')],
            Project::class => fn (Project $project): array => [route('projects.show_detail', $project), route('projects.all')],
            Page::class => fn (Page $page): array => [route('pages.show_detail', $page)],
            Accessibility::class => fn (Accessibility $item): array => [route('accessibility.show_detail', $item), route('accessibility.index')],
            TeamMember::class => fn (TeamMember $member): array => $member->slug ? [route('authors.show', $member)] : [],
        ];

        foreach ($addresses as $model => $urlsFor) {
            $notify = fn ($record) => app(NotifySearchEngines::class)->queue(...$urlsFor($record));

            $model::saved($notify);
            $model::deleted($notify);
        }
    }
}
