<?php

namespace App\Actions\Backend;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Makes the web address of a new record from its title, keeping Hebrew letters and adding -1, -2 and so on when it is taken.
 *
 * Only new records get a slug. Editing a title keeps the old address, so links and search rankings keep working.
 */
class GenerateUniqueSlug
{
    /**
     * @param  class-string<Model>  $modelClass
     */
    public function handle(string $modelClass, string $title, string $fallback): string
    {
        $originalSlug = Str::slug($title, '-', null) ?: $fallback;
        $slug = $originalSlug;
        $counter = 1;

        while ($modelClass::query()->where('slug', $slug)->exists()) {
            $slug = $originalSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
