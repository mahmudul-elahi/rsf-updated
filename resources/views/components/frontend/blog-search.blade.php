<?php

use App\Models\Blog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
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
            ->when(trim($this->search) !== '', function ($query): void {
                $search = trim($this->search);

                $query->where(function ($query) use ($search): void {
                    $query->where('heading', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9);
    }
};
?>

<div>
    <div class="product-heading">
        <div>
            <h1>הבלוג שלנו</h1>
            <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}" wire:navigate><i class="bi bi-house-door-fill"></i></a></li><li class="breadcrumb-item active" aria-current="page">בלוג</li></ol></nav>
        </div>
        <div class="product-search">
            <input type="search" class="form-control form-control-lg" wire:model.live.debounce.300ms="search" placeholder="חיפוש בבלוג..." autocomplete="off" aria-label="חיפוש בבלוג">
            <i class="bi bi-search" aria-hidden="true"></i>
        </div>
    </div>

    <h2 class="visually-hidden">רשימת המאמרים</h2>
    <div class="row g-4" wire:loading.class="opacity-50" wire:target="search">
        @forelse ($this->blogs as $blog)
            <div class="col-md-6 col-lg-4" wire:key="blog-{{ $blog->id }}">
                <div class="blog-card">
                    <img src="{{ asset($blog->image) }}" alt="{{ $blog->heading }}" class="blog-card-image" loading="lazy">
                    <div class="blog-card-body">
                        <div class="blog-card-meta">
                            <span class="badge-meta"><i class="bi bi-clock"></i> {{ $blog->created_at->locale('he')->diffForHumans() }}</span>
                        </div>
                        <h3 class="blog-card-title">{{ Str::limit($blog->heading, 60) }}</h3>
                        <p class="blog-card-excerpt">{{ \App\View\Excerpt::fromHtml($blog->description, 120) }}</p>
                        <a href="{{ route('blogs.show_detail', $blog) }}" class="button button-primary w-100" wire:navigate>קרא את המאמר</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted py-5">לא נמצאו פוסטים בבלוג</div>
        @endforelse
    </div>

    @if ($this->blogs->hasPages())
        <div class="d-flex justify-content-center mt-5">
            {{ $this->blogs->links('frontend.pagination.livewire-bootstrap-five') }}
        </div>
    @endif
</div>
