<?php

namespace App\Services\Backend;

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
     * The top-level items with everything under them.
     *
     * @return Collection<int, Menu>
     */
    public function tree(): Collection
    {
        return Menu::with('children.children')->whereNull('parent_id')->orderBy('order')->get();
    }

    /**
     * The top-level items the given item can go under.
     *
     * @return Collection<int, Menu>
     */
    public function parentOptions(Menu $menu): Collection
    {
        return Menu::whereNull('parent_id')->whereKeyNot($menu->id)->orderBy('order')->get();
    }

    /**
     * The records an item can link to, by link type, for the "Links to" picker.
     *
     * @return array<string, array<int, array{id: int, label: string}>>
     */
    public function linkOptions(): array
    {
        $options = fn ($query, string $column): array => $query->orderBy($column)->get(['id', $column])
            ->map(fn ($record): array => ['id' => $record->id, 'label' => (string) $record->{$column}])
            ->all();

        return [
            'page' => $options(Page::query(), 'title'),
            'product' => $options(Product::query(), 'heading'),
            'project' => $options(Project::query(), 'title'),
            'blog' => $options(Blog::query(), 'heading'),
        ];
    }

    /**
     * @param  array{name: string, type: string, url: ?string, type_id: ?int, parent_id: ?int, is_active: bool, show_in_header: bool, show_in_footer: bool}  $data
     */
    public function create(array $data): Menu
    {
        return Menu::create([...$data, 'order' => $this->nextOrder($data['parent_id'])]);
    }

    /**
     * An item that moves under another parent goes last there.
     *
     * @param  array{name: string, type: string, url: ?string, type_id: ?int, parent_id: ?int, is_active: bool, show_in_header: bool, show_in_footer: bool}  $data
     */
    public function update(Menu $menu, array $data): void
    {
        if ($data['parent_id'] !== $menu->parent_id) {
            $data['order'] = $this->nextOrder($data['parent_id']);
        }

        $menu->update($data);
    }

    /**
     * Deletes the item together with its sub-items.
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

    private function nextOrder(?int $parentId): int
    {
        return (Menu::where('parent_id', $parentId)->max('order') ?? 0) + 1;
    }
}
