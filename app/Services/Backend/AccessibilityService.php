<?php

namespace App\Services\Backend;

use App\Actions\Backend\GenerateUniqueSlug;
use App\Actions\Backend\SyncKeywordTags;
use App\Models\Accessibility;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;

class AccessibilityService
{
    private const string IMAGE_DIRECTORY = 'accessibilities';

    public function __construct(
        private readonly ImageService $imageService,
        private readonly GenerateUniqueSlug $generateUniqueSlug,
        private readonly SyncKeywordTags $syncKeywordTags,
    ) {}

    /**
     * @return LengthAwarePaginator<int, Accessibility>
     */
    public function paginate(): LengthAwarePaginator
    {
        return Accessibility::latest()->paginate(10);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Accessibility
    {
        $data['slug'] = $this->generateUniqueSlug->handle(Accessibility::class, $data['heading'], 'accessibility');

        if (($data['image'] ?? null) instanceof UploadedFile) {
            $data['image'] = $this->imageService->store($data['image'], self::IMAGE_DIRECTORY);
        }

        $accessibility = Accessibility::create($data);
        $this->syncKeywordTags->handle($accessibility, $data['meta_keyword'] ?? null);

        return $accessibility;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Accessibility $accessibility, array $data): void
    {
        if (($data['image'] ?? null) instanceof UploadedFile) {
            $data['image'] = $this->imageService->replace($accessibility->image, $data['image'], self::IMAGE_DIRECTORY);
        }

        $accessibility->update($data);
        $this->syncKeywordTags->handle($accessibility, $data['meta_keyword'] ?? null);
    }

    public function delete(Accessibility $accessibility): void
    {
        $accessibility->delete();
    }
}
