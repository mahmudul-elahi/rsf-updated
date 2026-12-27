<?php

namespace App\Models;

use App\Enums\MenuLocation;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class Menu extends Model
{
    /**
     * What a menu item can point to, with the label the admin sees.
     *
     * @var array<string, string>
     */
    public const LINK_TYPES = [
        'home' => 'Home page',
        'products' => 'All products',
        'projects' => 'All projects',
        'blogs' => 'All articles',
        'contact' => 'Contact page',
        'accessibility' => 'Accessibility page',
        'page' => 'A page',
        'product' => 'A product',
        'project' => 'A project',
        'blog' => 'An article',
        'custom' => 'Custom link',
    ];

    /**
     * Link types that point at one record, keyed by type with that record's table.
     *
     * @var array<string, string>
     */
    public const LINKED_TYPES = [
        'page' => 'pages',
        'product' => 'products',
        'project' => 'projects',
        'blog' => 'blogs',
    ];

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

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_in_header' => 'boolean',
            'show_in_footer' => 'boolean',
        ];
    }

    /**
     * The menu this link belongs to.
     */
    public function location(): MenuLocation
    {
        return $this->show_in_footer && ! $this->show_in_header ? MenuLocation::FOOTER : MenuLocation::HEADER;
    }

    /**
     * @return BelongsTo<Menu, $this>
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    /**
     * @return HasMany<Menu, $this>
     */
    public function children(): HasMany
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('order');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    #[Scope]
    protected function inHeader(Builder $query): Builder
    {
        return $query->where('show_in_header', true);
    }

    /**
     * The links of one menu, in the order visitors see them.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    #[Scope]
    protected function in(Builder $query, MenuLocation $location): Builder
    {
        return $query->where($location->columns())->orderBy('order')->orderBy('id');
    }

    protected function getUrlAttribute(?string $value): string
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

    /**
     * Each linked record's address, or slug for types other than pages, keyed by model class and id.
     *
     * @var array<string, string|null>
     */
    protected static array $slugCache = [];

    public static function clearSlugCache(): void
    {
        self::$slugCache = [];
    }

    /**
     * Forget the cached website menus so the next page shows the current ones.
     */
    public static function forgetFrontendCache(): void
    {
        Cache::forget('frontend_menus');
        Cache::forget('frontend_footer_menus');
        self::clearSlugCache();
    }

    /**
     * Whether this item leads to the page being shown: its own address, a page under it (a project under
     * the projects list), or, for an item with a submenu, any of its loaded children unless $withChildren
     * is false. Links to other sites never match, and the home page matches only itself.
     */
    public function isCurrent(Request $request, bool $withChildren = true): bool
    {
        if ($withChildren && $this->relationLoaded('children') && $this->children->contains(fn (Menu $child): bool => $child->isCurrent($request))) {
            return true;
        }

        $url = $this->url;
        if ($url === '#' || str_starts_with($url, '#')) {
            return false;
        }

        $host = parse_url($url, PHP_URL_HOST);
        if (is_string($host) && strcasecmp($host, $request->getHost()) !== 0 && $this->type === 'custom') {
            return false;
        }

        $itemPath = trim(rawurldecode((string) parse_url($url, PHP_URL_PATH)), '/');
        $currentPath = trim(rawurldecode($request->getPathInfo()), '/');

        if ($itemPath === '') {
            return $currentPath === '';
        }

        return $currentPath === $itemPath || str_starts_with($currentPath, $itemPath.'/');
    }

    public function linkTypeLabel(): string
    {
        return self::LINK_TYPES[$this->type] ?? ucfirst($this->type);
    }

    /**
     * Whether the page, product, project or article this links to was deleted, so visitors get nowhere.
     */
    public function isBroken(): bool
    {
        return isset(self::LINKED_TYPES[$this->type]) && $this->url === '#';
    }

    /**
     * The link as the admin should read it: a decoded path for this site, the full address otherwise.
     */
    public function displayUrl(): string
    {
        $url = $this->url;
        $siteUrl = rtrim(url('/'), '/');

        if ($url === '#') {
            return 'No link';
        }

        if (str_starts_with($url, $siteUrl)) {
            $url = substr($url, strlen($siteUrl)) ?: '/';
        }

        return rawurldecode($url);
    }

    protected function resolveLinkedUrl(string $modelClass, string $routeName, string $parameter): string
    {
        if (! $this->type_id) {
            return '#';
        }

        $cacheKey = "{$modelClass}:{$this->type_id}";
        if (! array_key_exists($cacheKey, self::$slugCache)) {
            self::$slugCache[$cacheKey] = $modelClass === Page::class
                ? Page::query()->find($this->type_id)?->url()
                : $modelClass::query()->whereKey($this->type_id)->value('slug');
        }

        $slugOrUrl = self::$slugCache[$cacheKey];

        if (! $slugOrUrl) {
            return '#';
        }

        return $modelClass === Page::class ? $slugOrUrl : route($routeName, [$parameter => $slugOrUrl]);
    }
}
