<?php

namespace App\Http\Controllers\Backend;

use App\Actions\Backend\GenerateUniqueSlug;
use App\Actions\Backend\StoreUploadedImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Models\Blog;
use App\Models\TeamMember;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function __construct(
        private readonly StoreUploadedImage $storeUploadedImage,
        private readonly GenerateUniqueSlug $generateUniqueSlug,
    ) {}

    public function index(): Factory|View
    {
        $blogs = Blog::latest()->paginate(10);

        return view('backend.blogs.index', ['blogs' => $blogs]);
    }

    public function create(): Factory|View
    {
        return view('backend.blogs.create', ['authors' => $this->authors()]);
    }

    public function store(StoreBlogRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (isset($data['related_items'])) {
            $data['related_items'] = array_values(array_unique(array_filter($data['related_items'])));
        }

        $data['faq'] = $request->questions();
        $data['published_at'] = $request->publishedAt();
        $data['slug'] = $this->generateUniqueSlug->handle(Blog::class, $request->heading, 'blog');

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $path = $this->storeUploadedImage->handle($request->file('image'), 'blogs');
            $data['image'] = 'storage/'.$path;
        }

        $blog = Blog::create($data);

        if ($request->filled('meta_keyword')) {
            $tags = collect(explode(',', $request->meta_keyword))
                ->map(fn ($t): string => trim($t))
                ->filter()
                ->all();

            $blog->syncTags($tags);
        }

        return to_route('blogs.index')
            ->with('success', 'Blog created successfully!');
    }

    public function edit(Blog $blog): Factory|View
    {
        return view('backend.blogs.edit', ['blog' => $blog, 'authors' => $this->authors()]);
    }

    public function update(UpdateBlogRequest $request, Blog $blog): RedirectResponse
    {
        $data = $request->validated();

        if (isset($data['related_items'])) {
            $data['related_items'] = array_values(array_unique(array_filter($data['related_items'])));
        }

        if ($request->has('faq')) {
            $data['faq'] = $request->questions();
        }

        $data['published_at'] = $request->publishedAt($blog->published_at);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $path = $this->storeUploadedImage->handle($request->file('image'), 'blogs');
            $data['image'] = 'storage/'.$path;

            if ($blog->image) {
                Storage::disk('public')->delete(Str::after($blog->image, 'storage/'));
            }
        }

        $blog->update($data);

        if ($request->filled('meta_keyword')) {
            $tags = collect(explode(',', $request->meta_keyword))
                ->map(fn ($t): string => trim($t))
                ->filter()
                ->all();

            $blog->syncTags($tags);
        } else {
            $blog->syncTags([]);
        }

        return to_route('blogs.index')
            ->with('success', 'Blog updated successfully!');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $blog->delete();

        return back()->with('success', 'Blog deleted successfully!');
    }

    /**
     * @return Collection<int, TeamMember>
     */
    private function authors(): Collection
    {
        return TeamMember::withProfile()->ordered()->get(['id', 'name']);
    }
}
