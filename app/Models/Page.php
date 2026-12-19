<?php

namespace App\Models;

use App\Enums\PageSchemaType;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Tags\HasTags;

class Page extends Model
{
    public const RELATED_ITEMS_COUNT = 4;

    /** @use HasFactory<PageFactory> */
    use HasFactory, HasTags;

    protected $fillable = [
        'title',
        'content',
        'faq',
        'related_items',
        'show_contact',
        'image',
        'meta_title',
        'meta_description',
        'schema_type',
        'slug',
        'redirect_to',
    ];

    protected $attributes = [
        'schema_type' => PageSchemaType::WEB_PAGE->value,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'faq' => 'array',
            'related_items' => 'array',
            'show_contact' => 'boolean',
            'schema_type' => PageSchemaType::class,
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($page): void {
            if ($page->image) {
                Storage::disk('public')->delete(Str::after($page->image, 'storage/'));
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * The page shown at /about: the first About page that does not redirect elsewhere.
     */
    public static function about(): ?self
    {
        return self::query()
            ->where('schema_type', PageSchemaType::ABOUT)
            ->whereNull('redirect_to')
            ->orderBy('id')
            ->first();
    }

    public function isTheAboutPage(): bool
    {
        return $this->schema_type === PageSchemaType::ABOUT
            && $this->redirect_to === null
            && $this->id === self::about()?->id;
    }

    /**
     * The page's public address, which is /about for the About page so visitors and crawlers recognise it.
     */
    public function url(): string
    {
        return $this->isTheAboutPage() ? route('about') : route('pages.show_detail', $this);
    }
}
