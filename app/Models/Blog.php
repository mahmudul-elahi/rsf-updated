<?php

namespace App\Models;

use Database\Factories\BlogFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Tags\HasTags;

class Blog extends Model
{
    public const RELATED_ITEMS_COUNT = 3;

    /** @use HasFactory<BlogFactory> */
    use HasFactory, HasTags;

    protected $fillable = [
        'author_id',
        'image',
        'heading',
        'description',
        'faq',
        'related_items',
        'client_website',
        'meta_title',
        'meta_description',
        'slug',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'faq' => 'array',
            'related_items' => 'array',
            'published_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<TeamMember, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class, 'author_id');
    }

    /**
     * Articles visitors can see: not drafts, and not scheduled for later.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->isPast();
    }

    public function isScheduled(): bool
    {
        return $this->published_at !== null && $this->published_at->isFuture();
    }

    /**
     * The author that visitors can see, or null while their profile is hidden.
     */
    public function publicAuthor(): ?TeamMember
    {
        return $this->author?->hasPublicProfile() ? $this->author : null;
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($blog): void {
            if ($blog->image) {
                Storage::disk('public')->delete(Str::after($blog->image, 'storage/'));
            }
        });
    }
}
