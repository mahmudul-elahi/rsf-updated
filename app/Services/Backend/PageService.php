<?php

namespace App\Services\Backend;

use App\Actions\Backend\GenerateUniqueSlug;
use App\Actions\Backend\SyncKeywordTags;
use App\Models\Page;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;

class PageService
{
    private const string IMAGE_DIRECTORY = 'pages';

    public function __construct(
        private readonly ImageService $imageService,
        private readonly GenerateUniqueSlug $generateUniqueSlug,
        private readonly SyncKeywordTags $syncKeywordTags,
    ) {}

    /**
     * @return LengthAwarePaginator<int, Page>
     */
    public function paginate(): LengthAwarePaginator
    {
        return Page::latest()->paginate(10);
    }

    public function findByIdOrSlug(string $idOrSlug): Page
    {
        return Page::where('id', $idOrSlug)->orWhere('slug', $idOrSlug)->firstOrFail();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Page
    {
        $data['content'] ??= '';
        $data['slug'] = $this->generateUniqueSlug->handle(Page::class, $data['title'], 'page');

        if (($data['image'] ?? null) instanceof UploadedFile) {
            $data['image'] = $this->imageService->store($data['image'], self::IMAGE_DIRECTORY);
        }

        $page = Page::create($data);
        $this->syncKeywordTags->handle($page, $data['meta_keyword'] ?? null);

        return $page;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Page $page, array $data): void
    {
        $data['content'] ??= '';

        if (($data['image'] ?? null) instanceof UploadedFile) {
            $data['image'] = $this->imageService->replace($page->image, $data['image'], self::IMAGE_DIRECTORY);
        }

        $page->update($data);
        $this->syncKeywordTags->handle($page, $data['meta_keyword'] ?? null);
    }

    public function delete(Page $page): void
    {
        $page->delete();
    }
}
