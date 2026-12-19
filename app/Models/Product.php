<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Tags\HasTags;

class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory, HasTags;

    protected $fillable = [
        'image',
        'heading',
        'product_category_id',
        'summary',
        'description',
        'gallery',
        'faq',
        'meta_title',
        'meta_description',
        'slug',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'faq' => 'array',
        ];
    }

    /**
     * The group of the product on the products page.
     *
     * @return BelongsTo<ProductCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($product): void {
            if ($product->image) {
                $path = Str::after($product->image, 'storage/');
                Storage::disk('public')->delete($path);
            }

            foreach ($product->gallery ?? [] as $image) {
                Storage::disk('public')->delete(Str::after($image, 'storage/'));
            }
        });
    }
}
