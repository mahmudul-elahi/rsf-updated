<?php

use App\Models\Project;
use App\View\Excerpt;
use App\View\ImageSize;
use App\View\PageTitle;
use App\View\SiteSettings;
use App\View\StructuredData;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function projects(): LengthAwarePaginator
    {
        return Project::query()
            ->when(trim($this->search) !== '', function ($query): void {
                $search = trim($this->search);

                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withPath(route('projects.all'))
            ->appends(array_filter(['q' => trim($this->search)]));
    }

    #[Computed]
    public function intro(): string
    {
        return (SiteSettings::all()['projects_intro'] ?? null)
            ?: 'כאן תמצאו פרויקטים שביצענו עבור מוזיאונים, אתרי תיירות, מרכזי מבקרים וכנסים: מערכות הדרכה קולית, תרגום סימולטני ופתרונות מולטימדיה שפועלים בשטח. לחצו על פרויקט כדי לקרוא עליו עוד ולראות איך הפתרון עובד באתר אמיתי.';
    }

    public function render(): View
    {
        $description = 'פרויקטים של מדריך קולי, סיור מולטימדיה והנגשה שביצענו במוזיאונים, באתרי תיירות ובמרכזי מבקרים בישראל, ממצדה וראש הנקרה ועד נמל קיסריה.';

        return $this->view()->title(PageTitle::numbered('הפרויקטים שלנו | מדריך קולי במוזיאונים ובאתרי תיירות', $this->getPage()))->layoutData([
            'socialTitle' => 'הפרויקטים שלנו | '.SiteSettings::siteName(),
            'description' => PageTitle::numbered($description, $this->getPage()),
            'keywords' => 'פרויקטים של הדרכה קולית, מדריך קולי למוזיאונים, סיור קולי',
            'schema' => [
                StructuredData::webPage('פרויקטים', $description, 'CollectionPage'),
                StructuredData::breadcrumbs([['פרויקטים', url()->current()]]),
            ],
        ]);
    }
};
?>

<section class="products projects" dir="rtl">
    <div class="container">
        <div class="product-heading">
            <div>
                <h1>הפרויקטים שלנו</h1>
                <nav aria-label="נתיב ניווט"><ol class="breadcrumb"><li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li><li class="breadcrumb-divider" aria-hidden="true"></li><li class="breadcrumb-item active" aria-current="page">פרויקטים</li></ol></nav>
            </div>
            <div class="product-search">
                <input type="search" class="form-control form-control-lg" wire:model.live.debounce.300ms="search" placeholder="חיפוש לפי שם פרויקט..." autocomplete="off" aria-label="חיפוש פרויקטים">
                <i class="bi bi-search" aria-hidden="true"></i>
            </div>
        </div>

        <div class="products-intro">
            <p>{{ $this->intro }}</p>
            <p>רוצים פרויקט כזה אצלכם? <a href="{{ route('contact.index') }}" wire:navigate>דברו איתנו לייעוץ חינם</a></p>
        </div>

        <div wire:loading.class="opacity-50" wire:target="search">
            @if ($this->projects->isNotEmpty())
                <ul class="list-unstyled m-0">
                    @foreach ($this->projects as $project)
                        @php($isEven = $loop->even)
                        <li class="products-item" wire:key="project-{{ $project->id }}">
                            <div class="row g-12 align-items-center">
                                <div class="md:col-7 order-2 {{ $isEven ? 'md:order-2' : 'md:order-1' }}">
                                    <h2>{{ $project->title }}</h2>
                                    <p>{{ Excerpt::fromHtml($project->description, 150, '...') }}</p>
                                    <div class="text-center md:text-start">
                                        <a href="{{ route('projects.show_detail', $project) }}" class="button button-primary" aria-label="פרטי הפרויקט: {{ $project->title }}" wire:navigate>פרטי הפרויקט <i class="bi bi-arrow-left-short" aria-hidden="true"></i></a>
                                    </div>
                                </div>
                                <div class="md:col-5 order-1 {{ $isEven ? 'md:order-1' : 'md:order-2' }}">
                                    <div class="product-image mx-auto text-center">
                                        <img src="{{ asset($project->image) }}" {{ ImageSize::attributes($project->image) }} alt="{{ $project->title }}" title="{{ $project->title }}" loading="lazy">
                                    </div>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="text-center fg-secondary py-7">לא נמצאו פרויקטים.</div>
            @endif

            @if ($this->projects->hasPages())
                <div class="d-flex justify-content-center mt-12">
                    {{ $this->projects->links('frontend.pagination.livewire-bootstrap-five') }}
                </div>
            @endif
        </div>
    </div>
</section>
