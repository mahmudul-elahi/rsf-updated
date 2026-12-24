<?php

namespace App\Http\Controllers\Backend;

use App\Actions\Backend\StoreUploadedImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\Setting;
use App\View\SiteSettings;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class SettingController extends Controller
{
    public function __construct(private readonly StoreUploadedImage $storeUploadedImage) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): Factory|View
    {
        $settings = Setting::pluck('value', 'key')->toArray();

        return view('backend.settings.index', ['settings' => $settings]);
    }

    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {

            $inputs = $request->validated();

            foreach ($inputs as $key => $value) {

                $setting = Setting::where('key', $key)->first();

                if ($request->hasFile($key)) {

                    $path = match ($key) {
                        'site_favicon' => $request->file($key)->store('settings', 'public') ?: throw new RuntimeException('The site icon could not be saved.'),
                        'og_image' => $this->storeUploadedImage->handle($request->file($key), 'settings', 'jpg'),
                        default => $this->storeUploadedImage->handle($request->file($key), 'settings'),
                    };

                    if ($setting && $setting->value) {
                        $oldPath = Str::after($setting->value, 'storage/');
                        if (Storage::disk('public')->exists($oldPath)) {
                            Storage::disk('public')->delete($oldPath);
                        }
                    }

                    Setting::updateOrCreate(
                        ['key' => $key],
                        ['value' => 'storage/'.$path]
                    );

                    continue;
                }

                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }
        });

        SiteSettings::forget();

        return back()->with('success', 'Settings updated successfully.');
    }
}
