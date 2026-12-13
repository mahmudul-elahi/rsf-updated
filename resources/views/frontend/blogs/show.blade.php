@extends('frontend.master')

@section('title')
    {{ $blog->meta_title ?: $blog->heading }}
@endsection

@section('keywords', $blog->tags->pluck('name')->implode(', ') ?: ($settings['seo_keywords'] ?? ''))

@section('meta')
    @include('frontend.includes.seo', [
        'seoTitle' => $blog->meta_title ?: $blog->heading,
        'seoDescription' => $blog->meta_description ?: \App\View\Excerpt::fromHtml($blog->description, 160),
        'seoImage' => $blog->image,
        'seoType' => 'article',
    ])
    <meta property="article:published_time" content="{{ $blog->created_at->toIso8601String() }}">
    <meta property="article:modified_time" content="{{ $blog->updated_at->toIso8601String() }}">
@endsection

@section('structured-data')
    @include('frontend.includes.json-ld', ['nodes' => [
        \App\View\StructuredData::blogPosting($blog),
        \App\View\StructuredData::breadcrumbs([['בלוג', route('blogs.all')], [$blog->heading, url()->current()]]),
    ]])
@endsection

@section('content')
    <section class="product-details-page article-page" dir="rtl">
        <div class="container">
            <h1>{{ $blog->heading }}</h1>

            <nav aria-label="נתיב ניווט">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blogs.all') }}" wire:navigate>בלוג</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $blog->heading }}</li>
                </ol>
            </nav>

            @if ($author = $blog->publicAuthor())
                <p class="article-author">מאת <a href="{{ route('authors.show', $author) }}" rel="author" wire:navigate>{{ $author->name }}</a></p>
            @endif

            <div class="article-content">
                <div class="product-details-image">
                    <img src="{{ asset($blog->image) }}" {{ \App\View\ImageSize::attributes($blog->image) }} alt="{{ $blog->heading }}" title="{{ $blog->heading }}">
                </div>

                <x-frontend.rich-content class="blog-details-content" :html="$blog->description" />

                @if ($blog->client_website)
                    <a href="{{ $blog->client_website }}" class="button button-primary mt-4" target="_blank"
                        rel="noopener noreferrer">
                        מעבר לאתר
                        <i class="bi bi-arrow-left-short" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <x-frontend.faq title="שאלות נוספות בנושא" :items="$blog->faq ?? []" />
@endsection
