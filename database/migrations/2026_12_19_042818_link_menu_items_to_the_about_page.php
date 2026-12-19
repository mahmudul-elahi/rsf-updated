<?php

use App\Enums\PageSchemaType;
use App\Models\Menu;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Custom links typed as the About page's old /pages address become links to the page itself, so they follow it to /about.
     */
    public function up(): void
    {
        $about = DB::table('pages')
            ->where('schema_type', PageSchemaType::ABOUT->value)
            ->whereNull('redirect_to')
            ->orderBy('id')
            ->first(['id', 'slug']);

        if (! $about) {
            return;
        }

        DB::table('menus')
            ->where('type', 'custom')
            ->whereNotNull('url')
            ->get(['id', 'url'])
            ->filter(fn (object $menu): bool => trim(rawurldecode((string) parse_url($menu->url, PHP_URL_PATH)), '/') === 'pages/'.$about->slug)
            ->each(fn (object $menu) => DB::table('menus')->where('id', $menu->id)->update([
                'type' => 'page',
                'type_id' => $about->id,
                'url' => null,
            ]));

        Menu::forgetFrontendCache();
    }

    /**
     * The converted items still lead to the About page, so there is nothing to undo.
     */
    public function down(): void {}
};
