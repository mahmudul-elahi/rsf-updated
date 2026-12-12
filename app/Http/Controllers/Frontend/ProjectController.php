<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Contracts\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('frontend.projects.index');
    }

    public function show(Project $project): View
    {
        return view('frontend.projects.show', compact('project'));
    }
}
