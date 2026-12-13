<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = [
        'name',
        'url',
        'parent_id',
        'order',
        'type',
        'type_id',
        'is_active',
        'show_in_header',
        'show_in_footer',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('order');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInHeader($query)
    {
        return $query->where('show_in_header', true);
    }

    public function getUrlAttribute($value): string
    {
        $resolvedUrl = match ($this->type) {
            'page' => $this->resolveLinkedUrl(Page::class, 'pages.show_detail', 'page'),
            'product' => $this->resolveLinkedUrl(Product::class, 'products.show_detail', 'product'),
            'project' => $this->resolveLinkedUrl(Project::class, 'projects.show_detail', 'project'),
            'blog' => $this->resolveLinkedUrl(Blog::class, 'blogs.show_detail', 'blog'),
            'home' => route('home'),
            'products' => route('products.all'),
            'projects' => route('projects.all'),
            'blogs' => route('blogs.all'),
            'contact' => route('contact.index'),
            'accessibility' => route('accessibility.index'),
            default => null,
        };

        if ($resolvedUrl !== null) {
            return $resolvedUrl;
        }

        return filled($value) ? $value : '#';
    }

    protected static array $slugCache = [];

    public static function clearSlugCache(): void
    {
        self::$slugCache = [];
    }

    protected function resolveLinkedUrl(string $modelClass, string $routeName, string $parameter): string
    {
        if (! $this->type_id) {
            return '#';
        }

        $cacheKey = "{$modelClass}:{$this->type_id}";
        if (! array_key_exists($cacheKey, self::$slugCache)) {
            self::$slugCache[$cacheKey] = $modelClass::query()->whereKey($this->type_id)->value('slug');
        }

        $slug = self::$slugCache[$cacheKey];

        return $slug ? route($routeName, [$parameter => $slug]) : '#';
    }
}
