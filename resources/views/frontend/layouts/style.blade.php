<link rel="icon" type="image/x-icon" href="{{ isset($settings['site_favicon']) ? asset($settings['site_favicon']) : '' }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="{{ asset('frontend/lib/bootstrap/css/bootstrap.rtl.min.css') }}" />
<link rel="stylesheet" href="{{ asset('frontend/icon/bootstrap-icons/bootstrap-icons.min.css') }}" />
<link rel="stylesheet" href="{{ asset('frontend/icon/fontawesome-free-7.2.0-web/css/all.min.css') }}" />
<link rel="stylesheet" href="{{ asset('frontend/lib/lenis/lenis.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/lib/swiper/swiper-bundle.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/style.css').'?v='.filemtime(public_path('frontend/css/style.css')) }}" />
<link rel="stylesheet" href="{{ asset('frontend/css/responsive.css').'?v='.filemtime(public_path('frontend/css/responsive.css')) }}">
<link rel="stylesheet" href="{{ asset('frontend/css/reveal.css').'?v='.filemtime(public_path('frontend/css/reveal.css')) }}">
<link rel="stylesheet" href="{{ asset('frontend/css/accessibility.css').'?v='.filemtime(public_path('frontend/css/accessibility.css')) }}">
<script src="{{ asset('frontend/js/accessibility.js').'?v='.filemtime(public_path('frontend/js/accessibility.js')) }}"></script>
