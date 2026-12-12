@extends('frontend.master')

@section('title', 'אוזניות אישיות – התאמת פתרון')

@section('meta')
    <meta name="description"
        content="אוזניות אישיות לכל צורך, כמות ותקציב – מפתרון חסכוני לחלוקה רחבה ועד אוזניות איכותיות לשימוש קבוע. מלאו שאלון קצר וקבלו התאמה והצעת מחיר.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="אוזניות אישיות | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta property="og:description"
        content="אוזניות אישיות לכל צורך, כמות ותקציב. מלאו שאלון קצר וקבלו התאמה והצעת מחיר.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($settings['site_logo'] ?? '') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="אוזניות אישיות | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta name="twitter:description"
        content="אוזניות אישיות לכל צורך, כמות ותקציב. מלאו שאלון קצר וקבלו התאמה והצעת מחיר.">
    <meta name="twitter:image" content="{{ asset($settings['site_logo'] ?? '') }}">
@endsection

@section('hideEventContact', 'true')

@section('content')

    @include('frontend.includes.success-toast')

    {{-- ===================== Hero ===================== --}}
    <section class="headset-hero" dir="rtl">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 text-center">
                    <div class="headset-hero-products">
                        <figure class="headset-hero-product">
                            <img src="{{ asset('frontend/img/image1.webp') }}" alt="אוזניות כפתור (In-Ear)">
                            <figcaption>אוזניות כפתור</figcaption>
                        </figure>
                        <figure class="headset-hero-product">
                            <img src="{{ asset('frontend/img/image2.webp') }}" alt="אוזניות קשת (On-Ear)">
                            <figcaption>אוזניות קשת</figcaption>
                        </figure>
                    </div>
                    <h1>אוזניות אישיות</h1>
                    <p class="headset-hero-tagline">לכל צורך. לכל כמות. לכל תקציב.</p>
                    <p class="headset-hero-sub">
                        מפתרון חסכוני לחלוקה רחבה ועד אוזניות איכותיות לשימוש קבוע.
                    </p>
                    <p class="headset-hero-text">
                        צריכים לספק אוזניות לקבוצה גדולה של אנשים?
                        אנחנו נעזור לכם לבחור את הפתרון המתאים לפי השימוש, הכמות והתקציב.
                    </p>
                    <a href="#headset-questionnaire" class="button button-primary headset-hero-btn">
                        מצאו את האוזניות המתאימות לכם
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ===================== Solutions ===================== --}}
    <section class="headset-solutions" dir="rtl">
        <div class="container">
            <h2 class="headset-section-title">פתרונות עבור:</h2>

            <div class="row g-4">
                @php
                    $solutions = [
                        ['icon' => '🏫', 'title' => 'חינוך', 'text' => 'בתי ספר, מכללות, קורסים וחדרי מחשבים'],
                        ['image' => asset('frontend/icon/hospital-icon.webp'), 'title' => 'רפואה', 'text' => 'בתי חולים ומרכזים רפואיים'],
                        ['icon' => '🏢', 'title' => 'ארגונים וחברות', 'text' => 'הדרכות עובדים ושימוש ארגוני'],
                        ['icon' => '🏛', 'title' => 'מוזיאונים ומרכזי מבקרים', 'text' => 'סיורים והדרכה קולית'],
                        ['icon' => '🎤', 'title' => 'אירועים וכנסים', 'text' => 'הרצאות, הדרכות ותרגום'],
                    ];
                @endphp

                @foreach ($solutions as $solution)
                    <div class="col-lg-4 col-md-6">
                        <div class="headset-solution-card h-100">
                            @if (!empty($solution['image']))
                                <img src="{{ $solution['image'] }}" alt="{{ $solution['title'] }}"
                                    class="headset-solution-icon headset-solution-img" loading="lazy">
                            @else
                                <span class="headset-solution-icon">{{ $solution['icon'] }}</span>
                            @endif
                            <h3>{{ $solution['title'] }}</h3>
                            <p>{{ $solution['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===================== Questionnaire / Success ===================== --}}
    <section class="headset-form-section" dir="rtl">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <livewire:frontend.headset-inquiry-form />

                </div>
            </div>
        </div>
    </section>

    {{-- ===================== Footer note ===================== --}}
    <section class="headset-note" dir="rtl">
        <div class="container">
            <p>RSF — מעל 25 שנה של פתרונות שמע לארגונים, מוסדות ואתרי מבקרים בישראל.</p>
        </div>
    </section>

@endsection
