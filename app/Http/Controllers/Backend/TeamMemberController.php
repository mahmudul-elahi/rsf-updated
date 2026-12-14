<?php

namespace App\Http\Controllers\Backend;

use App\Actions\Backend\StoreUploadedImage;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTeamMemberRequest;
use App\Http\Requests\UpdateTeamMemberRequest;
use App\Models\TeamMember;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TeamMemberController extends Controller
{
    public function __construct(private readonly StoreUploadedImage $storeUploadedImage) {}

    public function index(): View
    {
        $members = TeamMember::ordered()->withCount('blogs')->get();

        return view('backend.team-members.index', compact('members'));
    }

    public function create(): View
    {
        return view('backend.team-members.form', ['member' => new TeamMember]);
    }

    public function store(StoreTeamMemberRequest $request): RedirectResponse
    {
        $data = $this->attributes($request);
        $data['sort_order'] ??= TeamMember::max('sort_order') + 1;
        $data['slug'] = $this->generateUniqueSlug($data['name']);

        if ($request->hasFile('photo')) {
            $data['photo'] = 'storage/'.$this->storeUploadedImage->handle($request->file('photo'), 'team');
        }

        TeamMember::create($data);

        return redirect()->route('team-members.index')->with('success', 'Team member added successfully!');
    }

    public function edit(TeamMember $teamMember): View
    {
        return view('backend.team-members.form', ['member' => $teamMember]);
    }

    public function update(UpdateTeamMemberRequest $request, TeamMember $teamMember): RedirectResponse
    {
        $data = $this->attributes($request);
        $data['sort_order'] ??= $teamMember->sort_order;

        if ($teamMember->name !== $data['name']) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $teamMember->id);
        }

        if ($request->hasFile('photo')) {
            if ($teamMember->photo) {
                Storage::disk('public')->delete(Str::after($teamMember->photo, 'storage/'));
            }

            $data['photo'] = 'storage/'.$this->storeUploadedImage->handle($request->file('photo'), 'team');
        }

        $teamMember->update($data);

        return redirect()->route('team-members.index')->with('success', 'Team member updated successfully!');
    }

    public function destroy(TeamMember $teamMember): RedirectResponse
    {
        $teamMember->delete();

        return back()->with('success', 'Team member deleted successfully!');
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(StoreTeamMemberRequest|UpdateTeamMemberRequest $request): array
    {
        return [
            ...$request->safe()->except('photo'),
            'links' => array_values(array_filter($request->validated('links') ?? [], fn (array $link): bool => filled($link['url'] ?? null))),
            'is_published' => $request->boolean('is_published'),
            'has_profile' => $request->boolean('has_profile'),
        ];
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $originalSlug = Str::slug($name, '-', null) ?: 'author';
        $slug = $originalSlug;
        $counter = 1;

        while (
            TeamMember::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
