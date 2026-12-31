<link rel="icon" type="image/x-icon" href="{{ isset($settings['site_favicon']) ? asset($settings['site_favicon']) : '' }}">
<link rel="preload" href="{{ asset('frontend/fonts/heebo/heebo-hebrew.woff2') }}" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="{{ asset('frontend/fonts/heebo/heebo.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/lib/bootstrap/css/bootstrap.min.css').'?v='.filemtime(public_path('frontend/lib/bootstrap/css/bootstrap.min.css')) }}" />
<link rel="stylesheet" href="{{ asset('frontend/icon/bootstrap-icons/bootstrap-icons.min.css') }}" />
<link rel="stylesheet" href="{{ asset('frontend/icon/fontawesome-free-7.2.0-web/css/all.min.css') }}" />
<link rel="stylesheet" href="{{ asset('frontend/icon/site-icons/site-icons.css').'?v='.filemtime(public_path('frontend/icon/site-icons/site-icons.css')) }}">
<link rel="stylesheet" href="{{ asset('frontend/lib/lenis/lenis.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/lib/swiper/swiper-bundle.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/style.css').'?v='.filemtime(public_path('frontend/css/style.css')) }}" />
<link rel="stylesheet" href="{{ asset('frontend/css/responsive.css').'?v='.filemtime(public_path('frontend/css/responsive.css')) }}">
<link rel="stylesheet" href="{{ asset('frontend/css/accessibility.css').'?v='.filemtime(public_path('frontend/css/accessibility.css')) }}">
<link rel="stylesheet" href="{{ asset('frontend/css/cookie-consent.css').'?v='.filemtime(public_path('frontend/css/cookie-consent.css')) }}">
<script src="{{ asset('frontend/js/accessibility.js').'?v='.filemtime(public_path('frontend/js/accessibility.js')) }}"></script>
