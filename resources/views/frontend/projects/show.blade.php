@extends('frontend.master')

@section('title')
    {{ $project->meta_title ?: $project->title }}
@endsection

@section('keywords', $project->tags->pluck('name')->implode(', ') ?: ($settings['seo_keywords'] ?? ''))

@section('meta')
    @include('frontend.includes.seo', [
        'seoTitle' => $project->meta_title ?: $project->title,
        'seoDescription' => $project->meta_description ?: \App\View\Excerpt::fromHtml($project->description, 160),
        'seoImage' => $project->image,
        'seoType' => 'website',
    ])
@endsection

@section('structured-data')
    @include('frontend.includes.json-ld', ['nodes' => [
        \App\View\StructuredData::project($project),
        \App\View\StructuredData::breadcrumbs([['פרויקטים', route('projects.all')], [$project->title, url()->current()]]),
    ]])
@endsection

@section('content')
    <section class="product-details-page" dir="rtl">
        <div class="container">
            <h1>{{ $project->title }}</h1>

            <nav aria-label="נתיב ניווט" dir="rtl">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('projects.all') }}" wire:navigate>פרויקטים</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $project->title }}
                    </li>
                </ol>
            </nav>


            <div class="media-content">
                <div class="project-details-image">
                    <img src="{{ asset($project->image) }}" {{ \App\View\ImageSize::attributes($project->image) }} alt="{{ $project->title }}" title="{{ $project->title }}">
                </div>

                <x-frontend.rich-content class="project-details-content" :html="$project->description" />

                @if ($project->client_website)
                    <a href="{{ $project->client_website }}" class="button button-primary mt-4" target="_blank"
                        rel="noopener noreferrer">
                        מעבר לאתר
                        <i class="bi bi-arrow-left-short" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
    </section>
@endsection
