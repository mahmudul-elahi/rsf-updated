<?php

namespace App\Http\Controllers\Backend;

use App\Actions\Backend\StoreUploadedImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateHomepageRequest;
use App\Models\Setting;
use App\View\HomepageContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class HomepageController extends Controller
{
    public function __construct(private readonly StoreUploadedImage $storeUploadedImage) {}

    public function edit(): View
    {
        $settings = Setting::pluck('value', 'key')->all();

        return view('backend.homepage.edit', [
            'content' => HomepageContent::from($settings),
            'heroImage' => HomepageContent::heroImage($settings),
            'hasOwnHeroImage' => filled($settings[HomepageContent::HERO_IMAGE_SETTING] ?? null),
        ]);
    }

    public function update(UpdateHomepageRequest $request): RedirectResponse
    {
        $content = $request->safe()->except(['hero_image', 'remove_hero_image']);

        foreach (['statistics', 'advantages', 'faq'] as $list) {
            $content[$list] = array_values(array_filter(
                $content[$list] ?? [],
                fn (array $row): bool => array_filter($row) !== [],
            ));
        }

        $content['contact_fields'] ??= [];

        $this->updateHeroImage($request);

        Setting::updateOrCreate(
            ['key' => HomepageContent::SETTING_KEY],
            ['value' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)],
        );

        return back()->with('success', 'Homepage updated successfully!');
    }

    /**
     * Saves a newly uploaded banner photo, or goes back to the site's own when asked, and deletes the one it replaces.
     */
    private function updateHeroImage(UpdateHomepageRequest $request): void
    {
        if (! $request->hasFile('hero_image') && ! $request->boolean('remove_hero_image')) {
            return;
        }

        $newImage = null;

        if ($request->hasFile('hero_image')) {
            try {
                $path = $this->storeUploadedImage->handle($request->file('hero_image'), 'settings', maxSide: HomepageContent::HERO_IMAGE_MAX_SIDE);
            } catch (RuntimeException) {
                throw ValidationException::withMessages(['hero_image' => 'The image could not be saved. Please try again.']);
            }

            $newImage = 'storage/'.$path;
        }

        $setting = Setting::firstOrNew(['key' => HomepageContent::HERO_IMAGE_SETTING]);
        $oldImage = $setting->value;

        $setting->fill(['value' => $newImage])->save();

        if (filled($oldImage)) {
            Storage::disk('public')->delete(Str::after($oldImage, 'storage/'));
        }
    }
}
