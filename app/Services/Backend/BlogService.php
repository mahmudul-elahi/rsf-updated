<?php

namespace App\Services\Backend;

use App\Actions\Backend\GenerateUniqueSlug;
use App\Actions\Backend\SyncKeywordTags;
use App\Models\Blog;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;

class BlogService
{
    private const string IMAGE_DIRECTORY = 'blogs';

    public function __construct(
        private readonly ImageService $imageService,
        private readonly GenerateUniqueSlug $generateUniqueSlug,
        private readonly SyncKeywordTags $syncKeywordTags,
    ) {}

    /**
     * @return LengthAwarePaginator<int, Blog>
     */
    public function paginate(): LengthAwarePaginator
    {
        return Blog::latest()->paginate(10);
    }

    /**
     * The team members an article can be signed by.
     *
     * @return Collection<int, TeamMember>
     */
    public function authors(): Collection
    {
        return TeamMember::withProfile()->ordered()->get(['id', 'name']);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Blog
    {
        $data['slug'] = $this->generateUniqueSlug->handle(Blog::class, $data['heading'], 'blog');

        if (($data['image'] ?? null) instanceof UploadedFile) {
            $data['image'] = $this->imageService->store($data['image'], self::IMAGE_DIRECTORY);
        }

        $blog = Blog::create($data);
        $this->syncKeywordTags->handle($blog, $data['meta_keyword'] ?? null);

        return $blog;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Blog $blog, array $data): void
    {
        if (($data['image'] ?? null) instanceof UploadedFile) {
            $data['image'] = $this->imageService->replace($blog->image, $data['image'], self::IMAGE_DIRECTORY);
        }

        $blog->update($data);
        $this->syncKeywordTags->handle($blog, $data['meta_keyword'] ?? null);
    }

    public function delete(Blog $blog): void
    {
        $blog->delete();
    }
}
