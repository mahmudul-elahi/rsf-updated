<?php

use App\Models\Project;
use App\View\Excerpt;
use App\View\ImageSize;
use App\View\NextInLine;
use App\View\StructuredData;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public Project $project;

    /**
     * @return Collection<int, Project>
     */
    #[Computed]
    public function otherProjects(): Collection
    {
        return NextInLine::after(Project::query()->latest()->orderByDesc('id'), $this->project);
    }

    public function render(): View
    {
        $title = $this->project->meta_title ?: $this->project->title;
        $description = $this->project->meta_description ?: Excerpt::fromHtml($this->project->description, 160);

        return $this->view()->title($title)->layoutData([
            'description' => $description,
            'image' => $this->project->image,
            'type' => 'website',
            'showProjects' => false,
            'keywords' => $this->project->tags->pluck('name')->implode(', '),
            'schema' => [
                StructuredData::project($this->project),
                StructuredData::breadcrumbs([['פרויקטים', route('projects.all')], [$this->project->title, url()->current()]]),
            ],
        ]);
    }
};
?>

<div>
    <section class="product-details-page" dir="rtl">
        <div class="container">
            <h1>{{ $project->title }}</h1>

            <nav aria-label="נתיב ניווט" dir="rtl">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a class="breadcrumb-link" href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a>
                    </li>
                    <li class="breadcrumb-divider" aria-hidden="true"></li>
                    <li class="breadcrumb-item">
                        <a class="breadcrumb-link" href="{{ route('projects.all') }}" wire:navigate>פרויקטים</a>
                    </li>
                    <li class="breadcrumb-divider" aria-hidden="true"></li>
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $project->title }}
                    </li>
                </ol>
            </nav>


            <div class="media-content">
                <div class="project-details-image">
                    <img fetchpriority="high" src="{{ asset($project->image) }}" {{ ImageSize::attributes($project->image) }} alt="{{ $project->title }}" title="{{ $project->title }}">
                </div>

                <x-frontend.rich-content class="project-details-content" :html="$project->description" />

                @if ($project->client_website)
                    <a href="{{ $project->client_website }}" class="button button-primary mt-7" target="_blank"
                        rel="noopener noreferrer">
                        מעבר לאתר
                        <i class="bi bi-arrow-left-short" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
    </section>

    @if ($this->otherProjects->isNotEmpty())
        <section class="products products-home" dir="rtl">
            <div class="container">
                <div class="product-heading">
                    <h2>פרויקטים נוספים</h2>
                    <a class="button button-outline-primary" href="{{ route('projects.all') }}" wire:navigate>לכל הפרויקטים</a>
                </div>

                <div class="row g-7">
                    @foreach ($this->otherProjects as $otherProject)
                        <div class="md:col-4">
                            <x-frontend.content-card :image="$otherProject->image" :title="$otherProject->title" :url="route('projects.show_detail', $otherProject)"
                                :text="$otherProject->meta_description ?: Excerpt::fromHtml($otherProject->description, 110)" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>
