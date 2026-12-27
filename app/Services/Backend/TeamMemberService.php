<?php

namespace App\Services\Backend;

use App\Actions\Backend\GenerateUniqueSlug;
use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;

class TeamMemberService
{
    private const string PHOTO_DIRECTORY = 'team';

    public function __construct(
        private readonly ImageService $imageService,
        private readonly GenerateUniqueSlug $generateUniqueSlug,
    ) {}

    /**
     * @return Collection<int, TeamMember>
     */
    public function all(): Collection
    {
        return TeamMember::ordered()->withCount('blogs')->get();
    }

    /**
     * A member without a chosen position goes last.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): TeamMember
    {
        $photo = Arr::pull($data, 'photo');
        $data = $this->prepare($data);
        $data['sort_order'] ??= TeamMember::max('sort_order') + 1;
        $data['slug'] = $this->generateUniqueSlug->handle(TeamMember::class, $data['name'], 'author');

        if ($photo instanceof UploadedFile) {
            $data['photo'] = $this->imageService->store($photo, self::PHOTO_DIRECTORY);
        }

        return TeamMember::create($data);
    }

    /**
     * Without a new photo the member keeps the current one.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(TeamMember $teamMember, array $data): void
    {
        $photo = Arr::pull($data, 'photo');
        $data = $this->prepare($data);
        $data['sort_order'] ??= $teamMember->sort_order;

        if ($photo instanceof UploadedFile) {
            $data['photo'] = $this->imageService->replace($teamMember->photo, $photo, self::PHOTO_DIRECTORY);
        }

        $teamMember->update($data);
    }

    public function delete(TeamMember $teamMember): void
    {
        $teamMember->delete();
    }

    /**
     * Drops links without an address and turns the switches off when they were not sent.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function prepare(array $data): array
    {
        return [
            ...$data,
            'links' => array_values(array_filter($data['links'] ?? [], fn (array $link): bool => filled($link['url'] ?? null))),
            'is_published' => (bool) ($data['is_published'] ?? false),
            'has_profile' => (bool) ($data['has_profile'] ?? false),
        ];
    }
}
