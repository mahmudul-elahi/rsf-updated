<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Models\Project;
use App\Services\Backend\ProjectService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProjectController extends Controller
{
    public function __construct(private readonly ProjectService $projectService) {}

    public function index(): View
    {
        return view('backend.projects.index', ['projects' => $this->projectService->paginate()]);
    }

    public function create(): View
    {
        return view('backend.projects.create');
    }

    public function store(StoreProjectRequest $request): RedirectResponse
    {
        $this->projectService->create($request->validated());

        return to_route('projects.index')->with('success', 'Project created successfully!');
    }

    public function edit(Project $project): View
    {
        return view('backend.projects.edit', ['project' => $project]);
    }

    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $this->projectService->update($project, $request->validated());

        return to_route('projects.index')->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->projectService->delete($project);

        return back()->with('success', 'Project Deleted Successfully.');
    }
}
