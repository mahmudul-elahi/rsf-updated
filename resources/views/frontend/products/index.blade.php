@extends('frontend.master')

@section('title', 'מוצרים')

@section('meta')
    <meta name="description" content="גלו את מגוון המוצרים שלנו לשמע, תרגום ומולטימדיה עבור מוזיאונים, אתרי תיירות וכנסים.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="מוצרים | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta property="og:description" content="גלו את מגוון המוצרים שלנו לשמע, תרגום ומולטימדיה עבור מוזיאונים, אתרי תיירות וכנסים.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($settings['site_logo'] ?? '') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="מוצרים | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta name="twitter:description" content="גלו את מגוון המוצרים שלנו לשמע, תרגום ומולטימדיה עבור מוזיאונים, אתרי תיירות וכנסים.">
    <meta name="twitter:image" content="{{ asset($settings['site_logo'] ?? '') }}">
@endsection

@section('content')
    <section class="products" dir="rtl">
        <div class="container">
            <div class="product-heading">
                <div>
                    <h2>המוצרים שלנו</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('home') }}" wire:navigate><i class="bi bi-house-door-fill"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">מוצרים</li>
                        </ol>
                    </nav>
                </div>

                <div class="product-search">
                    <input type="text" class="form-control form-control-lg" id="live-search"
                        placeholder="חיפוש לפי שם מוצר..." autocomplete="off" />
                    <i class="bi bi-search"></i>
                </div>
            </div>

            <div id="search-results"></div>

            <div id="static-results">
            @forelse ($products as $product)
                @php
                    $isEven = $loop->even;
                @endphp
                <div class="products-item">
                    <div class="row g-5 align-items-center">
                        <div class="col-md-6 order-2 {{ $isEven ? 'order-md-2' : 'order-md-1' }}">
                            <h2>{{ Str::limit($product->heading, 18, '') }}</h2>
                            <p>{{ Str::limit(strip_tags($product->description), 150) }}</p>

                            <div class="text-center text-md-start">
                                <a href="{{ route('products.show_detail', $product) }}" class="product-button" wire:navigate>
                                    <div class="product-details">פרטי מוצר</div>
                                    <div class="product-icon">
                                        <i class="bi bi-arrow-left-short"></i>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6 order-1 {{ $isEven ? 'order-md-1' : 'order-md-2' }}">
                            <div class="product-image mx-auto text-center">
                                <img src="{{ asset($product->image) }}" alt="{{ $product->heading }}"
                                    title="{{ $product->heading }}">
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">לא נמצאו מוצרים</p>
            @endforelse
            </div>


        </div>
    </section>

@endsection

@section('script')
<script>
(function () {
    const input    = document.getElementById('live-search');
    const results  = document.getElementById('search-results');
    const staticEl = document.getElementById('static-results');
    const endpoint = '{{ route('products.search') }}';
    let timer;

    function renderItem(p, index) {
        const isEven = index % 2 === 0;
        return `<div class="products-item">
            <div class="row g-5 align-items-center">
                <div class="col-md-6 order-2 ${isEven ? 'order-md-2' : 'order-md-1'}">
                    <h2>${p.heading}</h2>
                    <p>${p.description}</p>
                    <div class="text-center text-md-start">
                        <a href="${p.url}" class="product-button" wire:navigate>
                            <div class="product-details">פרטי מוצר</div>
                            <div class="product-icon"><i class="bi bi-arrow-left-short"></i></div>
                        </a>
                    </div>
                </div>
                <div class="col-md-6 order-1 ${isEven ? 'order-md-1' : 'order-md-2'}">
                    <div class="product-image mx-auto text-center">
                        <img src="${p.image}" alt="${p.heading}">
                    </div>
                </div>
            </div>
        </div>`;
    }

    input.addEventListener('input', function () {
        clearTimeout(timer);
        const q = this.value.trim();

        if (!q) {
            results.innerHTML = '';
            staticEl.style.display = '';
            return;
        }

        timer = setTimeout(function () {
            fetch(`${endpoint}?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    staticEl.style.display = 'none';
                    if (data.length === 0) {
                        results.innerHTML = '<p class="text-center text-muted py-4">לא נמצאו מוצרים</p>';
                    } else {
                        results.innerHTML = data.map((p, i) => renderItem(p, i)).join('');
                    }
                });
        }, 300);
    });
})();
</script>
@endsection
