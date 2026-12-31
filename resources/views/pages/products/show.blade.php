<?php

use App\Models\Blog;
use App\Models\Product;
use App\View\ContentSections;
use App\View\Excerpt;
use App\View\ImageSize;
use App\View\StructuredData;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public Product $product;

    /**
     * Other products for visitors still comparing: those in the same category first, then the newest.
     *
     * @return Collection<int, Product>
     */
    #[Computed]
    public function otherProducts(): Collection
    {
        return Product::query()
            ->whereKeyNot($this->product->getKey())
            ->when($this->product->product_category_id, fn ($query, int $categoryId) => $query->orderByRaw('product_category_id = ? desc', [$categoryId]))
            ->latest()
            ->take(3)
            ->get();
    }

    /**
     * Articles that suggest this product.
     *
     * @return Collection<int, Blog>
     */
    #[Computed]
    public function articles(): Collection
    {
        return Blog::query()
            ->published()
            ->whereJsonContains('related_items', 'product:'.$this->product->getKey())
            ->latest('published_at')
            ->take(3)
            ->get();
    }

    public function render(): View
    {
        $title = $this->product->meta_title ?: $this->product->heading;
        $description = $this->product->meta_description ?: Excerpt::fromHtml($this->product->description, 160);

        return $this->view([
            'sections' => ContentSections::from($this->product->description),
            'gallery' => $this->product->gallery ?? [],
        ])->title($title)->layoutData([
            'description' => $description,
            'image' => $this->product->image,
            'type' => 'product',
            'keywords' => $this->product->tags->pluck('name')->implode(', '),
            'schema' => [
                StructuredData::product($this->product),
                StructuredData::breadcrumbs([['מוצרים', route('products.all')], [$this->product->heading, url()->current()]]),
            ],
        ]);
    }
};
?>

<div>
    <section class="product-details-page" dir="rtl">
        <div class="container">
            <h1>{{ $product->heading }}</h1>

            <nav aria-label="נתיב ניווט">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li>
                    <li class="breadcrumb-divider" aria-hidden="true"></li>
                    <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('products.all') }}" wire:navigate>מוצרים</a></li>
                    <li class="breadcrumb-divider" aria-hidden="true"></li>
                    @if ($product->category)
                        <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('products.all') }}#category-{{ $product->category->id }}">{{ $product->category->name }}</a></li>
                        <li class="breadcrumb-divider" aria-hidden="true"></li>
                    @endif
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->heading }}</li>
                </ol>
            </nav>

            <div class="media-content">
                <div class="product-details-image">
                    <img fetchpriority="high" src="{{ asset($product->image) }}" {{ ImageSize::attributes($product->image) }} alt="{{ $product->heading }}" title="{{ $product->heading }}">
                </div>

                <x-frontend.rich-content class="product-details-content" :html="$sections['intro']" />
            </div>

            @if ($sections['topics'] !== [] || $gallery !== [])
                <div class="product-topics">
                    @foreach ($sections['topics'] as $topic)
                        <div class="product-topic">
                            <x-frontend.rich-content :html="$topic" />
                        </div>

                        @isset($gallery[$loop->index])
                            <div class="product-topic-image">
                                <img src="{{ asset($gallery[$loop->index]) }}" {{ ImageSize::attributes($gallery[$loop->index]) }} alt="{{ $product->heading }}" loading="lazy">
                            </div>
                        @endisset
                    @endforeach

                    @foreach (array_slice($gallery, count($sections['topics'])) as $image)
                        <div class="product-topic-image">
                            <img src="{{ asset($image) }}" {{ ImageSize::attributes($image) }} alt="{{ $product->heading }}" loading="lazy">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <x-frontend.faq :title="'שאלות נפוצות על '.$product->heading" :items="$product->faq ?? []" />

    @if ($this->otherProducts->isNotEmpty())
        <section class="products products-home" dir="rtl">
            <div class="container">
                <div class="product-heading">
                    <h2>מוצרים נוספים</h2>
                    <a class="button button-outline-primary" href="{{ route('products.all') }}" wire:navigate>לכל המוצרים</a>
                </div>

                <div class="row g-7">
                    @foreach ($this->otherProducts as $otherProduct)
                        <div class="md:col-4">
                            <x-frontend.content-card :image="$otherProduct->image" :title="$otherProduct->heading" :url="route('products.show_detail', $otherProduct)"
                                :text="$otherProduct->summary ?: Excerpt::fromHtml($otherProduct->description, 110)" />
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-frontend.content-cards title="מאמרים בנושא" :more-url="route('blogs.all')" more-label="לכל המאמרים"
        :items="$this->articles->map(fn (Blog $article): array => [
            'title' => $article->heading,
            'url' => route('blogs.show_detail', $article),
            'image' => $article->image,
            'text' => $article->meta_description ?: Excerpt::fromHtml($article->description, 110),
        ])->all()" />
</div>
