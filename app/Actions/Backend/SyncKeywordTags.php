<?php

namespace App\Actions\Backend;

use App\Models\Accessibility;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;

/**
 * Saves the comma-separated keywords of a record as its tags. No keywords clears them.
 */
class SyncKeywordTags
{
    public function handle(Accessibility|Blog|Page|Product|Project $record, ?string $keywords): void
    {
        $tags = collect(explode(',', (string) $keywords))
            ->map(fn (string $keyword): string => trim($keyword))
            ->filter()
            ->values()
            ->all();

        $record->syncTags($tags);
    }
}
