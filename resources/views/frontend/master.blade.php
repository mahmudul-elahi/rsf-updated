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
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @include('frontend.layouts.analytics')
    <title>
        @hasSection('title')
            @yield('title') | {{ $settings['site_name'] ?? 'RSF' }}@else{{ $settings['site_name'] ?? 'RSF' }}
        @endif
    </title>
    <link rel="canonical" href="{{ url()->current() }}">
    @include('frontend.layouts.style')
    @yield('style')
    @livewireStyles

    @hasSection('meta')
        @yield('meta')
    @else
        <meta name="description" content="{{ strip_tags($settings['site_description'] ?? '') }}">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $settings['site_name'] ?? 'RSF' }}">
        <meta property="og:description" content="{{ strip_tags($settings['site_description'] ?? '') }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset($settings['site_logo'] ?? '') }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $settings['site_name'] ?? 'RSF' }}">
        <meta name="twitter:description" content="{{ strip_tags($settings['site_description'] ?? '') }}">
        <meta name="twitter:image" content="{{ asset($settings['site_logo'] ?? '') }}">
    @endif
    <meta property="og:locale" content="he_IL">
    <meta property="og:site_name" content="{{ $settings['site_name'] ?? 'RSF' }}">
    <meta name="keywords" content="@yield('keywords', $settings['site_keywords'] ?? 'RSF, RSF Israel, RSF-Israel, Israel, פתרונות שמע, אוזניות, אוזניות אישיות, מערכות הדרכה קוליות, תרגום סימולטני, מערכות כנסים, השכרת ציוד שמע, audio solutions, headphones, earphones, headsets, tour guide systems, simultaneous translation, conference systems')">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <meta name="author" content="{{ $settings['site_name'] ?? 'RSF' }}">
    <meta name="theme-color" content="#164778">
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Organization",
        "name": "{{ $settings['site_name'] ?? 'RSF' }}",
        "url": "{{ url('/') }}",
        "logo": "{{ asset($settings['site_logo'] ?? '') }}"@if(!empty($settings['contact_phone'])),
        "contactPoint": {
            "@@type": "ContactPoint",
            "telephone": "{{ $settings['contact_phone'] }}",
            "contactType": "customer service"
        }@endif
    }
    </script>
</head>

<body>

    @include('frontend.layouts.navbar')


    <main>
        @yield('content')
    </main>

    @unless (View::hasSection('hideEventContact'))
        @include('frontend.includes.event-contact')
    @endunless

    @include('frontend.layouts.footer')

    <x-frontend.whatsapp-button :number="$settings['whatsapp_number'] ?? null" />

    @include('frontend.layouts.script')
    @yield('script')
    @livewireScripts


</body>

</html>
