<?php

namespace App\View\Composers;

use App\Models\Menu;
use App\Models\Page;
use App\Models\Project;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class FrontendComposer
{
    /**
     * Bind data to the view.
     */
    public function compose(View $view): void
    {
        $settings = $view->getData()['settings'] ?? $view->getFactory()->shared('settings');
        if (! is_array($settings)) {
            $settings = Cache::rememberForever('frontend_settings', function () {
                if (! Schema::hasTable('settings')) {
                    return [];
                }

                return Setting::select('key', 'value')->pluck('value', 'key')->toArray();
            });
        }

        $pages = $view->getData()['pages'] ?? $view->getFactory()->shared('pages');
        if ($pages === null) {
            $pages = Cache::rememberForever('frontend_pages', function () {
                if (! Schema::hasTable('pages')) {
                    return collect();
                }

                return Page::whereNull('redirect_to')->select('id', 'title', 'slug')->get();
            });
        }

        $menus = $view->getData()['menus'] ?? $view->getFactory()->shared('menus');
        if ($menus === null) {
            $menus = Cache::rememberForever('frontend_menus', function () {
                if (! Schema::hasTable('menus')) {
                    return collect();
                }

                return Menu::with(['children' => fn ($query) => $query->active()->inHeader()])
                    ->whereNull('parent_id')
                    ->active()
                    ->inHeader()
                    ->orderBy('order')
                    ->get();
            });
        }

        $footerMenus = $view->getData()['footerMenus'] ?? $view->getFactory()->shared('footerMenus');
        if ($footerMenus === null) {
            $footerMenus = Cache::rememberForever('frontend_footer_menus', function () {
                if (! Schema::hasTable('menus')) {
                    return collect();
                }

                return Menu::active()->where('show_in_footer', true)->orderBy('order')->get();
            });
        }

        $eventProjects = $view->getData()['eventProjects'] ?? $view->getFactory()->shared('eventProjects');
        if ($eventProjects === null) {
            $eventProjects = Cache::remember('frontend_event_projects', 3600, function () {
                if (! Schema::hasTable('projects')) {
                    return collect();
                }

                return Project::select('id', 'title', 'description', 'slug')->latest()->take(2)->get();
            });
        }

        $view->with([
            'settings' => $settings,
            'pages' => $pages,
            'menus' => $menus,
            'footerMenus' => $footerMenus,
            'eventProjects' => $eventProjects,
        ]);
    }
}
