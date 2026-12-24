@props(['image', 'title', 'text', 'url'])

<div class="product-card">
    @if ($image)
        <div class="product-card-image">
            <img src="{{ asset($image) }}" {{ \App\View\ImageSize::attributes($image) }} alt="{{ $title }}" loading="lazy">
        </div>
    @endif
    <h3>{{ $title }}</h3>
    <p>{{ $text }}</p>
    <a href="{{ $url }}" class="button button-outline-primary" aria-label="למידע נוסף על {{ $title }}" wire:navigate>למידע נוסף <i class="bi bi-arrow-left-short" aria-hidden="true"></i></a>
</div>
