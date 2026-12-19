<?php

namespace App\Http\Controllers\Backend;

use App\Actions\Backend\GenerateUniqueSlug;
use App\Actions\Backend\StoreUploadedImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAccessibilityRequest;
use App\Http\Requests\UpdateAccessibilityRequest;
use App\Models\Accessibility;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class AccessibilityController extends Controller
{
    public function __construct(
        private readonly StoreUploadedImage $storeUploadedImage,
        private readonly GenerateUniqueSlug $generateUniqueSlug,
    ) {}

    /**
     * Display a listing of the resource.
     */
    public function index(): Factory|View
    {
        $accessibilities = Accessibility::latest()->paginate(10);

        return view('backend.accessibilities.index', ['accessibilities' => $accessibilities]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Factory|View
    {
        return view('backend.accessibilities.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAccessibilityRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = $this->generateUniqueSlug->handle(Accessibility::class, $request->heading, 'accessibility');

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $path = $this->storeUploadedImage->handle($request->file('image'), 'accessibilities');
            $data['image'] = 'storage/'.$path;
        }

        $accessibility = Accessibility::create($data);

        if ($request->filled('meta_keyword')) {
            $tags = collect(explode(',', $request->meta_keyword))
                ->map(fn ($tag): string => trim($tag))
                ->filter()
                ->all();

            $accessibility->syncTags($tags);
        }

        return to_route('accessibilities.index')
            ->with('success', 'Accessibility item created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Accessibility $accessibility): Factory|View
    {
        return view('backend.accessibilities.edit', ['accessibility' => $accessibility]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAccessibilityRequest $request, Accessibility $accessibility): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($accessibility->image) {
                $oldImagePath = str_starts_with($accessibility->image, 'storage/')
                    ? substr($accessibility->image, 8)
                    : $accessibility->image;

                Storage::disk('public')->delete($oldImagePath);
            }

            $path = $this->storeUploadedImage->handle($request->file('image'), 'accessibilities');
            $data['image'] = 'storage/'.$path;
        }

        $accessibility->update($data);

        $tags = collect(explode(',', (string) $request->input('meta_keyword')))
            ->map(fn (string $tag): string => trim($tag))
            ->filter()
            ->all();

        $accessibility->syncTags($tags);

        return to_route('accessibilities.index')
            ->with('success', 'Accessibility item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Accessibility $accessibility): RedirectResponse
    {
        $accessibility->delete();

        return back()->with('success', 'Accessibility item deleted successfully.');
    }
}
