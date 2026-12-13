<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Tags\HasTags;

class Blog extends Model
{
    use HasFactory, HasTags;

    protected $fillable = [
        'author_id',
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

    /**
     * @return BelongsTo<TeamMember, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(TeamMember::class, 'author_id');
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

        static::deleting(function ($blog) {
            if ($blog->image) {
                Storage::disk('public')->delete(Str::after($blog->image, 'storage/'));
            }
        });
    }
}
