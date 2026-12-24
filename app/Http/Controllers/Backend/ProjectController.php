<?php

namespace App\Http\Controllers\Backend;

use App\Actions\Backend\GenerateUniqueSlug;
use App\Actions\Backend\StoreUploadedImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function __construct(
        private readonly StoreUploadedImage $storeUploadedImage,
        private readonly GenerateUniqueSlug $generateUniqueSlug,
    ) {}

    public function index(): Factory|View
    {
        $projects = Project::latest()->paginate(10);

        return view('backend.projects.index', ['projects' => $projects]);
    }

    public function create(): Factory|View
    {
        return view('backend.projects.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['slug'] = $this->generateUniqueSlug->handle(Project::class, $request->title, 'project');

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $path = $this->storeUploadedImage->handle($request->file('image'), 'projects');
            $data['image'] = 'storage/'.$path;
        }

        $project = Project::create($data);

        if ($request->filled('meta_keyword')) {
            $tags = collect(explode(',', $request->meta_keyword))
                ->map(fn ($t): string => trim($t))
                ->filter()
                ->all();

            $project->syncTags($tags);
        }

        return to_route('projects.index')
            ->with('success', 'Project created successfully!');
    }

    public function edit(Project $project): Factory|View
    {
        return view('backend.projects.edit', ['project' => $project]);
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $path = $this->storeUploadedImage->handle($request->file('image'), 'projects');
            $data['image'] = 'storage/'.$path;

            if ($project->image) {
                Storage::disk('public')->delete(str_replace('storage/', '', $project->image));
            }
        }

        $project->update($data);

        if ($request->filled('meta_keyword')) {
            $tags = collect(explode(',', $request->meta_keyword))
                ->map(fn ($t): string => trim($t))
                ->filter()
                ->all();

            $project->syncTags($tags);
        } else {
            $project->syncTags([]);
        }

        return to_route('projects.index')
            ->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->syncTags([]);

        $project->delete();

        return back()->with('success', 'Project Deleted Successfully.');
    }
}
