<?php

namespace App\Services\Backend;

use App\Models\Setting;
use App\View\HomepageContent;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class HomepageService
{
    private const array LISTS = ['statistics', 'advantages', 'faq'];

    public function __construct(private readonly ImageService $imageService) {}

    /**
     * What the homepage form shows.
     *
     * @return array<string, mixed>
     */
    public function formData(): array
    {
        $settings = Setting::pluck('value', 'key')->all();

        return [
            'content' => HomepageContent::from($settings),
            'heroImage' => HomepageContent::heroImage($settings),
            'hasOwnHeroImage' => filled($settings[HomepageContent::HERO_IMAGE_SETTING] ?? null),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException When the banner photo cannot be saved
     */
    public function update(array $data): void
    {
        $heroImage = Arr::pull($data, 'hero_image');
        $removeHeroImage = (bool) Arr::pull($data, 'remove_hero_image');

        if ($heroImage instanceof UploadedFile) {
            $this->changeHeroImage($this->storeHeroImage($heroImage));
        } elseif ($removeHeroImage) {
            $this->changeHeroImage(null);
        }

        $this->saveContent($data);
    }

    /**
     * Saves the texts, without the rows that were left empty.
     *
     * @param  array<string, mixed>  $content
     */
    private function saveContent(array $content): void
    {
        foreach (self::LISTS as $list) {
            $content[$list] = array_values(array_filter(
                $content[$list] ?? [],
                fn (array $row): bool => array_filter($row) !== [],
            ));
        }

        $content['contact_fields'] ??= [];

        Setting::updateOrCreate(
            ['key' => HomepageContent::SETTING_KEY],
            ['value' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)],
        );
    }

    private function storeHeroImage(UploadedFile $file): string
    {
        try {
            return $this->imageService->store($file, 'settings', maxSide: HomepageContent::HERO_IMAGE_MAX_SIDE);
        } catch (RuntimeException) {
            throw ValidationException::withMessages(['hero_image' => 'The image could not be saved. Please try again.']);
        }
    }

    /**
     * Null goes back to the site's own banner photo. The photo it replaces is deleted.
     */
    private function changeHeroImage(?string $newImage): void
    {
        $setting = Setting::firstOrNew(['key' => HomepageContent::HERO_IMAGE_SETTING]);
        $oldImage = $setting->value;

        $setting->fill(['value' => $newImage])->save();

        $this->imageService->delete($oldImage);
    }
}
