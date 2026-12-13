@extends('frontend.master')

@php
    $description = 'מאמרים, טיפים ועדכונים בתחום פתרונות שמע, תרגום ומולטימדיה לאירועים ומוזיאונים.';
@endphp

@section('title', 'בלוג')

@section('keywords', 'מאמרים על הדרכה קולית, אודיו גייד, תרגום סימולטני')

@section('meta')
    @include('frontend.includes.seo', [
        'seoTitle' => 'בלוג | '.($settings['site_name'] ?? 'RSF'),
        'seoDescription' => $description,
    ])
@endsection

@section('structured-data')
    @include('frontend.includes.json-ld', ['nodes' => [
        \App\View\StructuredData::webPage('בלוג', $description, 'CollectionPage'),
        \App\View\StructuredData::breadcrumbs([['בלוג', url()->current()]]),
    ]])
@endsection

@section('style')
    <style>
        .blog-section {
            padding: 60px 0;
            background: var(--BG);
        }

        .blog-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 12px 0 rgba(32, 95, 164, 0.07);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
            transition: box-shadow 0.2s;
        }

        .blog-card:hover {
            box-shadow: 0 6px 28px 0 rgba(32, 95, 164, 0.14);
        }

        .blog-card-image {
            width: 100%;
            aspect-ratio: 16/9;
            object-fit: cover;
        }

        .blog-card-body {
            padding: 20px 20px 24px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .blog-card-meta {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .blog-card-meta .badge-meta {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            color: var(--heading-color);
            background: var(--BG);
            border: 1px solid var(--Stroke);
            border-radius: 20px;
            padding: 3px 10px;
        }

        .blog-card-title {
            font-size: var(--fs-card-title);
            font-weight: 700;
            color: var(--heading-color);
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .blog-card-excerpt {
            font-size: var(--fs-small);
            color: var(--heading-color-2);
            margin-bottom: 20px;
            flex: 1;
            line-height: 1.6;
        }
    </style>
@endsection

@section('content')
    <section class="blog-section" dir="rtl">
        <div class="container">
            <livewire:frontend.blog-search />
        </div>
    </section>
@endsection
