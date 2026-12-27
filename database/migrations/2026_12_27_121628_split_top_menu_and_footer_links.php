<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Gives every menu item one place: the top menu or the footer. The admin shows them as two lists,
     * each in the order visitors see. The website keeps showing the same links in the same order.
     */
    public function up(): void
    {
        DB::transaction(function (): void {
            $this->moveFooterLinks();
            $this->turnOffLinksShownNowhere();
            $this->numberTopMenu();
        });

        foreach (['frontend_menus', 'frontend_footer_menus'] as $key) {
            Cache::forget($key);
        }
    }

    /**
     * The footer is one flat list. An item that is also in the top menu stays there and gets a copy for the footer.
     */
    private function moveFooterLinks(): void
    {
        $links = DB::table('menus')->where('show_in_footer', true)->orderBy('order')->orderBy('id')->get();
        $movedIds = $links->where('show_in_header', false)->pluck('id');

        // Sub-items left behind had no parent in the top menu, so visitors did not see them there
        DB::table('menus')->whereIn('parent_id', $movedIds)->where('show_in_footer', false)
            ->update(['parent_id' => null, 'show_in_header' => true, 'is_active' => false]);

        foreach ($links as $index => $link) {
            $place = ['parent_id' => null, 'order' => $index + 1, 'show_in_header' => false, 'show_in_footer' => true];

            if ($link->show_in_header) {
                DB::table('menus')->insert([...collect((array) $link)->except('id')->all(), ...$place]);
                DB::table('menus')->where('id', $link->id)->update(['show_in_footer' => false]);
            } else {
                DB::table('menus')->where('id', $link->id)->update($place);
            }
        }
    }

    private function turnOffLinksShownNowhere(): void
    {
        DB::table('menus')->where('show_in_header', false)->where('show_in_footer', false)
            ->update(['show_in_header' => true, 'is_active' => false]);
    }

    private function numberTopMenu(): void
    {
        DB::table('menus')->where('show_in_header', true)->orderBy('order')->orderBy('id')->get(['id', 'parent_id'])
            ->groupBy('parent_id')
            ->each(fn ($siblings) => $siblings->values()->each(
                fn (object $item, int $index): int => DB::table('menus')->where('id', $item->id)->update(['order' => $index + 1]),
            ));
    }
};
