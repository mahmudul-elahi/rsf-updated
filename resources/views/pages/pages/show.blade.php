<?php

use App\Enums\ClientType;
use App\Enums\PageSchemaType;
use App\Models\Client;
use App\Models\Page;
use App\Models\Project;
use App\Models\TeamMember;
use App\View\ContentLink;
use App\View\ContentSections;
use App\View\Excerpt;
use App\View\HomepageContent;
use App\View\ImageSize;
use App\View\SiteSettings;
use App\View\StructuredData;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public Page $page;

    /**
     * /about has no slug in its address, so it shows the About page; that page's own /pages address moves to /about.
     */
    public function mount(?Page $page = null): void
    {
        $this->page = $page ?? Page::about() ?? abort(404);

        if ($page !== null && $page->isTheAboutPage()) {
            abort(redirect()->route('about', status: 301));
        }

        if ($this->page->redirect_to && $target = ContentLink::resolve([$this->page->redirect_to])) {
            abort(redirect($target[0]['url'], 301));
        }
    }

    /**
     * @return EloquentCollection<int, TeamMember>
     */
    #[Computed]
    public function members(): EloquentCollection
    {
        return TeamMember::published()->ordered()->get();
    }

    /**
     * @return EloquentCollection<int, Project>
     */
    #[Computed]
    public function featuredProjects(): EloquentCollection
    {
        return Project::where('is_featured', true)->latest()->get();
    }

    /**
     * @return EloquentCollection<int, Client>
     */
    #[Computed]
    public function organizations(): EloquentCollection
    {
        return Client::ordered()->get();
    }

    /**
     * @return array<int, array{title: string, url: string, image: ?string}>
     */
    #[Computed]
    public function relatedItems(): array
    {
        return ContentLink::resolve($this->page->related_items ?? []);
    }

    /**
     * @return Collection<string, Collection<int, array<string, string>>>
     */
    #[Computed]
    public function questionGroups(): Collection
    {
        return $this->page->schema_type === PageSchemaType::FAQ
            ? collect($this->page->faq)->groupBy(fn (array $item): string => $item['group'] ?? 'שאלות נוספות')
            : collect();
    }

    public function render(): View
    {
        $settings = SiteSettings::all();

        return $this->view([
            'settings' => $settings,
            'homepage' => HomepageContent::from($settings),
            'sections' => ContentSections::from($this->page->content),
        ])->title($this->page->meta_title ?: $this->page->title)->layoutData([
            'description' => $this->page->meta_description ?: Excerpt::fromHtml($this->page->content, 160),
            'image' => $this->page->image,
            'keywords' => $this->page->tags->pluck('name')->implode(', '),
            'schema' => [
                StructuredData::page($this->page),
                StructuredData::breadcrumbs([[$this->page->title, url()->current()]]),
            ],
        ]);
    }
};
?>

<div>
    @if ($page->schema_type === PageSchemaType::ABOUT)
        <section class="product-details-page about-page" dir="rtl">
            <div class="container">
                <h1>{{ $page->title }}</h1>

                <nav aria-label="נתיב ניווט">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li>
                        <li class="breadcrumb-divider" aria-hidden="true"></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
                    </ol>
                </nav>

                <x-frontend.rich-content class="about-intro" :html="$sections['intro']" />

                @if ($sections['topics'] !== [])
                    <div class="product-topics">
                        @foreach ($sections['topics'] as $topic)
                            <div class="product-topic">
                                <x-frontend.rich-content :html="$topic" />
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        @if ($this->members->isNotEmpty())
            <section class="about-section" dir="rtl">
                <div class="container">
                    <h2>הצוות שלנו</h2>
                    <div class="team-grid">
                        @foreach ($this->members as $member)
                            <div class="team-card">
                                @if ($member->photo)
                                    <img src="{{ asset($member->photo) }}" {{ ImageSize::attributes($member->photo) }} alt="{{ $member->name }}" loading="lazy">
                                @endif
                                <h3>{{ $member->name }}</h3>
                                <p class="team-role">{{ $member->role }}</p>
                                <p>{{ $member->summary }}</p>
                                @if ($member->hasPublicProfile())
                                    <a href="{{ route('authors.show', $member) }}" aria-label="לפרופיל המלא של {{ $member->name }}" wire:navigate>לפרופיל המלא</a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if ($this->featuredProjects->isNotEmpty())
            <section class="about-section" dir="rtl">
                <div class="container">
                    <h2>פרויקטים נבחרים</h2>
                    <div class="about-projects">
                        @foreach ($this->featuredProjects as $project)
                            <a href="{{ route('projects.show_detail', $project) }}" class="about-project" wire:navigate>
                                <img src="{{ asset($project->image) }}" {{ ImageSize::attributes($project->image) }} alt="" loading="lazy">
                                <h3>{{ $project->title }}</h3>
                            </a>
                        @endforeach
                    </div>
                    <a class="button button-primary" href="{{ route('projects.all') }}" wire:navigate>לכל הפרויקטים <i class="bi bi-arrow-left-short" aria-hidden="true"></i></a>
                </div>
            </section>
        @endif

        <x-frontend.client-logos :title="$homepage['clients_title']" :clients="$this->organizations->where('type', ClientType::CLIENT)" />
        <x-frontend.client-logos title="שותפים ומותגים" :clients="$this->organizations->where('type', ClientType::PARTNER)" />

        <section class="about-cta" dir="rtl">
            <div class="container">
                <h2>רוצים שכל מבקר ישמע, יבין ויתחבר?</h2>
                <p>ספרו לנו על האתר שלכם, ונבדוק יחד מה נכון עבורו.</p>
                <a class="button button-light" href="{{ route('contact.index') }}" wire:navigate>{{ $homepage['consultation_label'] }}</a>
            </div>
        </section>
    @else
        <section class="product-details-page" dir="rtl">
            <div class="container">
                <h1>{{ $page->title }}</h1>

                <nav aria-label="נתיב ניווט">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li>
                        <li class="breadcrumb-divider" aria-hidden="true"></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
                    </ol>
                </nav>

                <div @class(['service-layout' => $this->relatedItems !== []])>
                    <div>
                        @if (filled($page->content))
                            <x-frontend.rich-content :html="$page->content" />
                        @endif

                        @if ($page->show_contact)
                            <x-frontend.contact-actions :settings="$settings ?? []" />
                        @endif
                    </div>

                    @if ($this->relatedItems !== [])
                        <aside aria-label="מוצרים ומאמרים קשורים">
                            @foreach ($this->relatedItems as $item)
                                <a href="{{ $item['url'] }}" class="related-item" wire:navigate>
                                    @if ($item['image'])
                                        <img src="{{ asset($item['image']) }}" {{ ImageSize::attributes($item['image']) }} alt="" loading="lazy">
                                    @endif
                                    <span>{{ $item['title'] }} <i class="bi bi-arrow-left-short" aria-hidden="true"></i></span>
                                </a>
                            @endforeach
                        </aside>
                    @endif
                </div>

                @if ($this->questionGroups->count() > 1)
                    <nav class="faq-topics" aria-label="נושאי השאלות">
                        <ul>
                            @foreach ($this->questionGroups->keys() as $group)
                                <li><a href="#topic-{{ $loop->iteration }}">{{ $group }}</a></li>
                            @endforeach
                        </ul>
                    </nav>
                @endif
            </div>
        </section>

        @foreach ($this->questionGroups as $group => $items)
            <x-frontend.faq id="topic-{{ $loop->iteration }}" class="faq-group" :title="$group" :items="$items->all()" :schema="false" />
        @endforeach

        @if ($page->schema_type !== PageSchemaType::FAQ)
            <x-frontend.faq title="שאלות נפוצות" :items="$page->faq ?? []" />
        @endif
    @endif
</div>
