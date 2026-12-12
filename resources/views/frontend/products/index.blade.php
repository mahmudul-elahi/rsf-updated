@extends('frontend.master')

@section('title', 'מוצרים')

@section('meta')
    <meta name="description" content="גלו את מגוון המוצרים שלנו לשמע, תרגום ומולטימדיה עבור מוזיאונים, אתרי תיירות וכנסים.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="מוצרים | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta property="og:description" content="גלו את מגוון המוצרים שלנו לשמע, תרגום ומולטימדיה עבור מוזיאונים, אתרי תיירות וכנסים.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($settings['site_logo'] ?? '') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="מוצרים | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta name="twitter:description" content="גלו את מגוון המוצרים שלנו לשמע, תרגום ומולטימדיה עבור מוזיאונים, אתרי תיירות וכנסים.">
    <meta name="twitter:image" content="{{ asset($settings['site_logo'] ?? '') }}">
@endsection

@section('content')
    <section class="products" dir="rtl">
        <div class="container">
            <livewire:frontend.product-search />
        </div>
    </section>
@endsection
