<?php

namespace App\View;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * The items that follow one item in a list, starting again from the top at the end. Each page suggests different
 * items this way, so every item is linked from others and not only the newest ones.
 */
class NextInLine
{
    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $list  The list in the order visitors see it
     * @param  TModel  $current
     * @return Collection<int, TModel>
     */
    public static function after(Builder $list, Model $current, int $count = 3): Collection
    {
        $keys = $list->clone()->pluck($current->getKeyName())->values();
        $position = $keys->search($current->getKey());

        $next = $position === false
            ? $keys->take($count)
            : $keys->slice($position + 1)->concat($keys->take($position))->take($count);

        $order = $next->values()->flip();

        return $list->clone()
            ->findMany($next)
            ->sortBy(fn (Model $item): int => $order[$item->getKey()])
            ->values();
    }
}
