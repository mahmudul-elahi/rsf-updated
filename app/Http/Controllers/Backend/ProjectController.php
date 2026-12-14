<?php

namespace App\Http\Controllers\Backend;

use App\Actions\Backend\StoreUploadedImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function __construct(private readonly StoreUploadedImage $storeUploadedImage) {}

    public function index()
    {
        $projects = Project::latest()->paginate(10);

        return view('backend.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('backend.projects.create');
    }

    public function store(StoreProjectRequest $request)
    {
        $data = $request->validated();

        $data['slug'] = $this->generateUniqueSlug($request->title);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $path = $this->storeUploadedImage->handle($request->file('image'), 'projects');
            $data['image'] = 'storage/'.$path;
        }

        $project = Project::create($data);

        if ($request->filled('meta_keyword')) {
            $tags = collect(explode(',', $request->meta_keyword))
                ->map(fn ($t) => trim($t))
                ->filter()
                ->toArray();

            $project->syncTags($tags);
        }

        return redirect()->route('projects.index')
            ->with('success', 'Project created successfully!');
    }

    public function edit(Project $project)
    {
        return view('backend.projects.edit', compact('project'));
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $data = $request->validated();

        if ($project->title !== $request->title) {
            $data['slug'] = $this->generateUniqueSlug($request->title, $project->id);
        }

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($project->image) {
                Storage::disk('public')->delete(str_replace('storage/', '', $project->image));
            }

            $path = $this->storeUploadedImage->handle($request->file('image'), 'projects');
            $data['image'] = 'storage/'.$path;
        }

        $project->update($data);

        if ($request->filled('meta_keyword')) {
            $tags = collect(explode(',', $request->meta_keyword))
                ->map(fn ($t) => trim($t))
                ->filter()
                ->toArray();

            $project->syncTags($tags);
        } else {
            $project->syncTags([]);
        }

        return redirect()->route('projects.index')
            ->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project)
    {
        if ($project->image) {
            Storage::disk('public')->delete(str_replace('storage/', '', $project->image));
        }

        $project->syncTags([]);

        $project->delete();

        return back()->with('success', 'Project Deleted Successfully.');
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title, '-', null) ?: 'project';
        $slug = $base;
        $counter = 1;

        while (
            Project::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
