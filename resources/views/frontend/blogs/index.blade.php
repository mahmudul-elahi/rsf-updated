@extends('frontend.master')

@section('title', 'בלוג')

@section('meta')
    <meta name="description" content="מאמרים, טיפים ועדכונים בתחום פתרונות שמע, תרגום ומולטימדיה לאירועים ומוזיאונים.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="בלוג | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta property="og:description" content="מאמרים, טיפים ועדכונים בתחום פתרונות שמע, תרגום ומולטימדיה לאירועים ומוזיאונים.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($settings['site_logo'] ?? '') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="בלוג | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta name="twitter:description" content="מאמרים, טיפים ועדכונים בתחום פתרונות שמע, תרגום ומולטימדיה לאירועים ומוזיאונים.">
    <meta name="twitter:image" content="{{ asset($settings['site_logo'] ?? '') }}">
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
            font-size: 0.78rem;
            color: var(--heading-color);
            background: var(--BG);
            border: 1px solid var(--Stroke);
            border-radius: 20px;
            padding: 3px 10px;
        }

        .blog-card-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--heading-color);
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .blog-card-excerpt {
            font-size: 0.9rem;
            color: var(--heading-color-2);
            margin-bottom: 20px;
            flex: 1;
            line-height: 1.6;
        }

        .blog-read-btn {
            display: block;
            width: 100%;
            text-align: center;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            text-decoration: none;
            background: var(--button-primary);
            color: #fff;
            transition: box-shadow 0.2s, opacity 0.2s;
        }

        .blog-read-btn:hover {
            box-shadow: 0px 25px 50px -12px #3c83f640;
            opacity: 0.92;
            color: #fff;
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
