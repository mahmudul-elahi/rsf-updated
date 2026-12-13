@extends('frontend.master')

@section('title')
    {{ $product->meta_title ?: $product->heading }}
@endsection

@section('keywords', $product->tags->pluck('name')->implode(', ') ?: ($settings['seo_keywords'] ?? ''))

@section('meta')
    @include('frontend.includes.seo', [
        'seoTitle' => $product->meta_title ?: $product->heading,
        'seoDescription' => $product->meta_description ?: \App\View\Excerpt::fromHtml($product->description, 160),
        'seoImage' => $product->image,
        'seoType' => 'product',
    ])
@endsection

@section('structured-data')
    @include('frontend.includes.json-ld', ['nodes' => [
        \App\View\StructuredData::product($product),
        \App\View\StructuredData::breadcrumbs([['מוצרים', route('products.all')], [$product->heading, url()->current()]]),
    ]])
@endsection

@section('content')
    <section class="product-details-page" dir="rtl">
        <div class="container">
            <h1>{{ $product->heading }}</h1>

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
