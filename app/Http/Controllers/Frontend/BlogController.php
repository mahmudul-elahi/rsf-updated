<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Contracts\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('frontend.blogs.index');
    }

    public function show(Blog $blog): View
    {
        return view('frontend.blogs.show', compact('blog'));
    }
}
