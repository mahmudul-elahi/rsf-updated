@extends('frontend.master')

@section('meta')
    @php $desc = strip_tags($settings['site_description'] ?? ''); @endphp
    <meta name="description" content="{{ $desc }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $settings['site_name'] ?? 'RSF' }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($settings['site_logo'] ?? '') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $settings['site_name'] ?? 'RSF' }}">
    <meta name="twitter:description" content="{{ $desc }}">
    <meta name="twitter:image" content="{{ asset($settings['site_logo'] ?? '') }}">
@endsection

@section('content')
    <section class="hero" dir="rtl">
        <div class="bg">
            <div class="hero-overlay"></div>
            <div class="container d-flex align-items-center h-100 position-relative">
                <div class="row w-100">
                    <div class="col-lg-6 col-md-8 col-12 ms-auto">
                        <h1>{{ $settings['site_name'] ?? 'RSF ISRAEL AV LTD' }}</h1>
                        <p>החברה מתמחה במתן פתרונות טכנולוגיים ושירותי תוכן להעשרת חווית הביקור במוזיאונים, באתרי תיירות ובמרכזי מבקרים ברחבי העולם.</p>
                        <div class="hero-actions">
                            <a class="button button-primary hero-btn-primary" href="{{ route('products.all') }}" wire:navigate>צפייה במוצרים</a>
                            <a class="hero-btn-secondary" href="{{ route('contact.index') }}" wire:navigate>צור קשר</a>
                        </div>
                        <div class="hero-stats">
                            <div class="hero-stat">
                                <span class="hero-stat-number">25</span>
                                <span class="hero-stat-label">שנות ניסיון</span>
                            </div>
                            <div class="hero-stat-divider"></div>
                            <div class="hero-stat">
                                <span class="hero-stat-number">מיליוני</span>
                                <span class="hero-stat-label">מבקרים</span>
                            </div>
                            <div class="hero-stat-divider"></div>
                            <div class="hero-stat">
                                <span class="hero-stat-number">אלפי</span>
                                <span class="hero-stat-label">שעות תוכן</span>
                            </div>
                            <div class="hero-stat-divider"></div>
                            <div class="hero-stat">
                                <span class="hero-stat-number">20+</span>
                                <span class="hero-stat-label">שפות</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="nav-iteam-list mb-0" dir="rtl">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="item item-1">
                        <a href="{{ route('accessibility.index') }}" class="full-href" wire:navigate>
                            <div class="d-flex align-items-center justify-content-between w-100">
                                <h4>נגישות לאנשים עם <br>מוגבלות</h4>

                                <div class="button-rounded button-rounded-primary">
                                    <i class="bi bi-arrow-left-short"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex flex-column justify-content-between h-100 w-100">
                        <div class="item item-2">
                            <a href="{{ route('products.all') }}" class="full-href" wire:navigate>
                                <div class="d-flex align-items-end justify-content-between w-100">
                                    <h4>מוצרים</h4>

                                    <div class="button-rounded button-rounded-sm button-rounded-primary">
                                        <i class="bi bi-arrow-left-short"></i>
                                    </div>
                                </div>
                            </a>
                        </div>


                        <div class="item item-3">
                            <a href="{{ isset($rentalPage) && $rentalPage ? route('pages.show_detail', $rentalPage) : '#' }}" class="full-href" @if (isset($rentalPage) && $rentalPage) wire:navigate @endif>
                                <div class="d-flex align-items-end justify-content-between w-100">
                                    <h4>השכרת מערכות</h4>

                                    <div class="button-rounded button-rounded-sm button-rounded-primary">
                                        <i class="bi bi-arrow-left-short"></i>
                                    </div>
                                </div>
                            </a>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="products" dir="rtl">
        <div class="container">
            <div class="product-heading">
                <h2>מוצרים</h2>
                <a class="view-all-button" href="{{ route('products.all') }}" wire:navigate>צפה בהכל</a>
            </div>


            @forelse ($products as $product)
                <div class="products-item">
                    <div class="row g-5 align-items-center">
                        <div class="col-md-6 order-2 order-md-1">
                            <h2>{{ Str::limit($product->heading, 18, '') }}</h2>
                            <p>
                                {{ Str::limit(strip_tags($product->description), 150) }}
                            </p>

                            <div class="text-center text-md-start">
                                <a href="{{ route('products.show_detail', $product) }}" class="product-button" wire:navigate>
                                    <div class="product-details">פרטי מוצר</div>
                                    <div class="product-icon">
                                        <i class="bi bi-arrow-left-short"></i>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <div class="col-md-6 order-1 order-md-2">
                            <div class="product-image">
                                <img src="{{ asset($product->image) }}" alt="{{ $product->heading }}"
                                    title="{{ $product->heading }}">
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">לא נמצאו מוצרים זמינים.</p>
            @endforelse





        </div>
    </section>
@endsection
