<?php

use App\Models\Blog;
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
    public function blogs(): LengthAwarePaginator
    {
        return Blog::query()
            ->published()
            ->when(trim($this->search) !== '', function ($query): void {
                $search = trim($this->search);

                $query->where(function ($query) use ($search): void {
                    $query->where('heading', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withPath(route('blogs.all'))
            ->appends(array_filter(['q' => trim($this->search)]));
    }

    public function render(): View
    {
        $description = 'מאמרים ומדריכים על הדרכה קולית, אודיו גייד, נגישות ותרגום סימולטני: איך בוחרים פתרון, כמה זה עולה ומה עובד במוזיאונים ובכנסים.';

        return $this->view()->title(PageTitle::numbered('בלוג | הדרכה קולית, אודיו גייד ותרגום סימולטני', $this->getPage()))->layoutData([
            'socialTitle' => 'בלוג | '.SiteSettings::siteName(),
            'description' => PageTitle::numbered($description, $this->getPage()),
            'keywords' => 'מאמרים על הדרכה קולית, אודיו גייד, תרגום סימולטני',
            'schema' => [
                StructuredData::webPage('בלוג', $description, 'CollectionPage'),
                StructuredData::breadcrumbs([['בלוג', url()->current()]]),
            ],
        ]);
    }
};
?>

<section class="blog-section" dir="rtl">
    <div class="container">
        <div class="product-heading">
            <div>
                <h1>הבלוג שלנו</h1>
                <nav aria-label="נתיב ניווט"><ol class="breadcrumb"><li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li><li class="breadcrumb-divider" aria-hidden="true"></li><li class="breadcrumb-item active" aria-current="page">בלוג</li></ol></nav>
            </div>
            <div class="product-search">
                <input type="search" class="form-control form-control-lg" wire:model.live.debounce.300ms="search" placeholder="חיפוש בבלוג..." autocomplete="off" aria-label="חיפוש בבלוג">
                <i class="bi bi-search" aria-hidden="true"></i>
            </div>
        </div>

        <h2 class="visually-hidden">רשימת המאמרים</h2>
        <div class="row g-7" wire:loading.class="opacity-50" wire:target="search">
            @forelse ($this->blogs as $blog)
                <div class="md:col-6 lg:col-4" wire:key="blog-{{ $blog->id }}">
                    <div class="blog-card">
                        <img src="{{ asset($blog->image) }}" {{ ImageSize::attributes($blog->image) }} alt="{{ $blog->heading }}" class="blog-card-image" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                        <div class="blog-card-body">
                            <h3 class="blog-card-title">{{ $blog->heading }}</h3>
                            <p class="blog-card-excerpt">{{ Excerpt::fromHtml($blog->description, 120) }}</p>
                            <a href="{{ route('blogs.show_detail', $blog) }}" class="button button-primary w-100" aria-label="לקריאת המאמר: {{ $blog->heading }}" wire:navigate>לקריאת המאמר</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center fg-secondary py-12">לא נמצאו פוסטים בבלוג</div>
            @endforelse
        </div>

        @if ($this->blogs->hasPages())
            <div class="d-flex justify-content-center mt-12">
                {{ $this->blogs->links('frontend.pagination.livewire-bootstrap-five') }}
            </div>
        @endif
    </div>
</section>
