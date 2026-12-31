<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Tags\HasTags;

/**
 * @method static Builder<static> forHomepage()
 */
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, HasTags;

    /** How many projects the homepage shows. */
    public const int HOME_COUNT = 3;

    protected $fillable = [
        'image',
        'title',
        'description',
        'meta_title',
        'meta_description',
        'client_website',
        'is_featured',
        'home_position',
        'slug',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Projects given a place on the homepage come first, then the selected ones, then the newest.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    #[Scope]
    protected function forHomepage(Builder $query): Builder
    {
        return $query->orderByRaw('home_position is null')
            ->orderBy('home_position')
            ->orderByDesc('is_featured')
            ->latest()
            ->take(self::HOME_COUNT);
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($project): void {
            if ($project->image) {
                Storage::disk('public')->delete(str_replace('storage/', '', $project->image));
            }
        });
    }
}
