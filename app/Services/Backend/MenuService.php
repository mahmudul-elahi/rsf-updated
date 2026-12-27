<?php

namespace App\Services\Backend;

use App\Enums\MenuLocation;
use App\Models\Blog;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class MenuService
{
    /**
     * The links of a menu, with the sub-items of each one loaded.
     *
     * @return Collection<int, Menu>
     */
    public function links(MenuLocation $location): Collection
    {
        return Menu::with('children')->whereNull('parent_id')->in($location)->get();
    }

    /**
     * Everything a link can open, grouped for the "Links to" picker. The name is what the menu usually calls it.
     *
     * @return array<string, array<int, array{type: string, id?: int, url?: string, label: string, name: string}>>
     */
    public function linkOptions(): array
    {
        $records = fn ($query, string $type, string $column): array => $query->orderBy($column)->get(['id', $column])
            ->map(fn ($record): array => [
                'type' => $type,
                'id' => $record->id,
                'label' => (string) $record->{$column},
                'name' => (string) $record->{$column},
            ])
            ->all();

        return [
            'Main pages' => [
                ['type' => 'home', 'label' => Menu::LINK_TYPES['home'], 'name' => 'דף הבית'],
                ['type' => 'products', 'label' => Menu::LINK_TYPES['products'], 'name' => 'מוצרים'],
                ['type' => 'projects', 'label' => Menu::LINK_TYPES['projects'], 'name' => 'פרויקטים'],
                ['type' => 'blogs', 'label' => Menu::LINK_TYPES['blogs'], 'name' => 'מאמרים'],
                ['type' => 'accessibility', 'label' => Menu::LINK_TYPES['accessibility'], 'name' => 'נגישות'],
                ['type' => 'contact', 'label' => Menu::LINK_TYPES['contact'], 'name' => 'צור קשר'],
                ['type' => 'custom', 'url' => route('translate.index', absolute: false), 'label' => 'Live translation page', 'name' => 'תרגום סימולטני'],
                ['type' => 'custom', 'url' => route('headsets.index', absolute: false), 'label' => 'Headsets page', 'name' => 'אוזניות אישיות'],
            ],
            'Pages' => $records(Page::query(), 'page', 'title'),
            'Products' => $records(Product::query(), 'product', 'heading'),
            'Projects' => $records(Project::query(), 'project', 'title'),
            'Articles' => $records(Blog::query(), 'blog', 'heading'),
        ];
    }

    /**
     * A new link goes last and is shown straight away.
     *
     * @param  array{name: string, type: string, url: ?string, type_id: ?int, parent_id: ?int}  $data
     */
    public function create(MenuLocation $location, array $data): Menu
    {
        return Menu::create([
            ...$data,
            ...$location->columns(),
            'is_active' => true,
            'order' => $this->nextOrder($location, $data['parent_id']),
        ]);
    }

    /**
     * A link that moves under another one goes last there.
     *
     * @param  array{name: string, type: string, url: ?string, type_id: ?int, parent_id: ?int}  $data
     */
    public function update(Menu $menu, array $data): void
    {
        if ($data['parent_id'] !== $menu->parent_id) {
            $data['order'] = $this->nextOrder($menu->location(), $data['parent_id']);
        }

        $menu->update($data);
    }

    public function setVisible(Menu $menu, bool $isVisible): void
    {
        $menu->update(['is_active' => $isVisible]);
    }

    /**
     * Adds the same link, without its sub-items, to the end of the other menu.
     */
    public function copyToOtherMenu(Menu $menu): Menu
    {
        return $this->create($menu->location()->other(), [
            'name' => $menu->name,
            'type' => $menu->type,
            'url' => $menu->getRawOriginal('url'),
            'type_id' => $menu->type_id,
            'parent_id' => null,
        ]);
    }

    /**
     * Deletes the link together with its sub-items.
     */
    public function delete(Menu $menu): void
    {
        $menu->children()->delete();
        $menu->delete();
    }

    /**
     * @param  array<int, array{id: int, parent_id?: ?int, order: int}>  $items
     */
    public function reorder(array $items): void
    {
        DB::transaction(function () use ($items): void {
            foreach ($items as $item) {
                Menu::whereKey($item['id'])->update([
                    'parent_id' => $item['parent_id'] ?? null,
                    'order' => $item['order'],
                ]);
            }
        });

        Menu::forgetFrontendCache();
    }

    private function nextOrder(MenuLocation $location, ?int $parentId): int
    {
        return (Menu::where('parent_id', $parentId)->where($location->columns())->max('order') ?? 0) + 1;
    }
}
