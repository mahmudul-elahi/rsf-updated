@extends('frontend.master')

@php
    $questionGroups = $page->schema_type === \App\Enums\PageSchemaType::FAQ
        ? collect($page->faq)->groupBy(fn (array $item): string => $item['group'] ?? 'שאלות נוספות')
        : collect();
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
    <section class="product-details-page" dir="rtl">
        <div class="container">
            <h1>{{ $page->title }}</h1>

            <nav aria-label="נתיב ניווט">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $page->title }}</li>
                </ol>
            </nav>

            <div @class(['service-layout' => $relatedItems !== []])>
                <div>
                    @if (filled($page->content))
                        <x-frontend.rich-content :html="$page->content" />
                    @endif

                    @if ($page->show_contact)
                        <x-frontend.contact-actions :settings="$settings ?? []" />
                    @endif
                </div>

                @if ($relatedItems !== [])
                    <aside aria-label="מוצרים ומאמרים קשורים">
                        @foreach ($relatedItems as $item)
                            <a href="{{ $item['url'] }}" class="related-item" wire:navigate>
                                @if ($item['image'])
                                    <img src="{{ asset($item['image']) }}" {{ \App\View\ImageSize::attributes($item['image']) }} alt="" loading="lazy">
                                @endif
                                <span>{{ $item['title'] }} <i class="bi bi-arrow-left-short" aria-hidden="true"></i></span>
                            </a>
                        @endforeach
                    </aside>
                @endif
            </div>

            @if ($questionGroups->count() > 1)
                <nav class="faq-topics" aria-label="נושאי השאלות">
                    <ul>
                        @foreach ($questionGroups->keys() as $group)
                            <li><a href="#topic-{{ $loop->iteration }}">{{ $group }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif
        </div>
    </section>

    @foreach ($questionGroups as $group => $items)
        <x-frontend.faq id="topic-{{ $loop->iteration }}" class="faq-group" :title="$group" :items="$items->all()" :schema="false" />
    @endforeach
@endsection
