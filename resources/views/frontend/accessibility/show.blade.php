@extends('frontend.master')

@section('title')
    {{ $accessibility->meta_title ?: $accessibility->heading }}
@endsection

@section('meta')
    @php $desc = $accessibility->meta_description ?: Str::limit(strip_tags($accessibility->description), 160); @endphp
    <meta name="description" content="{{ $desc }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $accessibility->meta_title ?: $accessibility->heading }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($accessibility->image ?? $settings['site_logo'] ?? '') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $accessibility->meta_title ?: $accessibility->heading }}">
    <meta name="twitter:description" content="{{ $desc }}">
    <meta name="twitter:image" content="{{ asset($accessibility->image ?? $settings['site_logo'] ?? '') }}">
@endsection

@section('content')
    <section class="product-details-page" dir="rtl">
        <div class="container">
            <h2>{{ $accessibility->heading }}</h2>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" wire:navigate><i class="bi bi-house-door-fill"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('accessibility.index') }}" wire:navigate>נגישות</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $accessibility->heading }}</li>
                </ol>
            </nav>

            <div class="row g-5">
                <div class="col-md-5">
                    <div class="product-details-image">
                        <img src="{{ asset($accessibility->image) }}" alt="{{ $accessibility->heading }}"
                            title="{{ $accessibility->heading }}">
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="product-details-content">
                        {!! $accessibility->description !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
