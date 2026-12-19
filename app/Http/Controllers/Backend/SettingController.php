<?php

namespace App\Http\Controllers\Backend;

use App\Actions\Backend\StoreUploadedImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingRequest;
use App\Models\Setting;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

                    if ($setting && $setting->value) {
                        $oldPath = Str::after($setting->value, 'storage/');
                        if (Storage::disk('public')->exists($oldPath)) {
                            Storage::disk('public')->delete($oldPath);
                        }
                    }

                    $path = match ($key) {
                        'site_favicon' => $request->file($key)->store('settings', 'public'),
                        'og_image' => $this->storeUploadedImage->handle($request->file($key), 'settings', 'jpg'),
                        default => $this->storeUploadedImage->handle($request->file($key), 'settings'),
                    };

                    Setting::updateOrCreate(
                        ['key' => $key],
                        ['value' => 'storage/'.$path]
                    );

                    continue;
                }

                if ($key === 'maintenance_mode') {
                    $value = $request->maintenance_mode ? 'true' : 'false';
                }

                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }

            if (! $request->has('maintenance_mode')) {
                Setting::updateOrCreate(
                    ['key' => 'maintenance_mode'],
                    ['value' => 'false']
                );
            }
        });

        Cache::forget('frontend_settings');

        return back()->with('success', 'Settings updated successfully.');
    }
}
