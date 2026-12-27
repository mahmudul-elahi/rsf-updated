<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductCategoryRequest;
use App\Http\Requests\UpdateProductCategoryRequest;
use App\Models\ProductCategory;
use App\Services\Backend\ProductCategoryService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProductCategoryController extends Controller
{
    public function __construct(private readonly ProductCategoryService $productCategoryService) {}

    public function index(): View
    {
        return view('backend.product-categories.index', ['categories' => $this->productCategoryService->all()]);
    }

    public function store(StoreProductCategoryRequest $request): RedirectResponse
    {
        $this->productCategoryService->create($request->validated());

        return back()->with('success', 'Category added successfully!');
    }

    public function update(UpdateProductCategoryRequest $request, ProductCategory $productCategory): RedirectResponse
    {
        $this->productCategoryService->update($productCategory, $request->validated());

        return back()->with('success', 'Category updated successfully!');
    }

    public function destroy(ProductCategory $productCategory): RedirectResponse
    {
        $this->productCategoryService->delete($productCategory);

        return back()->with('success', 'Category deleted successfully!');
    }
}
