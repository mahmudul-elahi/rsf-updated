<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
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

        $data['gallery'] = $this->storeGallery($request->file('gallery', []));
        $data['faq'] = $this->completeQuestions($data['faq'] ?? []);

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

        $removedImages = array_intersect($product->gallery ?? [], $data['remove_gallery'] ?? []);

        $data['gallery'] = [
            ...array_values(array_diff($product->gallery ?? [], $removedImages)),
            ...$this->storeGallery($request->file('gallery', [])),
        ];
        $data['faq'] = $this->completeQuestions($data['faq'] ?? []);

        $product->update($data);

        foreach ($removedImages as $image) {
            Storage::disk('public')->delete(Str::after($image, 'storage/'));
        }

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

    /**
     * @param  array<int, UploadedFile>  $images
     * @return array<int, string>
     */
    private function storeGallery(array $images): array
    {
        return array_map(fn (UploadedFile $image): string => 'storage/'.$image->store('products', 'public'), array_values($images));
    }

    /**
     * @param  array<int, array{question?: string|null, answer?: string|null}>  $rows
     * @return array<int, array{question: string, answer: string}>
     */
    private function completeQuestions(array $rows): array
    {
        return array_values(array_filter($rows, fn (array $row): bool => filled($row['question'] ?? null)));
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
