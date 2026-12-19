<?php

namespace App\Models;

use Database\Factories\TeamMemberFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @method static Builder<static> ordered()
 * @method static Builder<static> published()
 * @method static Builder<static> withProfile()
 */
class TeamMember extends Model
{
    /** @use HasFactory<TeamMemberFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'role',
        'photo',
        'summary',
        'background',
        'expertise',
        'education',
        'links',
        'email',
        'phone',
        'linkedin_url',
        'is_published',
        'has_profile',
        'sort_order',
        'slug',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'links' => 'array',
            'is_published' => 'boolean',
            'has_profile' => 'boolean',
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($member): void {
            if ($member->photo) {
                Storage::disk('public')->delete(Str::after($member->photo, 'storage/'));
            }
        });
    }

    /**
     * @return HasMany<Blog, $this>
     */
    public function blogs(): HasMany
    {
        return $this->hasMany(Blog::class, 'author_id');
    }

    /**
     * Whether visitors can open the author page.
     */
    public function hasPublicProfile(): bool
    {
        return $this->is_published && $this->has_profile;
    }

    /**
     * @return array<int, string>
     */
    public function expertiseList(): array
    {
        return $this->lines($this->expertise);
    }

    /**
     * @return array<int, string>
     */
    public function educationList(): array
    {
        return $this->lines($this->education);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    #[Scope]
    protected function ordered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    #[Scope]
    protected function withProfile(Builder $query): Builder
    {
        return $query->where('has_profile', true);
    }

    /**
     * @return array<int, string>
     */
    private function lines(?string $text): array
    {
        return array_values(array_filter(array_map(trim(...), preg_split('/\R/u', (string) $text) ?: [])));
    }
}
