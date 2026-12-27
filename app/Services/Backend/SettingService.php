<?php

namespace App\Services\Backend;

use App\Models\Setting;
use App\View\SiteSettings;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SettingService
{
    private const string IMAGE_DIRECTORY = 'settings';

    public function __construct(private readonly ImageService $imageService) {}

    /**
     * @return array<string, ?string>
     */
    public function all(): array
    {
        return Setting::pluck('value', 'key')->toArray();
    }

    /**
     * @param  array<string, UploadedFile|string|null>  $values
     */
    public function update(array $values): void
    {
        DB::transaction(function () use ($values): void {
            foreach ($values as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value instanceof UploadedFile ? $this->replaceFile($key, $value) : $value],
                );
            }
        });

        SiteSettings::forget();
    }

    private function replaceFile(string $key, UploadedFile $file): string
    {
        $newFile = match ($key) {
            'site_favicon' => $this->storeFavicon($file),
            'og_image' => $this->imageService->store($file, self::IMAGE_DIRECTORY, 'jpg'),
            default => $this->imageService->store($file, self::IMAGE_DIRECTORY),
        };

        $this->imageService->delete(Setting::where('key', $key)->value('value'));

        return $newFile;
    }

    /**
     * The site icon is kept exactly as uploaded.
     */
    private function storeFavicon(UploadedFile $file): string
    {
        $path = $file->store(self::IMAGE_DIRECTORY, 'public') ?: throw new RuntimeException('The site icon could not be saved.');

        return 'storage/'.$path;
    }
}
