<link rel="icon" type="image/x-icon" href="{{ isset($settings['site_favicon']) ? asset($settings['site_favicon']) : '' }}">
<link rel="preload" href="{{ asset('frontend/fonts/heebo/heebo-hebrew.woff2') }}" as="font" type="font/woff2" crossorigin>
@vite(['resources/css/app.css', 'resources/js/app.js'])
