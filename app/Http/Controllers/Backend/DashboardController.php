<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Accessibility;
use App\Models\Blog;
use App\Models\Email;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('backend.dashboard', [
            'stats' => [
                ['label' => 'Products', 'count' => Product::count(), 'icon' => 'bi-box-seam', 'color' => 'primary', 'route' => 'products.index'],
                ['label' => 'Projects', 'count' => Project::count(), 'icon' => 'bi-kanban', 'color' => 'success', 'route' => 'projects.index'],
                ['label' => 'Blog Posts', 'count' => Blog::count(), 'icon' => 'bi-journal-text', 'color' => 'warning', 'route' => 'blogs.index'],
                ['label' => 'Messages', 'count' => Email::count(), 'icon' => 'bi-envelope', 'color' => 'info', 'route' => 'emails.index'],
                ['label' => 'Pages', 'count' => Page::count(), 'icon' => 'bi-file-earmark-text', 'color' => 'secondary', 'route' => 'pages.index'],
                ['label' => 'Accessibility', 'count' => Accessibility::count(), 'icon' => 'bi-universal-access', 'color' => 'purple', 'route' => 'accessibilities.index'],
                ['label' => 'Team Members', 'count' => TeamMember::count(), 'icon' => 'bi-people', 'color' => 'danger', 'route' => 'team-members.index'],
            ],
            'unreadMessages' => Email::where('is_read', false)->count(),
            'recentMessages' => Email::latest()->take(5)->get(),
        ]);
    }
}
