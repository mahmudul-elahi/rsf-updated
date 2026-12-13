<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateHomepageRequest;
use App\Models\Setting;
use App\View\HomepageContent;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class HomepageController extends Controller
{
    public function edit(): View
    {
        $content = HomepageContent::from(Setting::pluck('value', 'key')->all());

        return view('backend.homepage.edit', compact('content'));
    }

    public function update(UpdateHomepageRequest $request): RedirectResponse
    {
        $content = $request->validated();

        foreach (['statistics', 'advantages', 'faq'] as $list) {
            $content[$list] = array_values(array_filter(
                $content[$list] ?? [],
                fn (array $row): bool => array_filter($row) !== [],
            ));
        }

        $content['contact_fields'] = $content['contact_fields'] ?? [];

        Setting::updateOrCreate(
            ['key' => HomepageContent::SETTING_KEY],
            ['value' => json_encode($content, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)],
        );

        return back()->with('success', 'Homepage updated successfully!');
    }
}
