<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Tags\HasTags;

class Blog extends Model
{
    use HasFactory, HasTags;

    protected $fillable = [
        'image',
        'heading',
        'description',
        'faq',
        'client_website',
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
            'faq' => 'array',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($blog) {
            if ($blog->image) {
                Storage::disk('public')->delete(Str::after($blog->image, 'storage/'));
            }
        });
    }
}
