@extends('frontend.master')

@php
    $description = 'פרויקטים שביצענו עבור מוזיאונים, אתרי תיירות וכנסים – פתרונות שמע, תרגום ומולטימדיה בפועל.';
@endphp

@section('title', 'פרויקטים')

@section('keywords', 'פרויקטים של הדרכה קולית, מדריך קולי למוזיאונים, סיור קולי')

@section('meta')
    @include('frontend.includes.seo', [
        'seoTitle' => 'פרויקטים | '.($settings['site_name'] ?? 'RSF'),
        'seoDescription' => $description,
    ])
@endsection

@section('structured-data')
    @include('frontend.includes.json-ld', ['nodes' => [
        \App\View\StructuredData::webPage('פרויקטים', $description, 'CollectionPage'),
        \App\View\StructuredData::breadcrumbs([['פרויקטים', url()->current()]]),
    ]])
@endsection

@section('content')
    <section class="products projects" dir="rtl">
        <div class="container">
            <livewire:frontend.project-search />
        </div>
    </section>
@endsection
