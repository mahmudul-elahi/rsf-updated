<?php

use App\Models\Product;
use App\View\ContentSections;
use App\View\Excerpt;
use App\View\ImageSize;
use App\View\StructuredData;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

new class extends Component
{
    #[Locked]
    public Product $product;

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
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->heading }}</li>
                </ol>
            </nav>

            <div class="media-content">
                <div class="product-details-image">
                    <img src="{{ asset($product->image) }}" {{ ImageSize::attributes($product->image) }} alt="{{ $product->heading }}" title="{{ $product->heading }}">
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
</div>
