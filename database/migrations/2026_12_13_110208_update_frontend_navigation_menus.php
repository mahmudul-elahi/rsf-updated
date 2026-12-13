<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Items are matched by name because their IDs can differ between environments.
     */
    public function up(): void
    {
        $information = DB::table('menus')->where('name', 'מידע')->whereNull('parent_id')->first();

        if ($information) {
            DB::table('menus')
                ->where('parent_id', $information->id)
                ->whereIn('name', ['פרטיות', 'הצהרת נגישות'])
                ->update(['show_in_header' => false, 'show_in_footer' => true]);

            $about = DB::table('menus')
                ->where('parent_id', $information->id)
                ->where('name', 'אודות')
                ->first();

            if ($about) {
                DB::table('menus')->where('id', $information->id)->update([
                    'name' => 'אודות',
                    'url' => $about->url,
                    'type' => $about->type,
                    'type_id' => $about->type_id,
                ]);

                DB::table('menus')->where('id', $about->id)->update(['show_in_header' => false]);
            }
        }

        DB::table('menus')->where('name', 'בלוג')->where('type', 'blogs')->update(['name' => 'מאמרים']);

        $this->forgetCachedMenus();
    }

    public function down(): void
    {
        DB::table('menus')->where('name', 'מאמרים')->where('type', 'blogs')->update(['name' => 'בלוג']);

        $about = DB::table('menus')->where('name', 'אודות')->whereNotNull('parent_id')->first();

        if ($about) {
            DB::table('menus')->where('id', $about->parent_id)->where('name', 'אודות')->update([
                'name' => 'מידע',
                'url' => '#',
                'type' => 'custom',
                'type_id' => null,
            ]);
        }

        DB::table('menus')
            ->whereIn('name', ['אודות', 'פרטיות', 'הצהרת נגישות'])
            ->update(['show_in_header' => true]);

        $this->forgetCachedMenus();
    }

    private function forgetCachedMenus(): void
    {
        Cache::forget('frontend_menus');
        Cache::forget('frontend_footer_menus');
    }
};
