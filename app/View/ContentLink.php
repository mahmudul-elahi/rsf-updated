<?php

namespace App\View;

use App\Models\Blog;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * A link to a product, article, or page that is stored as a key such as "product:3".
 */
class ContentLink
{
    /**
     * Each type's model, its title column, its public route and its group label in the admin.
     *
     * @var array<string, array{class-string<Product|Blog|Page>, string, string, string}>
     */
    private const array TYPES = [
        'product' => [Product::class, 'heading', 'products.show_detail', 'Products'],
        'blog' => [Blog::class, 'heading', 'blogs.show_detail', 'Articles'],
        'page' => [Page::class, 'title', 'pages.show_detail', 'Pages'],
    ];

    /**
     * Items that were deleted since, and articles visitors cannot see yet, are left out.
     *
     * @param  array<int, string>  $keys
     * @return array<int, array{title: string, url: string, image: string|null, text: string}>
     */
    public static function resolve(array $keys): array
    {
        $items = collect($keys)
            ->groupBy(fn (string $key): string => Str::before($key, ':'))
            ->only(array_keys(self::TYPES))
            ->flatMap(function (Collection $keys, string $type): array {
                [, $title, $route] = self::TYPES[$type];

                /** @var class-string<Product|Blog|Page> $model */
                $model = self::TYPES[$type][0];

                $query = $model === Blog::class ? Blog::query()->published() : $model::query();

                return $query
                    ->findMany($keys->map(fn (string $key): string => Str::after($key, ':')))
                    ->mapWithKeys(fn (Product|Blog|Page $item): array => ["{$type}:{$item->id}" => [
                        'title' => (string) $item->getAttribute($title),
                        'url' => $item instanceof Page ? $item->url() : route($route, $item),
                        'image' => $item->image,
                        'text' => (string) ($item instanceof Product ? ($item->summary ?: $item->meta_description) : $item->meta_description),
                    ]])
                    ->all();
            });

        /** @var Collection<string, array{title: string, url: string, image: string|null, text: string}> $items */

        return collect($keys)->map(fn (string $key): ?array => $items->get($key))->filter()->values()->all();
    }

    /**
     * Choices for an admin select, grouped by type. Pages that redirect are not offered, so
     * redirects cannot form a loop.
     *
     * @param  array<int, string>  $types
     * @return array<string, array<string, string>>
     */
    public static function options(array $types, ?Page $except = null): array
    {
        $options = [];

        foreach ($types as $type) {
            [, $title, , $label] = self::TYPES[$type];

            /** @var class-string<Product|Blog|Page> $model */
            $model = self::TYPES[$type][0];

            $options[$label] = $model::query()
                ->when($type === 'page', fn (Builder $query) => $query->whereNull('redirect_to')->whereKeyNot($except?->id))
                ->latest()
                ->get(['id', $title])
                ->mapWithKeys(fn (Product|Blog|Page $item): array => ["{$type}:{$item->id}" => (string) $item->getAttribute($title)])
                ->all();
        }

        return $options;
    }

    /**
     * @param  array<int, string>  $types
     * @return array<int, string>
     */
    public static function keys(array $types, ?Page $except = null): array
    {
        return array_keys(array_merge(...array_values(self::options($types, $except))));
    }
}
