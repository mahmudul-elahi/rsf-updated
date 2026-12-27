<?php

namespace App\Services\Backend;

use App\Actions\Backend\GenerateUniqueSlug;
use App\Actions\Backend\SyncKeywordTags;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductService
{
    private const string IMAGE_DIRECTORY = 'products';

    public function __construct(
        private readonly ImageService $imageService,
        private readonly GenerateUniqueSlug $generateUniqueSlug,
        private readonly SyncKeywordTags $syncKeywordTags,
    ) {}

    /**
     * @return LengthAwarePaginator<int, Product>
     */
    public function paginate(): LengthAwarePaginator
    {
        return Product::latest()->paginate(10);
    }

    /**
     * The groups a product can be placed in.
     *
     * @return Collection<int, ProductCategory>
     */
    public function categories(): Collection
    {
        return ProductCategory::ordered()->get();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Product
    {
        $data['slug'] = $this->generateUniqueSlug->handle(Product::class, $data['heading'], 'product');

        if (($data['image'] ?? null) instanceof UploadedFile) {
            $data['image'] = $this->imageService->store($data['image'], self::IMAGE_DIRECTORY);
        }

        $data['gallery'] = $this->storeGallery($data['gallery'] ?? []);

        $product = Product::create($data);
        $this->syncKeywordTags->handle($product, $data['meta_keyword'] ?? null);

        return $product;
    }

    /**
     * New gallery images are added after the ones that stay.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Product $product, array $data): void
    {
        if (($data['image'] ?? null) instanceof UploadedFile) {
            $data['image'] = $this->imageService->replace($product->image, $data['image'], self::IMAGE_DIRECTORY);
        }

        $gallery = $product->gallery ?? [];
        $removedImages = array_intersect($gallery, $data['remove_gallery'] ?? []);

        $data['gallery'] = [
            ...array_values(array_diff($gallery, $removedImages)),
            ...$this->storeGallery($data['gallery'] ?? []),
        ];

        $product->update($data);

        foreach ($removedImages as $image) {
            $this->imageService->delete($image);
        }

        $this->syncKeywordTags->handle($product, $data['meta_keyword'] ?? null);
    }

    public function delete(Product $product): void
    {
        $product->delete();
    }

    /**
     * @param  array<int, UploadedFile>  $images
     * @return array<int, string>
     */
    private function storeGallery(array $images): array
    {
        return array_map(
            fn (UploadedFile $image): string => $this->imageService->store($image, self::IMAGE_DIRECTORY),
            array_values($images),
        );
    }
}
