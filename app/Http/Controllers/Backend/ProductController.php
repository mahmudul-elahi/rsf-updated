<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\Backend\ProductService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    public function __construct(private readonly ProductService $productService) {}

    public function index(): View
    {
        return view('backend.products.index', ['products' => $this->productService->paginate()]);
    }

    public function create(): View
    {
        return view('backend.products.create', ['categories' => $this->productService->categories()]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->productService->create($request->productData());

        return to_route('products.index')->with('success', 'Product created successfully!');
    }

    public function edit(Product $product): View
    {
        return view('backend.products.edit', ['product' => $product, 'categories' => $this->productService->categories()]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->productService->update($product, $request->productData());

        return to_route('products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->productService->delete($product);

        return back()->with('success', 'Product deleted successfully!');
    }
}
