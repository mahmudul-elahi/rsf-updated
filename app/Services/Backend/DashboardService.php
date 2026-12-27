<?php

namespace App\Services\Backend;

use App\Models\Accessibility;
use App\Models\Blog;
use App\Models\Email;
use App\Models\Page;
use App\Models\Product;
use App\Models\Project;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * Everything the dashboard shows, with all the counts read in one query.
     *
     * @return array{stats: array<int, array{label: string, count: int, icon: string, color: string, route: string}>, unreadMessages: int, recentMessages: Collection<int, Email>}
     */
    public function overview(): array
    {
        $counts = DB::query()
            ->selectSub(Product::query()->selectRaw('count(*)'), 'products')
            ->selectSub(Project::query()->selectRaw('count(*)'), 'projects')
            ->selectSub(Blog::query()->selectRaw('count(*)'), 'blogs')
            ->selectSub(Email::query()->selectRaw('count(*)'), 'messages')
            ->selectSub(Email::query()->where('is_read', false)->selectRaw('count(*)'), 'unread_messages')
            ->selectSub(Page::query()->selectRaw('count(*)'), 'pages')
            ->selectSub(Accessibility::query()->selectRaw('count(*)'), 'accessibilities')
            ->selectSub(TeamMember::query()->selectRaw('count(*)'), 'team_members')
            ->sole();

        return [
            'stats' => [
                ['label' => 'Products', 'count' => $counts->products, 'icon' => 'bi-box-seam', 'color' => 'primary', 'route' => 'products.index'],
                ['label' => 'Projects', 'count' => $counts->projects, 'icon' => 'bi-kanban', 'color' => 'success', 'route' => 'projects.index'],
                ['label' => 'Blog Posts', 'count' => $counts->blogs, 'icon' => 'bi-journal-text', 'color' => 'warning', 'route' => 'blogs.index'],
                ['label' => 'Messages', 'count' => $counts->messages, 'icon' => 'bi-envelope', 'color' => 'info', 'route' => 'emails.index'],
                ['label' => 'Pages', 'count' => $counts->pages, 'icon' => 'bi-file-earmark-text', 'color' => 'secondary', 'route' => 'pages.index'],
                ['label' => 'Accessibility', 'count' => $counts->accessibilities, 'icon' => 'bi-universal-access', 'color' => 'purple', 'route' => 'accessibilities.index'],
                ['label' => 'Team Members', 'count' => $counts->team_members, 'icon' => 'bi-people', 'color' => 'danger', 'route' => 'team-members.index'],
            ],
            'unreadMessages' => (int) $counts->unread_messages,
            'recentMessages' => Email::latest()->take(5)->get(),
        ];
    }
}
