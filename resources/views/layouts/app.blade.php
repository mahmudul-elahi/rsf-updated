@props([
    'title' => null,
    'socialTitle' => null,
    'description' => null,
    'image' => null,
    'type' => 'website',
    'keywords' => null,
    'robots' => 'index, follow',
    'publishedAt' => null,
    'modifiedAt' => null,
    'schema' => [],
    'eventContact' => true,
    'showProjects' => true,
    'preloadImage' => null,
])

@php
    $siteName = \App\View\SiteSettings::siteName();
    $pageTitle = $title ?: ($settings['seo_title'] ?? null);
@endphp

<!DOCTYPE html>
<html lang="he" dir="rtl" id="html-root">

<head>
    <script>
        (function () {
            try {
                var theme = localStorage.getItem('theme') || 'light';
                document.documentElement.setAttribute('data-bs-theme', theme);
            } catch (e) {}
        })();
    </script>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('frontend.includes.saved-accessibility')
    @include('frontend.layouts.analytics')
    <title>{{ \App\View\PageTitle::for($pageTitle, $siteName) }}</title>
    @include('frontend.layouts.style')
    @if ($preloadImage)
        <link rel="preload" href="{{ asset($preloadImage) }}" as="image" fetchpriority="high">
    @endif
    @livewireStyles

    @include('frontend.includes.seo', [
        'seoTitle' => $socialTitle ?? $title,
        'seoDescription' => $description,
        'seoImage' => $image,
        'seoType' => $type,
    ])
    @if ($publishedAt)
        <meta property="article:published_time" content="{{ $publishedAt->toIso8601String() }}">
    @endif
    @if ($modifiedAt)
        <meta property="article:modified_time" content="{{ $modifiedAt->toIso8601String() }}">
    @endif
    <meta property="og:locale" content="he_IL">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta name="keywords" content="{{ $keywords ?: (($settings['seo_keywords'] ?? null) ?: 'RSF, RSF Israel, RSF-Israel, Israel, פתרונות שמע, אוזניות, אוזניות אישיות, מערכות הדרכה קוליות, תרגום סימולטני, מערכות כנסים, השכרת ציוד שמע, audio solutions, headphones, earphones, headsets, tour guide systems, simultaneous translation, conference systems') }}">
    <meta name="robots" content="{{ $robots }}">
    <meta name="author" content="{{ $siteName }}">
    <meta name="theme-color" content="#164778">
</head>

<body>
    <a class="skip-link" href="#main-content">דילוג לתוכן הראשי</a>

    @include('frontend.layouts.navbar')

    <main id="main-content" tabindex="-1">
        {{ $slot }}
    </main>

    @if ($eventContact)
        @include('frontend.includes.event-contact')
    @endif

    @include('frontend.layouts.footer')

    <x-frontend.whatsapp-button :number="$settings['whatsapp_number'] ?? null" />
    <x-frontend.accessibility-menu />

    @livewireScriptConfig
    @include('frontend.includes.json-ld', ['nodes' => [
        \App\View\StructuredData::organization($settings),
        \App\View\StructuredData::website(),
        ...$schema,
    ]])
</body>

</html>
