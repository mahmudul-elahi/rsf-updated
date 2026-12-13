@extends('frontend.master')

@section('title')
    {{ $product->meta_title ?: $product->heading }}
@endsection

@section('meta')
    @php $desc = $product->meta_description ?: \App\View\Excerpt::fromHtml($product->description, 160); @endphp
    <meta name="description" content="{{ $desc }}">
    <meta property="og:type" content="product">
    <meta property="og:title" content="{{ $product->meta_title ?: $product->heading }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($product->image) }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $product->meta_title ?: $product->heading }}">
    <meta name="twitter:description" content="{{ $desc }}">
    <meta name="twitter:image" content="{{ asset($product->image) }}">
@endsection

@section('content')
    <section class="product-details-page" dir="rtl">
        <div class="container">
            <h2>{{ $product->heading }}</h2>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" wire:navigate><i class="bi bi-house-door-fill"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products.all') }}" wire:navigate>מוצרים</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->heading }}</li>
                </ol>
            </nav>


            <div class="media-content">
                <div class="product-details-image">
                    <img src="{{ asset($product->image) }}" alt="{{ $product->heading }}" title="{{ $product->heading }}">
                </div>

                <x-frontend.rich-content class="product-details-content" :html="$product->description" />
            </div>
        </div>
    </section>
@endsection
