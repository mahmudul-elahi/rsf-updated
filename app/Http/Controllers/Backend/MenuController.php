<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReorderMenuRequest;
use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Models\Menu;
use App\Services\Backend\MenuService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class MenuController extends Controller
{
    public function __construct(private readonly MenuService $menuService) {}

    public function index(): View
    {
        $menus = $this->menuService->tree();

        return view('backend.menus.index', [
            'menus' => $menus,
            'parentOptions' => $menus,
            'linkOptions' => $this->menuService->linkOptions(),
        ]);
    }

    public function store(StoreMenuRequest $request): RedirectResponse
    {
        $this->menuService->create($request->menuData());

        return to_route('menus.index')->with('success', 'Menu item added.');
    }

    public function edit(Menu $menu): View
    {
        return view('backend.menus.edit', [
            'menu' => $menu,
            'parentOptions' => $this->menuService->parentOptions($menu),
            'linkOptions' => $this->menuService->linkOptions(),
        ]);
    }

    public function update(UpdateMenuRequest $request, Menu $menu): RedirectResponse
    {
        $this->menuService->update($menu, $request->menuData());

        return to_route('menus.index')->with('success', 'Menu item updated.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $this->menuService->delete($menu);

        return to_route('menus.index')->with('success', 'Menu item deleted.');
    }

    public function reorder(ReorderMenuRequest $request): JsonResponse
    {
        $this->menuService->reorder($request->validated('items'));

        return response()->json(['message' => 'Menu order saved.']);
    }
}
