@php
    $siteName = \App\View\SiteSettings::siteName();
    $socialTitle = trim(($seoTitle ?? null) ?: (($settings['seo_title'] ?? null) ?: $siteName));
    $socialDescription = ($seoDescription ?? null) ?: \App\View\Excerpt::fromHtml(($settings['seo_description'] ?? null) ?: ($settings['site_description'] ?? ''), 200);
    $defaultImage = $settings['og_image'] ?? null;
    $defaultImage = filled($defaultImage) ? \Illuminate\Support\Str::start($defaultImage, 'storage/') : 'frontend/img/social-default.jpg';
    $socialImage = asset(($seoImage ?? null) ?: $defaultImage);
    $socialImageSize = \App\View\ImageSize::of($socialImage);
    // Each page of a long list is its own address for search engines; searches point to the full list
    $listPage = request()->routeIs('*.all', 'accessibility.index') ? (int) request()->query('page', '1') : 1;
    $canonicalUrl = url()->current().($listPage > 1 ? '?page='.$listPage : '');
@endphp
<link rel="canonical" href="{{ $canonicalUrl }}">
@if (request()->routeIs('home', 'english.index'))
<link rel="alternate" hreflang="he" href="{{ route('home') }}">
<link rel="alternate" hreflang="en" href="{{ route('english.index') }}">
<link rel="alternate" hreflang="x-default" href="{{ route('english.index') }}">
@endif
<meta name="description" content="{{ $socialDescription }}">
<meta property="og:type" content="{{ $seoType ?? 'website' }}">
<meta property="og:title" content="{{ $socialTitle }}">
<meta property="og:description" content="{{ $socialDescription }}">
<meta property="og:url" content="{{ $canonicalUrl }}">
<meta property="og:image" content="{{ $socialImage }}">
@if ($socialImageSize)
<meta property="og:image:width" content="{{ $socialImageSize[0] }}">
<meta property="og:image:height" content="{{ $socialImageSize[1] }}">
@endif
<meta property="og:image:alt" content="{{ $socialTitle }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $socialTitle }}">
<meta name="twitter:description" content="{{ $socialDescription }}">
<meta name="twitter:image" content="{{ $socialImage }}">
