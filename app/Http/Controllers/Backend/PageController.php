<?php

namespace App\Http\Controllers\Backend;

use App\Actions\Backend\GenerateUniqueSlug;
use App\Actions\Backend\StoreUploadedImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Models\Page;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function __construct(
        private readonly StoreUploadedImage $storeUploadedImage,
        private readonly GenerateUniqueSlug $generateUniqueSlug,
    ) {}

    public function index()
    {
        $pages = Page::latest()->paginate(10);

        return view('backend.pages.index', compact('pages'));
    }

    public function create()
    {
        return view('backend.pages.create');
    }

    public function store(StorePageRequest $request)
    {
        $data = $request->validated();
        $data['content'] ??= '';

        if (isset($data['related_items'])) {
            $data['related_items'] = array_values(array_unique(array_filter($data['related_items'])));
        }

        $data['faq'] = $request->questions();
        $data['slug'] = $this->generateUniqueSlug->handle(Page::class, $request->title, 'page');

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $path = $this->storeUploadedImage->handle($request->file('image'), 'pages');
            $data['image'] = 'storage/'.$path;
        }

        $page = Page::create($data);
        $page->syncTags($this->keywords($request->meta_keyword));

        return redirect()
            ->route('pages.index')
            ->with('success', 'Page created successfully!');
    }

    public function show(string $page)
    {
        $pageModel = Page::where('id', $page)->orWhere('slug', $page)->firstOrFail();

        return redirect()->route('pages.edit', $pageModel);
    }

    public function edit(Page $page)
    {
        return view('backend.pages.edit', compact('page'));
    }

    public function update(UpdatePageRequest $request, Page $page)
    {
        $data = $request->validated();
        $data['content'] ??= '';

        if (isset($data['related_items'])) {
            $data['related_items'] = array_values(array_unique(array_filter($data['related_items'])));
        }

        if ($request->has('faq')) {
            $data['faq'] = $request->questions();
        }

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($page->image) {
                Storage::disk('public')->delete(Str::after($page->image, 'storage/'));
            }

            $path = $this->storeUploadedImage->handle($request->file('image'), 'pages');
            $data['image'] = 'storage/'.$path;
        }

        $page->update($data);
        $page->syncTags($this->keywords($request->meta_keyword));

        return redirect()
            ->route('pages.index')
            ->with('success', 'Page updated successfully!');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return back()->with('success', 'Page deleted successfully!');
    }

    /**
     * @return array<int, string>
     */
    private function keywords(?string $keywords): array
    {
        return collect(explode(',', (string) $keywords))
            ->map(fn (string $keyword): string => trim($keyword))
            ->filter()
            ->values()
            ->all();
    }
}
