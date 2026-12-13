<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;

class AuthorController extends Controller
{
    public function show(TeamMember $teamMember): View
    {
        abort_unless($teamMember->hasPublicProfile(), 404);

        return view('frontend.authors.show', [
            'author' => $teamMember,
            'blogs' => $teamMember->blogs()->latest()->get(['id', 'heading', 'slug']),
        ]);
    }
}
