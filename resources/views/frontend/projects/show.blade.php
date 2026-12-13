@extends('frontend.master')

@section('title')
    {{ $project->meta_title ?: $project->title }}
@endsection

@section('meta')
    @php $desc = $project->meta_description ?: \App\View\Excerpt::fromHtml($project->description, 160); @endphp
    <meta name="description" content="{{ $desc }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $project->meta_title ?: $project->title }}">
    <meta property="og:description" content="{{ $desc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($project->image) }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $project->meta_title ?: $project->title }}">
    <meta name="twitter:description" content="{{ $desc }}">
    <meta name="twitter:image" content="{{ asset($project->image) }}">
@endsection

@section('content')
    <section class="product-details-page" dir="rtl">
        <div class="container">
            <h2>{{ $project->title }}</h2>

            <nav aria-label="breadcrumb" dir="rtl">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}" wire:navigate><i class="bi bi-house-door-fill"></i></a>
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
                    <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" title="{{ $project->title }}">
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
