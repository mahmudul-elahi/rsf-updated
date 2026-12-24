@props([
    'title',
    'items' => [],
    'moreUrl' => null,
    'moreLabel' => null,
])

@if ($items !== [])
    <section class="products products-home" dir="rtl">
        <div class="container">
            <div class="product-heading">
                <h2>{{ $title }}</h2>
                @if ($moreUrl)
                    <a class="button button-outline-primary" href="{{ $moreUrl }}" wire:navigate>{{ $moreLabel }}</a>
                @endif
            </div>

            <div class="row g-7">
                @foreach ($items as $item)
                    <div class="md:col-4">
                        <x-frontend.content-card :image="$item['image']" :title="$item['title']" :url="$item['url']" :text="$item['text']" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
