<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Models\Page;
use App\Services\Backend\PageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PageController extends Controller
{
    public function __construct(private readonly PageService $pageService) {}

    public function index(): View
    {
        return view('backend.pages.index', ['pages' => $this->pageService->paginate()]);
    }

    public function create(): View
    {
        return view('backend.pages.create');
    }

    public function store(StorePageRequest $request): RedirectResponse
    {
        $this->pageService->create($request->pageData());

        return to_route('pages.index')->with('success', 'Page created successfully!');
    }

    public function show(string $page): RedirectResponse
    {
        return to_route('pages.edit', $this->pageService->findByIdOrSlug($page));
    }

    public function edit(Page $page): View
    {
        return view('backend.pages.edit', ['page' => $page]);
    }

    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        $this->pageService->update($page, $request->pageData());

        return to_route('pages.index')->with('success', 'Page updated successfully!');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $this->pageService->delete($page);

        return back()->with('success', 'Page deleted successfully!');
    }
}
