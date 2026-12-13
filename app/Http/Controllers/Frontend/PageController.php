<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\ClientType;
use App\Enums\PageSchemaType;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Page;
use App\Models\Project;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function show(Page $page): View
    {
        if ($page->schema_type === PageSchemaType::ABOUT) {
            $organizations = Client::ordered()->get()->groupBy(fn (Client $client): string => $client->type->value);

            return view('frontend.pages.about', [
                'page' => $page,
                'members' => TeamMember::published()->ordered()->get(),
                'featuredProjects' => Project::where('is_featured', true)->latest()->get(),
                'clients' => $organizations->get(ClientType::CLIENT->value, collect()),
                'partners' => $organizations->get(ClientType::PARTNER->value, collect()),
            ]);
        }

        return view('frontend.pages.show', compact('page'));
    }
}
