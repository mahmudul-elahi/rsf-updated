@props([
    'title',
    'siteName',
    'socialTitle',
    'description',
    'keywords',
    'schema' => [],
])

<!DOCTYPE html>
<html lang="he" dir="rtl">

<head>
    @include('frontend.layouts.analytics')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ \App\View\PageTitle::for($title, $siteName) }}</title>
    @if (! empty($settings['site_favicon']))
        <link rel="icon" type="image/x-icon" href="{{ asset($settings['site_favicon']) }}">
    @endif
    @include('frontend.includes.seo', [
        'seoTitle' => $socialTitle,
        'seoDescription' => $description,
    ])
    <meta property="og:locale" content="he_IL">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta name="keywords" content="{{ $keywords }}">
    <meta name="robots" content="index, follow">
    <meta name="author" content="{{ $siteName }}">
    <meta name="theme-color" content="#164778">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('frontend/icon/fontawesome-free-7.2.0-web/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/translate-landing.css').'?v='.filemtime(public_path('frontend/css/translate-landing.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/reveal.css').'?v='.filemtime(public_path('frontend/css/reveal.css')) }}">
    <script src="{{ asset('frontend/js/reveal.js').'?v='.filemtime(public_path('frontend/js/reveal.js')) }}" defer></script>
    <link rel="stylesheet" href="{{ asset('frontend/css/accessibility.css').'?v='.filemtime(public_path('frontend/css/accessibility.css')) }}">
    <script src="{{ asset('frontend/js/accessibility.js').'?v='.filemtime(public_path('frontend/js/accessibility.js')) }}"></script>
    @livewireStyles
</head>

<body class="translate-landing">
    {{ $slot }}

    <x-frontend.accessibility-menu />
    <x-frontend.cookie-consent />

    @livewireScripts
    @include('frontend.includes.json-ld', ['nodes' => [
        \App\View\StructuredData::organization($settings),
        \App\View\StructuredData::website(),
        ...$schema,
    ]])
</body>

</html>
