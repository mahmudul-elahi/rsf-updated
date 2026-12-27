<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBlogRequest;
use App\Http\Requests\UpdateBlogRequest;
use App\Models\Blog;
use App\Services\Backend\BlogService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class BlogController extends Controller
{
    public function __construct(private readonly BlogService $blogService) {}

    public function index(): View
    {
        return view('backend.blogs.index', ['blogs' => $this->blogService->paginate()]);
    }

    public function create(): View
    {
        return view('backend.blogs.create', ['authors' => $this->blogService->authors()]);
    }

    public function store(StoreBlogRequest $request): RedirectResponse
    {
        $this->blogService->create($request->blogData());

        return to_route('blogs.index')->with('success', 'Blog created successfully!');
    }

    public function edit(Blog $blog): View
    {
        return view('backend.blogs.edit', ['blog' => $blog, 'authors' => $this->blogService->authors()]);
    }

    public function update(UpdateBlogRequest $request, Blog $blog): RedirectResponse
    {
        $this->blogService->update($blog, $request->blogData($blog));

        return to_route('blogs.index')->with('success', 'Blog updated successfully!');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $this->blogService->delete($blog);

        return back()->with('success', 'Blog deleted successfully!');
    }
}
