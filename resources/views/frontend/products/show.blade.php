@extends('frontend.master')

@php
    $sections = \App\View\ContentSections::from($product->description);
    $gallery = $product->gallery ?? [];
@endphp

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

            <nav aria-label="נתיב ניווט">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products.all') }}" wire:navigate>מוצרים</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->heading }}</li>
                </ol>
            </nav>

            <div class="media-content">
                <div class="product-details-image">
                    <img src="{{ asset($product->image) }}" {{ \App\View\ImageSize::attributes($product->image) }} alt="{{ $product->heading }}" title="{{ $product->heading }}">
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
                                <img src="{{ asset($gallery[$loop->index]) }}" {{ \App\View\ImageSize::attributes($gallery[$loop->index]) }} alt="{{ $product->heading }}" loading="lazy">
                            </div>
                        @endisset
                    @endforeach

                    @foreach (array_slice($gallery, count($sections['topics'])) as $image)
                        <div class="product-topic-image">
                            <img src="{{ asset($image) }}" {{ \App\View\ImageSize::attributes($image) }} alt="{{ $product->heading }}" loading="lazy">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <x-frontend.faq :title="'שאלות נפוצות על '.$product->heading" :items="$product->faq ?? []" />
@endsection
