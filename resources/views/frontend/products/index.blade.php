@extends('frontend.master')

@php
    $description = 'גלו את מגוון המוצרים שלנו לשמע, תרגום ומולטימדיה עבור מוזיאונים, אתרי תיירות וכנסים.';
@endphp

@section('title', 'מוצרים')

@section('keywords', 'מערכות הדרכה קולית, מדריך קולי למוזיאונים, אוזניות למערכות הדרכה')

@section('meta')
    @include('frontend.includes.seo', [
        'seoTitle' => 'מוצרים | '.($settings['site_name'] ?? 'RSF'),
        'seoDescription' => $description,
    ])
@endsection

@section('structured-data')
    @include('frontend.includes.json-ld', ['nodes' => [
        \App\View\StructuredData::webPage('מוצרים', $description, 'CollectionPage'),
        \App\View\StructuredData::breadcrumbs([['מוצרים', url()->current()]]),
    ]])
@endsection

@section('content')
    <section class="products" dir="rtl">
        <div class="container">
            <livewire:frontend.product-search />
        </div>
    </section>
@endsection
