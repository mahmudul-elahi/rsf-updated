<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Tags\HasTags;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, HasTags;

    protected $fillable = [
        'image',
        'title',
        'description',
        'meta_title',
        'meta_description',
        'client_website',
        'is_featured',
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
