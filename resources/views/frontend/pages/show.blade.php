@extends('frontend.master')

@section('title')
    {{ $page->meta_title ?: $page->title }}
@endsection

@section('keywords', $page->tags->pluck('name')->implode(', ') ?: ($settings['seo_keywords'] ?? ''))

@section('meta')
    @include('frontend.includes.seo', [
        'seoTitle' => $page->meta_title ?: $page->title,
        'seoDescription' => $page->meta_description ?: \App\View\Excerpt::fromHtml($page->content, 160),
        'seoImage' => $page->image,
    ])
@endsection

@section('structured-data')
    @include('frontend.includes.json-ld', ['nodes' => [
        \App\View\StructuredData::page($page),
        \App\View\StructuredData::breadcrumbs([[$page->title, url()->current()]]),
    ]])
@endsection

@section('content')
    <section class="product-details-page" dir="rtl">
        <div class="container">
            <h1>{{ $page->title }}</h1>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" wire:navigate><i class="bi bi-house-door-fill"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
                </ol>
            </nav>

            <x-frontend.rich-content :html="$page->content" />
        </div>
    </section>
@endsection
