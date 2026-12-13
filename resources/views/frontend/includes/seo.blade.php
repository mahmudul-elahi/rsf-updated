@php
    $siteName = $settings['site_name'] ?? 'RSF';
    $socialTitle = trim(($seoTitle ?? null) ?: (($settings['seo_title'] ?? null) ?: $siteName));
    $socialDescription = ($seoDescription ?? null) ?: \App\View\Excerpt::fromHtml(($settings['seo_description'] ?? null) ?: ($settings['site_description'] ?? ''), 200);
    $defaultImage = $settings['og_image'] ?? null;
    $defaultImage = filled($defaultImage) ? \Illuminate\Support\Str::start($defaultImage, 'storage/') : 'frontend/img/social-default.jpg';
    $socialImage = asset(($seoImage ?? null) ?: $defaultImage);
@endphp
<meta name="description" content="{{ $socialDescription }}">
    <meta property="og:type" content="{{ $seoType ?? 'website' }}">
    <meta property="og:title" content="{{ $socialTitle }}">
    <meta property="og:description" content="{{ $socialDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $socialImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $socialTitle }}">
    <meta name="twitter:description" content="{{ $socialDescription }}">
    <meta name="twitter:image" content="{{ $socialImage }}">
