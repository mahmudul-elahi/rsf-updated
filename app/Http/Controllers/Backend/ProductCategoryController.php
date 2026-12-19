<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductCategoryRequest;
use App\Http\Requests\UpdateProductCategoryRequest;
use App\Models\ProductCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProductCategoryController extends Controller
{
    public function index(): View
    {
        $categories = ProductCategory::ordered()->withCount('products')->get();

        return view('backend.product-categories.index', ['categories' => $categories]);
    }

    public function store(StoreProductCategoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= ProductCategory::max('sort_order') + 1;

        ProductCategory::create($data);

        return back()->with('success', 'Category added successfully!');
    }

    public function update(UpdateProductCategoryRequest $request, ProductCategory $productCategory): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= $productCategory->sort_order;

        $productCategory->update($data);

        return back()->with('success', 'Category updated successfully!');
    }

    /**
     * The products stay and move to the last group of the products page.
     */
    public function destroy(ProductCategory $productCategory): RedirectResponse
    {
        $productCategory->delete();

        return back()->with('success', 'Category deleted successfully!');
    }
}
