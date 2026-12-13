@extends('frontend.master')

@php
    $title = trim($author->name.($author->role ? ' – '.$author->role : ''));
    $linkGroups = collect($author->links)->groupBy('type');
@endphp

@section('title', $title)

@section('keywords', implode(', ', $author->expertiseList()) ?: ($settings['seo_keywords'] ?? ''))

@section('meta')
    @include('frontend.includes.seo', [
        'seoTitle' => $title,
        'seoDescription' => Str::limit($author->summary ?? $title, 160),
        'seoImage' => $author->photo,
        'seoType' => 'profile',
    ])
@endsection

@section('structured-data')
    @include('frontend.includes.json-ld', ['nodes' => [
        \App\View\StructuredData::profilePage($author),
        \App\View\StructuredData::breadcrumbs([[$author->name, url()->current()]]),
    ]])
@endsection

@section('content')
    <section class="product-details-page author-page" dir="rtl">
        <div class="container">
            <div class="author-header">
                @if ($author->photo)
                    <img src="{{ asset($author->photo) }}" {{ \App\View\ImageSize::attributes($author->photo) }} alt="{{ $author->name }}">
                @endif

                <div>
                    <h1>{{ $author->name }}</h1>
                    <p class="team-role">{{ $author->role }}</p>
                    <p>{{ $author->summary }}</p>

                    <ul class="author-contact">
                        @if ($author->phone)
                            <li><i class="bi bi-telephone" aria-hidden="true"></i> <x-frontend.phone-link :number="$author->phone" /></li>
                        @endif
                        @if ($author->email)
                            <li><i class="bi bi-envelope" aria-hidden="true"></i> <x-frontend.email-link :address="$author->email" /></li>
                        @endif
                        @if ($author->linkedin_url)
                            <li><i class="bi bi-linkedin" aria-hidden="true"></i> <a href="{{ $author->linkedin_url }}" target="_blank" rel="noopener noreferrer">LinkedIn</a></li>
                        @endif
                        <li><i class="bi bi-house-door" aria-hidden="true"></i> <a href="{{ route('home') }}" wire:navigate>RSF Israel</a></li>
                    </ul>
                </div>
            </div>

            <div class="product-topics">
                @if (filled($author->background))
                    <div class="product-topic">
                        <h2>רקע מקצועי</h2>
                        <x-frontend.rich-content :html="$author->background" />
                    </div>
                @endif

                @foreach (['תחומי מומחיות' => $author->expertiseList(), 'השכלה, הכשרות והסמכות' => $author->educationList()] as $heading => $items)
                    @if ($items !== [])
                        <div class="product-topic">
                            <h2>{{ $heading }}</h2>
                            <ul>
                                @foreach ($items as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach

                @foreach (\App\Enums\ProfileLinkType::cases() as $type)
                    @if ($linkGroups->has($type->value))
                        <div class="product-topic">
                            <h2>{{ $type->label() }}</h2>
                            <ul>
                                @foreach ($linkGroups[$type->value] as $link)
                                    <li><a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer">{{ $link['title'] }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                @endforeach

                @if ($blogs->isNotEmpty())
                    <div class="product-topic author-articles">
                        <h2>מאמרים באתר</h2>
                        <ul>
                            @foreach ($blogs as $blog)
                                <li><a href="{{ route('blogs.show_detail', $blog) }}" wire:navigate>{{ $blog->heading }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
