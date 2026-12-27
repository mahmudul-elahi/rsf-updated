<?php

namespace App\Services\Backend;

use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Collection;

class ProductCategoryService
{
    /**
     * @return Collection<int, ProductCategory>
     */
    public function all(): Collection
    {
        return ProductCategory::ordered()->withCount('products')->get();
    }

    /**
     * A category without a chosen position goes last.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): ProductCategory
    {
        $data['sort_order'] ??= ProductCategory::max('sort_order') + 1;

        return ProductCategory::create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(ProductCategory $productCategory, array $data): void
    {
        $data['sort_order'] ??= $productCategory->sort_order;

        $productCategory->update($data);
    }

    /**
     * The products stay and move to the last group of the products page.
     */
    public function delete(ProductCategory $productCategory): void
    {
        $productCategory->delete();
    }
}
