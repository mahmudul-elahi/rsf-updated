@extends('frontend.master')

@section('title', 'פרויקטים')

@section('meta')
    <meta name="description" content="פרויקטים שביצענו עבור מוזיאונים, אתרי תיירות וכנסים – פתרונות שמע, תרגום ומולטימדיה בפועל.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="פרויקטים | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta property="og:description" content="פרויקטים שביצענו עבור מוזיאונים, אתרי תיירות וכנסים – פתרונות שמע, תרגום ומולטימדיה בפועל.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($settings['site_logo'] ?? '') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="פרויקטים | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta name="twitter:description" content="פרויקטים שביצענו עבור מוזיאונים, אתרי תיירות וכנסים – פתרונות שמע, תרגום ומולטימדיה בפועל.">
    <meta name="twitter:image" content="{{ asset($settings['site_logo'] ?? '') }}">
@endsection

@section('content')
    <section class="products projects" dir="rtl">
        <div class="container">
            <livewire:frontend.project-search />
        </div>
    </section>
@endsection
