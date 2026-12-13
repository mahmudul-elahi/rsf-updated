@extends('frontend.master')

@php
    $sections = \App\View\ContentSections::from($page->content);
    $homepage = \App\View\HomepageContent::from($settings ?? []);
@endphp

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
    <section class="product-details-page about-page" dir="rtl">
        <div class="container">
            <h1>{{ $page->title }}</h1>

            <nav aria-label="נתיב ניווט">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
                </ol>
            </nav>

            <x-frontend.rich-content class="about-intro" :html="$sections['intro']" />

            @if ($sections['topics'] !== [])
                <div class="product-topics">
                    @foreach ($sections['topics'] as $topic)
                        <div class="product-topic">
                            <x-frontend.rich-content :html="$topic" />
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if ($members->isNotEmpty())
        <section class="about-section" dir="rtl">
            <div class="container">
                <h2>הצוות שלנו</h2>
                <div class="team-grid">
                    @foreach ($members as $member)
                        <div class="team-card">
                            @if ($member->photo)
                                <img src="{{ asset($member->photo) }}" {{ \App\View\ImageSize::attributes($member->photo) }} alt="{{ $member->name }}" loading="lazy">
                            @endif
                            <h3>{{ $member->name }}</h3>
                            <p class="team-role">{{ $member->role }}</p>
                            <p>{{ $member->summary }}</p>
                            @if ($member->hasPublicProfile())
                                <a href="{{ route('authors.show', $member) }}" aria-label="לפרופיל המלא של {{ $member->name }}" wire:navigate>לפרופיל המלא</a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($featuredProjects->isNotEmpty())
        <section class="about-section" dir="rtl">
            <div class="container">
                <h2>פרויקטים נבחרים</h2>
                <div class="about-projects">
                    @foreach ($featuredProjects as $project)
                        <a href="{{ route('projects.show_detail', $project) }}" class="about-project" wire:navigate>
                            <img src="{{ asset($project->image) }}" {{ \App\View\ImageSize::attributes($project->image) }} alt="" loading="lazy">
                            <h3>{{ $project->title }}</h3>
                        </a>
                    @endforeach
                </div>
                <a class="button button-primary" href="{{ route('projects.all') }}" wire:navigate>לכל הפרויקטים <i class="bi bi-arrow-left-short" aria-hidden="true"></i></a>
            </div>
        </section>
    @endif

    <x-frontend.client-logos :title="$homepage['clients_title']" :clients="$clients" />
    <x-frontend.client-logos title="שותפים ומותגים" :clients="$partners" />

    <section class="about-cta" dir="rtl">
        <div class="container">
            <h2>רוצים שכל מבקר ישמע, יבין ויתחבר?</h2>
            <p>ספרו לנו על האתר שלכם, ונבדוק יחד מה נכון עבורו.</p>
            <a class="button button-light" href="{{ route('contact.index') }}" wire:navigate>{{ $homepage['consultation_label'] }}</a>
        </div>
    </section>
@endsection
