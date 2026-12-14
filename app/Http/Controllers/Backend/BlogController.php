<?php

namespace App\Http\Controllers\Backend;

use App\Actions\Backend\StoreUploadedImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Models\Blog;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function __construct(private readonly StoreUploadedImage $storeUploadedImage) {}

    public function index()
    {
        $blogs = Blog::latest()->paginate(10);

        return view('backend.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('backend.blogs.create', ['authors' => $this->authors()]);
    }

    public function store(StoreBlogRequest $request)
    {
        $data = $request->validated();

        $data['faq'] = $request->questions();
        $data['slug'] = $this->generateUniqueSlug($request->heading);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $path = $this->storeUploadedImage->handle($request->file('image'), 'blogs');
            $data['image'] = 'storage/'.$path;
        }

        $blog = Blog::create($data);

        if ($request->filled('meta_keyword')) {
            $tags = collect(explode(',', $request->meta_keyword))
                ->map(fn ($t) => trim($t))
                ->filter()
                ->toArray();

            $blog->syncTags($tags);
        }

        return redirect()->route('blogs.index')
            ->with('success', 'Blog created successfully!');
    }

    public function edit(Blog $blog)
    {
        return view('backend.blogs.edit', ['blog' => $blog, 'authors' => $this->authors()]);
    }

    public function update(UpdateBlogRequest $request, Blog $blog)
    {
        $data = $request->validated();

        if ($request->has('faq')) {
            $data['faq'] = $request->questions();
        }

        if ($blog->heading !== $request->heading) {
            $data['slug'] = $this->generateUniqueSlug($request->heading, $blog->id);
        }

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($blog->image) {
                Storage::disk('public')->delete(Str::after($blog->image, 'storage/'));
            }

            $path = $this->storeUploadedImage->handle($request->file('image'), 'blogs');
            $data['image'] = 'storage/'.$path;
        }

        $blog->update($data);

        if ($request->filled('meta_keyword')) {
            $tags = collect(explode(',', $request->meta_keyword))
                ->map(fn ($t) => trim($t))
                ->filter()
                ->toArray();

            $blog->syncTags($tags);
        } else {
            $blog->syncTags([]);
        }

        return redirect()->route('blogs.index')
            ->with('success', 'Blog updated successfully!');
    }

    public function destroy(Blog $blog)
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

    private function generateUniqueSlug(string $heading, ?int $ignoreId = null): string
    {
        $slug = Str::slug($heading, '-', null);
        $originalSlug = $slug ?: 'blog';
        $slug = $originalSlug;
        $counter = 1;

        while (
            Blog::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
