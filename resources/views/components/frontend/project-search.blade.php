<?php

use App\Models\Project;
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
            ->paginate(9);
    }
};
?>

<div>
    <div class="product-heading">
        <div>
            <h1>הפרויקטים שלנו</h1>
            <nav aria-label="נתיב ניווט"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li><li class="breadcrumb-item active" aria-current="page">פרויקט</li></ol></nav>
        </div>
        <div class="product-search">
            <input type="search" class="form-control form-control-lg" wire:model.live.debounce.300ms="search" placeholder="חיפוש לפי שם פרויקט..." autocomplete="off" aria-label="חיפוש פרויקטים">
            <i class="bi bi-search" aria-hidden="true"></i>
        </div>
    </div>

    <h2 class="visually-hidden">רשימת הפרויקטים</h2>
    <div wire:loading.class="opacity-50" wire:target="search">
        @forelse ($this->projects as $project)
            @php($isEven = $loop->even)
            <div class="products-item" dir="rtl" wire:key="project-{{ $project->id }}">
                <div class="row g-5 align-items-center">
                    <div class="col-md-7 order-2 {{ $isEven ? 'order-md-2' : 'order-md-1' }}">
                        <h3>{{ Str::limit($project->title, 25) }}</h3>
                        <p>{{ \App\View\Excerpt::fromHtml($project->description, 150, '...') }}</p>
                        <div class="text-center text-md-start">
                            <a href="{{ route('projects.show_detail', $project) }}" class="button button-primary" wire:navigate>פרטי הפרויקט <i class="bi bi-arrow-left-short" aria-hidden="true"></i></a>
                        </div>
                    </div>
                    <div class="col-md-5 order-1 {{ $isEven ? 'order-md-1' : 'order-md-2' }}">
                        <div class="product-image mx-auto text-center">
                            <img src="{{ asset($project->image) }}" {{ \App\View\ImageSize::attributes($project->image) }} alt="{{ $project->title }}" title="{{ $project->title }}" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center text-muted py-4">לא נמצאו פרויקטים.</div>
        @endforelse

        @if ($this->projects->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $this->projects->links('frontend.pagination.livewire-bootstrap-five') }}
            </div>
        @endif
    </div>
</div>
