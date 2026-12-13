<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\ClientType;
use App\Enums\PageSchemaType;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Page;
use App\Models\Project;
use App\Models\TeamMember;
use App\View\ContentLink;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class PageController extends Controller
{
    public function show(Page $page): View|RedirectResponse
    {
        if ($page->redirect_to && $target = ContentLink::resolve([$page->redirect_to])) {
            return redirect($target[0]['url'], 301);
        }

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

        return view('frontend.pages.show', [
            'page' => $page,
            'relatedItems' => ContentLink::resolve($page->related_items ?? []),
        ]);
    }
}
