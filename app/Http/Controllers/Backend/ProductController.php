<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(10);

        return view('backend.products.index', compact('products'));
    }

    public function create()
    {
        return view('backend.products.create');
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        $data['slug'] = $this->generateUniqueSlug($request->heading);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = 'storage/'.$path;
        }

        $product = Product::create($data);

        if ($request->filled('meta_keyword')) {
            $tags = collect(explode(',', $request->meta_keyword))
                ->map(fn ($t) => trim($t))
                ->filter()
                ->toArray();

            $product->syncTags($tags);
        }

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully!');
    }

    public function edit(Product $product)
    {
        return view('backend.products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();

        if ($product->heading !== $request->heading) {
            $data['slug'] = $this->generateUniqueSlug($request->heading, $product->id);
        }

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($product->image) {
                $oldImagePath = Str::after($product->image, 'storage/');
                if (Storage::disk('public')->exists($oldImagePath)) {
                    Storage::disk('public')->delete($oldImagePath);
                }
            }

            $path = $request->file('image')->store('products', 'public');
            $data['image'] = 'storage/'.$path;
        }

        $product->update($data);

        if ($request->filled('meta_keyword')) {
            $tags = collect(explode(',', $request->meta_keyword))
                ->map(fn ($t) => trim($t))
                ->filter()
                ->toArray();

            $product->syncTags($tags);
        } else {
            $product->syncTags([]);
        }

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success', 'Product deleted successfully!');
    }

    private function generateUniqueSlug(string $heading, ?int $ignoreId = null): string
    {
        $slug = Str::slug($heading, '-', null);
        $originalSlug = $slug ?: 'product';
        $slug = $originalSlug;
        $counter = 1;

        while (
            Product::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
