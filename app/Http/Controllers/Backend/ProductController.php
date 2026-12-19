<?php

namespace App\Http\Controllers\Backend;

use App\Actions\Backend\GenerateUniqueSlug;
use App\Actions\Backend\StoreUploadedImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct(
        private readonly StoreUploadedImage $storeUploadedImage,
        private readonly GenerateUniqueSlug $generateUniqueSlug,
    ) {}

    public function index(): Factory|View
    {
        $products = Product::latest()->paginate(10);

        return view('backend.products.index', ['products' => $products]);
    }

    public function create(): Factory|View
    {
        $categories = ProductCategory::ordered()->get();

        return view('backend.products.create', ['categories' => $categories]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = $this->generateUniqueSlug->handle(Product::class, $request->heading, 'product');

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $path = $this->storeUploadedImage->handle($request->file('image'), 'products');
            $data['image'] = 'storage/'.$path;
        }

        $data['gallery'] = $this->storeGallery($request->file('gallery', []));
        $data['faq'] = $request->questions();

        $product = Product::create($data);

        if ($request->filled('meta_keyword')) {
            $tags = collect(explode(',', $request->meta_keyword))
                ->map(fn ($t): string => trim($t))
                ->filter()
                ->all();

            $product->syncTags($tags);
        }

        return to_route('products.index')
            ->with('success', 'Product created successfully!');
    }

    public function edit(Product $product): Factory|View
    {
        $categories = ProductCategory::ordered()->get();

        return view('backend.products.edit', ['product' => $product, 'categories' => $categories]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($product->image) {
                $oldImagePath = Str::after($product->image, 'storage/');
                if (Storage::disk('public')->exists($oldImagePath)) {
                    Storage::disk('public')->delete($oldImagePath);
                }
            }

            $path = $this->storeUploadedImage->handle($request->file('image'), 'products');
            $data['image'] = 'storage/'.$path;
        }

        $removedImages = array_intersect($product->gallery ?? [], $data['remove_gallery'] ?? []);

        $data['gallery'] = [
            ...array_values(array_diff($product->gallery ?? [], $removedImages)),
            ...$this->storeGallery($request->file('gallery', [])),
        ];
        $data['faq'] = $request->questions();

        $product->update($data);

        foreach ($removedImages as $image) {
            Storage::disk('public')->delete(Str::after($image, 'storage/'));
        }

        if ($request->filled('meta_keyword')) {
            $tags = collect(explode(',', $request->meta_keyword))
                ->map(fn ($t): string => trim($t))
                ->filter()
                ->all();

            $product->syncTags($tags);
        } else {
            $product->syncTags([]);
        }

        return to_route('products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product): RedirectResponse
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
        return array_map(fn (UploadedFile $image): string => 'storage/'.$this->storeUploadedImage->handle($image, 'products'), array_values($images));
    }
}
