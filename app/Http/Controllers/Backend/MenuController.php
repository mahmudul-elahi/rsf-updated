<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReorderMenuRequest;
use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Models\Blog;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        $menus = Menu::with('children.children')->whereNull('parent_id')->orderBy('order')->get();

        return view('backend.menus.index', [
            'menus' => $menus,
            'parentOptions' => $menus,
            'linkOptions' => $this->linkOptions(),
        ]);
    }

    public function store(StoreMenuRequest $request): RedirectResponse
    {
        $data = $request->menuData();
        $data['order'] = (Menu::where('parent_id', $data['parent_id'])->max('order') ?? 0) + 1;

        Menu::create($data);

        return redirect()->route('menus.index')->with('success', 'Menu item added.');
    }

    public function edit(Menu $menu): View
    {
        return view('backend.menus.edit', [
            'menu' => $menu,
            'parentOptions' => Menu::whereNull('parent_id')->whereKeyNot($menu->id)->orderBy('order')->get(),
            'linkOptions' => $this->linkOptions(),
        ]);
    }

    public function update(UpdateMenuRequest $request, Menu $menu): RedirectResponse
    {
        $data = $request->menuData();

        if ($data['parent_id'] !== $menu->parent_id) {
            $data['order'] = (Menu::where('parent_id', $data['parent_id'])->max('order') ?? 0) + 1;
        }

        $menu->update($data);

        return redirect()->route('menus.index')->with('success', 'Menu item updated.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->children()->delete();
        $menu->delete();

        return redirect()->route('menus.index')->with('success', 'Menu item deleted.');
    }

    public function reorder(ReorderMenuRequest $request): JsonResponse
    {
        DB::transaction(function () use ($request): void {
            foreach ($request->validated('items') as $item) {
                Menu::whereKey($item['id'])->update([
                    'parent_id' => $item['parent_id'] ?? null,
                    'order' => $item['order'],
                ]);
            }
        });

        Menu::forgetFrontendCache();

        return response()->json(['message' => 'Menu order saved.']);
    }

    /**
     * The records an item can link to, by link type, for the "Links to" picker.
     *
     * @return array<string, array<int, array{id: int, label: string}>>
     */
    private function linkOptions(): array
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
}
