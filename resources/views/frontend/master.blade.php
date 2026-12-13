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
            @yield('title') | {{ $settings['site_name'] ?? 'RSF' }}@else{{ ($settings['seo_title'] ?? null) ?: ($settings['site_name'] ?? 'RSF') }}
        @endif
    </title>
    <link rel="canonical" href="{{ url()->current() }}">
    @include('frontend.layouts.style')
    @yield('style')
    @livewireStyles

    @hasSection('meta')
        @yield('meta')
    @else
        @include('frontend.includes.seo')
    @endif
    <meta property="og:locale" content="he_IL">
    <meta property="og:site_name" content="{{ $settings['site_name'] ?? 'RSF' }}">
    <meta name="keywords" content="@yield('keywords', ($settings['seo_keywords'] ?? null) ?: 'RSF, RSF Israel, RSF-Israel, Israel, פתרונות שמע, אוזניות, אוזניות אישיות, מערכות הדרכה קוליות, תרגום סימולטני, מערכות כנסים, השכרת ציוד שמע, audio solutions, headphones, earphones, headsets, tour guide systems, simultaneous translation, conference systems')">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <meta name="author" content="{{ $settings['site_name'] ?? 'RSF' }}">
    <meta name="theme-color" content="#164778">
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
    @include('frontend.includes.json-ld', ['nodes' => [
        \App\View\StructuredData::organization($settings ?? []),
        \App\View\StructuredData::website($settings ?? []),
    ]])
    @yield('structured-data')


</body>

</html>
