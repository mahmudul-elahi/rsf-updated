@extends('frontend.master')

@section('title')
    {{ $accessibility->meta_title ?: $accessibility->heading }}
@endsection

@section('keywords', $accessibility->tags->pluck('name')->implode(', ') ?: ($settings['seo_keywords'] ?? ''))

@section('meta')
    @include('frontend.includes.seo', [
        'seoTitle' => $accessibility->meta_title ?: $accessibility->heading,
        'seoDescription' => $accessibility->meta_description ?: \App\View\Excerpt::fromHtml($accessibility->description, 160),
        'seoImage' => $accessibility->image,
        'seoType' => 'website',
    ])
@endsection

@section('structured-data')
    @include('frontend.includes.json-ld', ['nodes' => [
        \App\View\StructuredData::webPage($accessibility->heading, $accessibility->meta_description ?: \App\View\Excerpt::fromHtml($accessibility->description, 160), extra: ['primaryImageOfPage' => asset($accessibility->image)]),
        \App\View\StructuredData::breadcrumbs([['נגישות', route('accessibility.index')], [$accessibility->heading, url()->current()]]),
    ]])
@endsection

@section('content')
    <section class="product-details-page article-page" dir="rtl">
        <div class="container">
            <h1>{{ $accessibility->heading }}</h1>

            <nav aria-label="נתיב ניווט">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('accessibility.index') }}" wire:navigate>נגישות</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $accessibility->heading }}</li>
                </ol>
            </nav>

            <div class="article-content">
                <div class="product-details-image">
                    <img src="{{ asset($accessibility->image) }}" {{ \App\View\ImageSize::attributes($accessibility->image) }} alt="{{ $accessibility->heading }}" title="{{ $accessibility->heading }}">
                </div>

                <x-frontend.rich-content class="product-details-content" :html="$accessibility->description" />
            </div>
        </div>
    </section>
@endsection
