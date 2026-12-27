<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateHomepageRequest;
use App\Services\Backend\HomepageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class HomepageController extends Controller
{
    public function __construct(private readonly HomepageService $homepageService) {}

    public function edit(): View
    {
        return view('backend.homepage.edit', $this->homepageService->formData());
    }

    public function update(UpdateHomepageRequest $request): RedirectResponse
    {
        $this->homepageService->update($request->validated());

        return back()->with('success', 'Homepage updated successfully!');
    }
}
