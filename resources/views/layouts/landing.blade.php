@props([
    'title',
    'siteName',
    'socialTitle',
    'description',
    'keywords',
    'schema' => [],
    'lang' => 'he',
    'dir' => 'rtl',
    'locale' => 'he_IL',
])

<!DOCTYPE html>
<html lang="{{ $lang }}" dir="{{ $dir }}">

<head>
    @include('frontend.layouts.analytics')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('frontend.includes.saved-accessibility')
    <title>{{ \App\View\PageTitle::for($title, $siteName) }}</title>
    @if (! empty($settings['site_favicon']))
        <link rel="icon" type="image/x-icon" href="{{ asset($settings['site_favicon']) }}">
    @endif
    @include('frontend.includes.seo', [
        'seoTitle' => $socialTitle,
        'seoDescription' => $description,
    ])
    <meta property="og:locale" content="{{ $locale }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta name="keywords" content="{{ $keywords }}">
    <meta name="robots" content="index, follow">
    <meta name="author" content="{{ $siteName }}">
    <meta name="theme-color" content="#164778">
    <link rel="preload" href="{{ asset('frontend/fonts/heebo/heebo-hebrew.woff2') }}" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/landing.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="translate-landing">
    {{ $slot }}

    <x-frontend.accessibility-menu />
    <x-frontend.cookie-consent />

    @livewireScriptConfig
    @include('frontend.includes.json-ld', ['nodes' => [
        \App\View\StructuredData::organization($settings),
        \App\View\StructuredData::website(),
        ...$schema,
    ]])
</body>

</html>
