<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Accessibility;
use App\Models\Blog;
use App\Models\Email;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('backend.dashboard', [
            'totalProducts' => Product::count(),
            'totalProjects' => Project::count(),
            'totalBlogs' => Blog::count(),
            'totalAccessibilities' => Accessibility::count(),
            'totalPages' => Page::count(),
            'totalMessages' => Email::count(),
            'unreadMessages' => Email::where('is_read', false)->count(),
            'totalUsers' => User::count(),
            'recentMessages' => Email::latest()->take(5)->get(),
        ]);
    }
}
