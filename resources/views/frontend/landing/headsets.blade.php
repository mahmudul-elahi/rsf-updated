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

                    @if (session('success'))
                        <div class="headset-success" id="headset-questionnaire">
                            <span class="headset-success-icon">✓</span>
                            <h2>הבקשה נשלחה!</h2>
                            <p>{{ session('success') }}</p>
                            <a href="{{ route('headsets.index') }}" class="button button-outline-primary" wire:navigate>
                                שליחת בקשה נוספת
                            </a>
                        </div>
                    @else
                        <div class="headset-form-card" id="headset-questionnaire">
                            <div class="headset-form-head">
                                <h2>טופס התאמת פתרון</h2>
                                <p>כמה שאלות קצרות שיעזרו לנו להתאים לכם בדיוק את מה שאתם צריכים.</p>
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">
                                    אנא השלימו את כל השדות המסומנים כדי שנוכל לשלוח את הבקשה.
                                </div>
                            @endif

                            <form action="{{ route('headsets.store') }}" method="post" id="headsetForm" novalidate>
                                @csrf

                                {{-- Q1 --}}
                                <div class="headset-question @error('organization_type') has-error @enderror"
                                    data-group="organization_type">
                                    <h3 class="headset-question-title">
                                        <span class="headset-question-num">1</span>
                                        באיזה סוג ארגון אתם עובדים?
                                    </h3>
                                    <div class="headset-options">
                                        @foreach ($organizationTypes as $option)
                                            <label class="headset-option {{ old('organization_type') === $option ? 'is-selected' : '' }}">
                                                <input type="radio" name="organization_type" value="{{ $option }}"
                                                    {{ old('organization_type') === $option ? 'checked' : '' }}>
                                                <span>{{ $option }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    <input type="text" name="organization_type_other"
                                        class="form-control headset-other-input" data-other-for="organization_type"
                                        placeholder="פרטו את סוג הארגון" value="{{ old('organization_type_other') }}"
                                        style="{{ old('organization_type') === 'אחר' ? '' : 'display:none;' }}">
                                </div>

                                {{-- Q2 --}}
                                <div class="headset-question @error('use_case') has-error @enderror" data-group="use_case">
                                    <h3 class="headset-question-title">
                                        <span class="headset-question-num">2</span>
                                        למה ישמשו האוזניות?
                                    </h3>
                                    <div class="headset-options">
                                        @foreach ($useCases as $option)
                                            <label class="headset-option {{ old('use_case') === $option ? 'is-selected' : '' }}">
                                                <input type="radio" name="use_case" value="{{ $option }}"
                                                    {{ old('use_case') === $option ? 'checked' : '' }}>
                                                <span>{{ $option }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                    <input type="text" name="use_case_other"
                                        class="form-control headset-other-input" data-other-for="use_case"
                                        placeholder="פרטו את השימוש" value="{{ old('use_case_other') }}"
                                        style="{{ old('use_case') === 'אחר' ? '' : 'display:none;' }}">
                                </div>

                                {{-- Q3 --}}
                                <div class="headset-question" data-group="quantity">
                                    <h3 class="headset-question-title">
                                        <span class="headset-question-num">3</span>
                                        כמה אוזניות דרושות?
                                    </h3>

                                    <div class="headset-quantity">
                                        <div class="headset-quantity-value">
                                            <span id="headsetQuantityValue">100</span>
                                            <small>אוזניות</small>
                                        </div>

                                        <input type="range" name="quantity" id="headsetQuantity" min="10" max="5000"
                                            step="10" value="{{ old('quantity', 100) }}" class="headset-slider">

                                        <div class="headset-slider-scale">
                                            <span>10</span>
                                            <span>5000+</span>
                                        </div>

                                        <div class="headset-quick">
                                            <button type="button" class="headset-quick-btn" data-qty="100">עד 100</button>
                                            <button type="button" class="headset-quick-btn" data-qty="500">100–500</button>
                                            <button type="button" class="headset-quick-btn" data-qty="2000">500–2000</button>
                                            <button type="button" class="headset-quick-btn" data-qty="5000">מעל 2000</button>
                                        </div>
                                    </div>
                                </div>

                                {{-- Q4 --}}
                                <div class="headset-question @error('priority') has-error @enderror" data-group="priority">
                                    <h3 class="headset-question-title">
                                        <span class="headset-question-num">4</span>
                                        מה חשוב לכם?
                                    </h3>
                                    <div class="headset-options">
                                        @foreach ($priorities as $option)
                                            <label class="headset-option {{ old('priority') === $option ? 'is-selected' : '' }}">
                                                <input type="radio" name="priority" value="{{ $option }}"
                                                    {{ old('priority') === $option ? 'checked' : '' }}>
                                                <span>{{ $option }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                {{-- Contact --}}
                                <div class="headset-contact">
                                    <h3 class="headset-question-title headset-contact-title">פרטי יצירת קשר</h3>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="headset_full_name" class="form-label">שם</label>
                                            <input type="text" name="full_name" id="headset_full_name"
                                                class="form-control @error('full_name') is-invalid @enderror"
                                                value="{{ old('full_name') }}" placeholder="למשל: ישראל ישראלי">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="headset_company_name" class="form-label">ארגון</label>
                                            <input type="text" name="company_name" id="headset_company_name"
                                                class="form-control @error('company_name') is-invalid @enderror"
                                                value="{{ old('company_name') }}" placeholder="שם הארגון / החברה">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="headset_phone" class="form-label">טלפון</label>
                                            <input type="text" name="phone" id="headset_phone"
                                                class="form-control @error('phone') is-invalid @enderror"
                                                value="{{ old('phone') }}" placeholder="050-0000000">
                                        </div>
                                        <div class="col-md-6">
                                            <label for="headset_email" class="form-label">אימייל</label>
                                            <input type="email" name="email" id="headset_email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                value="{{ old('email') }}" placeholder="name@example.com">
                                        </div>
                                    </div>

                                    <div class="form-check headset-privacy">
                                        <input class="form-check-input @error('privacy') is-invalid @enderror" type="checkbox"
                                            name="privacy" id="headset_privacy" value="1"
                                            {{ old('privacy') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="headset_privacy">
                                            אני מאשר/ת את <a href="{{ route('contact.index') }}" wire:navigate>מדיניות הפרטיות</a>
                                            ואת עיבוד המידע שמסרתי לצורך יצירת קשר ומתן שירות.
                                        </label>
                                    </div>
                                </div>

                                <button type="submit" class="button button-primary headset-submit">
                                    קבלו התאמה והצעת מחיר
                                    <i class="bi bi-send-fill ms-2"></i>
                                </button>
                            </form>
                        </div>
                    @endif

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

@section('script')
    <script>
        (function () {
            // --- Card selection ---
            document.querySelectorAll('.headset-options').forEach(function (group) {
                group.querySelectorAll('.headset-option').forEach(function (option) {
                    option.addEventListener('click', function () {
                        var radio = option.querySelector('input[type="radio"]');
                        if (!radio) return;
                        radio.checked = true;
                        group.querySelectorAll('.headset-option').forEach(function (el) {
                            el.classList.remove('is-selected');
                        });
                        option.classList.add('is-selected');
                        toggleOther(radio.name, radio.value);
                        clearError(radio.closest('.headset-question'));
                    });
                });
            });

            // --- "Other" free-text reveal ---
            function toggleOther(groupName, value) {
                var input = document.querySelector('.headset-other-input[data-other-for="' + groupName + '"]');
                if (!input) return;
                if (value === 'אחר') {
                    input.style.display = '';
                } else {
                    input.style.display = 'none';
                    input.value = '';
                }
            }

            // --- Quantity slider ---
            var slider = document.getElementById('headsetQuantity');
            var output = document.getElementById('headsetQuantityValue');
            var quickButtons = document.querySelectorAll('.headset-quick-btn');

            function renderQuantity() {
                if (!slider || !output) return;
                var value = parseInt(slider.value, 10);
                output.textContent = value >= 5000 ? '5000+' : value;
                quickButtons.forEach(function (btn) {
                    btn.classList.toggle('is-active', parseInt(btn.dataset.qty, 10) === value);
                });
            }

            if (slider) {
                slider.addEventListener('input', renderQuantity);
                quickButtons.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        slider.value = btn.dataset.qty;
                        renderQuantity();
                    });
                });
                renderQuantity();
            }

            // --- Lightweight client validation ---
            function clearError(question) {
                if (question) question.classList.remove('has-error');
            }

            var form = document.getElementById('headsetForm');
            if (form) {
                form.querySelectorAll('input.form-control').forEach(function (input) {
                    input.addEventListener('input', function () {
                        input.classList.remove('is-invalid');
                    });
                });

                form.addEventListener('submit', function (event) {
                    var firstInvalid = null;

                    ['organization_type', 'use_case', 'priority'].forEach(function (name) {
                        var question = form.querySelector('.headset-question[data-group="' + name + '"]');
                        var checked = form.querySelector('input[name="' + name + '"]:checked');
                        if (!checked) {
                            question.classList.add('has-error');
                            firstInvalid = firstInvalid || question;
                        }
                    });

                    form.querySelectorAll('input[name="full_name"], input[name="company_name"], input[name="phone"], input[name="email"]')
                        .forEach(function (input) {
                            if (!input.value.trim()) {
                                input.classList.add('is-invalid');
                                firstInvalid = firstInvalid || input;
                            }
                        });

                    var privacy = form.querySelector('input[name="privacy"]');
                    if (privacy && !privacy.checked) {
                        privacy.classList.add('is-invalid');
                        firstInvalid = firstInvalid || privacy;
                    }

                    if (firstInvalid) {
                        event.preventDefault();
                        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                });
            }
        })();
    </script>
@endsection
