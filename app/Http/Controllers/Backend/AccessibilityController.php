<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAccessibilityRequest;
use App\Http\Requests\UpdateAccessibilityRequest;
use App\Models\Accessibility;
use App\Services\Backend\AccessibilityService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AccessibilityController extends Controller
{
    public function __construct(private readonly AccessibilityService $accessibilityService) {}

    public function index(): View
    {
        return view('backend.accessibilities.index', ['accessibilities' => $this->accessibilityService->paginate()]);
    }

    public function create(): View
    {
        return view('backend.accessibilities.create');
    }

    public function store(StoreAccessibilityRequest $request): RedirectResponse
    {
        $this->accessibilityService->create($request->validated());

        return to_route('accessibilities.index')->with('success', 'Accessibility item created successfully.');
    }

    public function edit(Accessibility $accessibility): View
    {
        return view('backend.accessibilities.edit', ['accessibility' => $accessibility]);
    }

    public function update(UpdateAccessibilityRequest $request, Accessibility $accessibility): RedirectResponse
    {
        $this->accessibilityService->update($accessibility, $request->validated());

        return to_route('accessibilities.index')->with('success', 'Accessibility item updated successfully.');
    }

    public function destroy(Accessibility $accessibility): RedirectResponse
    {
        $this->accessibilityService->delete($accessibility);

        return back()->with('success', 'Accessibility item deleted successfully.');
    }
}
