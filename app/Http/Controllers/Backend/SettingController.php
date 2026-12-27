<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSettingRequest;
use App\Services\Backend\SettingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SettingController extends Controller
{
    public function __construct(private readonly SettingService $settingService) {}

    public function index(): View
    {
        return view('backend.settings.index', ['settings' => $this->settingService->all()]);
    }

    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        $this->settingService->update($request->validated());

        return back()->with('success', 'Settings updated successfully.');
    }
}
