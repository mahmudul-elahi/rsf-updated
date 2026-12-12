<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();

        return view('frontend.projects.index', compact('projects'));
    }

    public function search(Request $request)
    {
        $query = trim($request->get('q', ''));

        $projects = Project::when($query, fn ($q) => $q->where('title', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%"))
            ->latest()->get();

        return response()->json($projects->map(fn ($p) => [
            'title' => $p->title,
            'description' => \Str::limit(strip_tags($p->description), 120),
            'image' => asset($p->image),
            'url' => route('projects.show_detail', $p),
        ]));
    }

    public function show(Project $project)
    {
        return view('frontend.projects.show', compact('project'));
    }
}
