<?php

namespace App\Http\Controllers\Backend;

use App\Enums\MenuLocation;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReorderMenuRequest;
use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Http\Requests\UpdateMenuVisibilityRequest;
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
        return view('backend.menus.index', [
            'topMenu' => $this->menuService->links(MenuLocation::HEADER),
            'footer' => $this->menuService->links(MenuLocation::FOOTER),
            'linkOptions' => $this->menuService->linkOptions(),
        ]);
    }

    public function store(StoreMenuRequest $request): RedirectResponse
    {
        $menu = $this->menuService->create($request->location(), $request->menuData());

        return to_route('menus.index')->with('success', "Link added to the {$this->placeName($menu)}.");
    }

    public function update(UpdateMenuRequest $request, Menu $menu): RedirectResponse
    {
        $this->menuService->update($menu, $request->menuData());

        return to_route('menus.index')->with('success', 'Link saved.');
    }

    public function updateVisibility(UpdateMenuVisibilityRequest $request, Menu $menu): JsonResponse
    {
        $this->menuService->setVisible($menu, $request->boolean('is_active'));

        return response()->json(['message' => 'Saved.']);
    }

    public function copy(Menu $menu): RedirectResponse
    {
        $copy = $this->menuService->copyToOtherMenu($menu);

        return to_route('menus.index')->with('success', "Link copied to the {$this->placeName($copy)}.");
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $this->menuService->delete($menu);

        return to_route('menus.index')->with('success', 'Link deleted.');
    }

    public function reorder(ReorderMenuRequest $request): JsonResponse
    {
        $this->menuService->reorder($request->validated('items'));

        return response()->json(['message' => 'Menu order saved.']);
    }

    private function placeName(Menu $menu): string
    {
        return mb_strtolower($menu->location()->label());
    }
}
