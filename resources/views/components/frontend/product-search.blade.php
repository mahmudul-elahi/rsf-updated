<?php

use App\Enums\ProductCategory;
use App\Models\Product;
use App\Models\Setting;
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
    public function products(): LengthAwarePaginator
    {
        return Product::query()
            ->when(trim($this->search) !== '', function ($query): void {
                $search = trim($this->search);

                $query->where(function ($query) use ($search): void {
                    $query->where('heading', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderByRaw($this->categoryOrder(), array_column(ProductCategory::cases(), 'value'))
            ->latest()
            ->paginate(9);
    }

    #[Computed]
    public function intro(): string
    {
        return Setting::where('key', 'products_intro')->value('value')
            ?: 'כאן תמצאו מכשירי הדרכה, פתרונות לסמארטפון, אוזניות ורמקולים למוזיאונים, לאתרי תיירות ולמרכזי מבקרים. כל קבוצה מתאימה לאופי ביקור אחר, כדי שתוכלו להגיע מהר לפתרון הנכון לאתר שלכם.';
    }

    /**
     * Follow the order of the enum cases and put products without a group last.
     */
    private function categoryOrder(): string
    {
        $cases = collect(ProductCategory::cases())
            ->map(fn (ProductCategory $category, int $position): string => "when ? then {$position}")
            ->implode(' ');

        return "case category {$cases} else ".count(ProductCategory::cases()).' end';
    }
};
?>

<div>
    <div class="product-heading">
        <div>
            <h1>המוצרים שלנו</h1>
            <nav aria-label="נתיב ניווט"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li><li class="breadcrumb-item active" aria-current="page">מוצרים</li></ol></nav>
        </div>
        <div class="product-search">
            <input type="search" class="form-control form-control-lg" wire:model.live.debounce.300ms="search" placeholder="חיפוש לפי שם מוצר..." autocomplete="off" aria-label="חיפוש מוצרים">
            <i class="bi bi-search" aria-hidden="true"></i>
        </div>
    </div>

    <div class="products-intro">
        <p>{{ $this->intro }}</p>
        <p>לא בטוחים מה מתאים לכם? <a href="{{ route('contact.index') }}" wire:navigate>דברו איתנו לייעוץ חינם</a></p>
    </div>

    <div wire:loading.class="opacity-50" wire:target="search">
        <div class="products-results">
            @forelse ($this->products->groupBy(fn (Product $product): string => $product->category?->label() ?? 'פתרונות נוספים') as $group => $products)
                <section class="products-group" wire:key="group-{{ $products->first()->category?->value ?? 'other' }}">
                    <h2>{{ $group }}</h2>
                    @foreach ($products as $product)
                        <div class="products-item" wire:key="product-{{ $product->id }}">
                            <div class="row g-5 align-items-center">
                                <div class="col-md-7 order-2 order-md-1">
                                    <h3>{{ $product->heading }}</h3>
                                    <p>{{ $product->summary ?: \App\View\Excerpt::fromHtml($product->description, 150) }}</p>
                                    <div class="text-center text-md-start">
                                        <a href="{{ route('products.show_detail', $product) }}" class="button button-primary" aria-label="למידע נוסף על {{ $product->heading }}" wire:navigate>למידע נוסף <i class="bi bi-arrow-left-short" aria-hidden="true"></i></a>
                                    </div>
                                </div>
                                <div class="col-md-5 order-1 order-md-2">
                                    <div class="product-image mx-auto text-center">
                                        <img src="{{ asset($product->image) }}" {{ \App\View\ImageSize::attributes($product->image) }} alt="{{ $product->heading }}" loading="lazy">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </section>
            @empty
                <p class="text-center text-muted py-4">לא נמצאו מוצרים</p>
            @endforelse
        </div>

        @if ($this->products->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $this->products->links('frontend.pagination.livewire-bootstrap-five') }}
            </div>
        @endif
    </div>
</div>
