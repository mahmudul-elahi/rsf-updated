@extends('frontend.master')

@section('title')
    {{ $blog->meta_title ?: $blog->heading }}
@endsection

@section('meta')
    @php $desc = $blog->meta_description ?: \App\View\Excerpt::fromHtml($blog->description, 160); @endphp
    <meta name="description" content="{{ $desc }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $blog->meta_title ?: $blog->heading }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($blog->image) }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $blog->meta_title ?: $blog->heading }}">
    <meta name="twitter:description" content="{{ $desc }}">
    <meta name="twitter:image" content="{{ asset($blog->image) }}">
    <meta property="article:published_time" content="{{ $blog->created_at->toIso8601String() }}">
    <meta property="article:modified_time" content="{{ $blog->updated_at->toIso8601String() }}">
@endsection

@section('content')
    <section class="product-details-page article-page" dir="rtl">
        <div class="container">
            <h2>{{ $blog->heading }}</h2>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" wire:navigate><i class="bi bi-house-door-fill"></i></a></li>
                    <li class="breadcrumb-item"><a href="{{ route('blogs.all') }}" wire:navigate>בלוג</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $blog->heading }}</li>
                </ol>
            </nav>

            <div class="media-content">
                <div class="product-details-image">
                    <img src="{{ asset($blog->image) }}" alt="{{ $blog->heading }}" title="{{ $blog->heading }}">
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
@endsection
