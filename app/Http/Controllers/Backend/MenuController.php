<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('children')->whereNull('parent_id')->orderBy('order')->get();
        $pages = Page::all();
        $products = Product::all();
        $projects = Project::all();
        $blogs = Blog::all();

        return view('backend.menus.index', compact('menus', 'pages', 'products', 'projects', 'blogs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:menus,id',
            'type' => 'required|string|in:custom,home,products,projects,blogs,contact,accessibility,page,product,project,blog',
            'type_id' => 'nullable|required_if:type,page,product,project,blog|integer',
            'is_active' => 'nullable|boolean',
            'show_in_header' => 'nullable|boolean',
            'show_in_footer' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['show_in_header'] = $request->boolean('show_in_header');
        $data['show_in_footer'] = $request->boolean('show_in_footer');
        $maxOrder = Menu::where('parent_id', $request->parent_id)->max('order') ?? 0;
        $data['order'] = $maxOrder + 1;

        Menu::create($data);

        return redirect()->route('menus.index')->with('success', 'Menu item created successfully.');
    }

    public function edit(Menu $menu)
    {
        $pages = Page::all();
        $products = Product::all();
        $projects = Project::all();
        $blogs = Blog::all();
        $menus = Menu::where('id', '!=', $menu->id)->whereNull('parent_id')->orderBy('order')->get();

        return view('backend.menus.edit', compact('menu', 'pages', 'products', 'projects', 'blogs', 'menus'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'nullable|string|max:255',
            'parent_id' => 'nullable|exists:menus,id',
            'type' => 'required|string|in:custom,home,products,projects,blogs,contact,accessibility,page,product,project,blog',
            'type_id' => 'nullable|required_if:type,page,product,project,blog|integer',
            'is_active' => 'nullable|boolean',
            'show_in_header' => 'nullable|boolean',
            'show_in_footer' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['show_in_header'] = $request->boolean('show_in_header');
        $data['show_in_footer'] = $request->boolean('show_in_footer');
        $menu->update($data);

        return redirect()->route('menus.index')->with('success', 'Menu item updated successfully.');
    }

    public function destroy(Menu $menu)
    {
        $menu->children()->delete();
        $menu->delete();

        return redirect()->route('menus.index')->with('success', 'Menu item deleted successfully.');
    }

    public function reorder(Request $request)
    {
        $items = $request->input('items', []);

        foreach ($items as $index => $item) {
            Menu::where('id', $item['id'])->update([
                'order' => $item['order'] ?? ($index + 1),
                'parent_id' => $item['parent_id'] ?? null,
            ]);
        }

        return response()->json(['success' => true]);
    }
}
