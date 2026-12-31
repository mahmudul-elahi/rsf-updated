<?php

namespace App\Services\Backend;

use App\Actions\Backend\GenerateUniqueSlug;
use App\Actions\Backend\SyncKeywordTags;
use App\Models\Project;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;

class ProjectService
{
    private const string IMAGE_DIRECTORY = 'projects';

    public function __construct(
        private readonly ImageService $imageService,
        private readonly GenerateUniqueSlug $generateUniqueSlug,
        private readonly SyncKeywordTags $syncKeywordTags,
    ) {}

    /**
     * @return LengthAwarePaginator<int, Project>
     */
    public function paginate(): LengthAwarePaginator
    {
        return Project::latest()->paginate(10);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Project
    {
        $data['slug'] = $this->generateUniqueSlug->handle(Project::class, $data['title'], 'project');

        if (($data['image'] ?? null) instanceof UploadedFile) {
            $data['image'] = $this->imageService->store($data['image'], self::IMAGE_DIRECTORY);
        }

        $project = Project::create($data);
        $this->freeHomePosition($project);
        $this->syncKeywordTags->handle($project, $data['meta_keyword'] ?? null);

        return $project;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Project $project, array $data): void
    {
        if (($data['image'] ?? null) instanceof UploadedFile) {
            $data['image'] = $this->imageService->replace($project->image, $data['image'], self::IMAGE_DIRECTORY);
        }

        $project->update($data);
        $this->freeHomePosition($project);
        $this->syncKeywordTags->handle($project, $data['meta_keyword'] ?? null);
    }

    public function delete(Project $project): void
    {
        $project->syncTags([]);
        $project->delete();
    }

    /**
     * A place on the homepage holds one project, so the project that had it before gives it up.
     */
    private function freeHomePosition(Project $project): void
    {
        if ($project->home_position !== null) {
            Project::whereKeyNot($project->id)->where('home_position', $project->home_position)->update(['home_position' => null]);
        }
    }
}
