@extends('frontend.master')

@section('title')
    {{ $project->meta_title ?: $project->title }}
@endsection

@section('meta')
    @php $desc = $project->meta_description ?: Str::limit(strip_tags($project->description), 160); @endphp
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


            <div class="row g-5 mt-3">
                <div class="col-md-5">
                    <div class="project-details-image">
                        <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" title="{{ $project->title }}">
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="project-details-content">
                        {!! $project->description !!}
                    </div>

                    @if ($project->client_website)
                        <a href="{{ $project->client_website }}" class="product-button mt-4" target="_blank"
                            rel="noopener noreferrer">
                            <span class="product-details">Visit Website</span>
                            <span class="product-icon">
                                <i class="bi bi-arrow-left-short"></i>
                            </span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
