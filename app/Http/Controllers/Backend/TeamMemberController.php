<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeamMemberRequest;
use App\Http\Requests\UpdateTeamMemberRequest;
use App\Models\TeamMember;
use App\Services\Backend\TeamMemberService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class TeamMemberController extends Controller
{
    public function __construct(private readonly TeamMemberService $teamMemberService) {}

    public function index(): View
    {
        return view('backend.team-members.index', ['members' => $this->teamMemberService->all()]);
    }

    public function create(): View
    {
        return view('backend.team-members.form', ['member' => new TeamMember]);
    }

    public function store(StoreTeamMemberRequest $request): RedirectResponse
    {
        $this->teamMemberService->create($request->validated());

        return to_route('team-members.index')->with('success', 'Team member added successfully!');
    }

    public function edit(TeamMember $teamMember): View
    {
        return view('backend.team-members.form', ['member' => $teamMember]);
    }

    public function update(UpdateTeamMemberRequest $request, TeamMember $teamMember): RedirectResponse
    {
        $this->teamMemberService->update($teamMember, $request->validated());

        return to_route('team-members.index')->with('success', 'Team member updated successfully!');
    }

    public function destroy(TeamMember $teamMember): RedirectResponse
    {
        $this->teamMemberService->delete($teamMember);

        return back()->with('success', 'Team member deleted successfully!');
    }
}
