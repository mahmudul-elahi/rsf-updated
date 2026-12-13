<?php

namespace App\Models;

use App\Enums\ProductCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Tags\HasTags;

class Product extends Model
{
    use HasFactory, HasTags;

    protected $fillable = [
        'image',
        'heading',
        'category',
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
            'category' => ProductCategory::class,
            'gallery' => 'array',
            'faq' => 'array',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($product) {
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
