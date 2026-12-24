<?php

use App\View\ImageSize;
use App\View\SiteSettings;
use App\View\StructuredData;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        $description = 'אוזניות אישיות לכל צורך, כמות ותקציב – מפתרון חסכוני לחלוקה רחבה ועד אוזניות איכותיות לשימוש קבוע. מלאו שאלון קצר וקבלו התאמה והצעת מחיר.';

        return $this->view()->title('אוזניות אישיות לכנסים, להדרכות ולמוזיאונים')->layoutData([
            'socialTitle' => 'אוזניות אישיות | '.SiteSettings::siteName(),
            'description' => $description,
            'keywords' => 'אוזניות אישיות, אוזניות לכנסים, אוזניות חד פעמיות, אוזניות למוזיאונים',
            'schema' => [
                StructuredData::webPage('אוזניות אישיות', $description, extra: [
                    'mainEntity' => StructuredData::service('התאמת אוזניות אישיות', $description, 'frontend/img/image1.webp'),
                ]),
            ],
            'eventContact' => false,
        ]);
    }
};
?>

<div>
    {{-- ===================== Hero ===================== --}}
    <section class="headset-hero" dir="rtl">
        <div class="container">
            <div class="row justify-content-center">
                <div class="lg:col-9 text-center">
                    <div class="headset-hero-products">
                        <figure class="headset-hero-product">
                            <img src="{{ asset('frontend/img/image1.webp') }}" {{ ImageSize::attributes('frontend/img/image1.webp') }} alt="אוזניות כפתור (In-Ear)">
                            <figcaption>אוזניות כפתור</figcaption>
                        </figure>
                        <figure class="headset-hero-product">
                            <img src="{{ asset('frontend/img/image2.webp') }}" {{ ImageSize::attributes('frontend/img/image2.webp') }} alt="אוזניות קשת (On-Ear)">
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

            <div class="row g-7">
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
                    <div class="lg:col-4 md:col-6">
                        <div class="headset-solution-card h-100">
                            @if (!empty($solution['image']))
                                <img loading="lazy" src="{{ $solution['image'] }}" {{ ImageSize::attributes($solution['image']) }} alt="{{ $solution['title'] }}"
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
                <div class="lg:col-10">

                    <livewire:frontend.headset-inquiry-form />

                </div>
            </div>
        </div>
    </section>

    {{-- ===================== Footer note ===================== --}}
    <section class="headset-note" dir="rtl">
        <div class="container">
            <p>RSF — מאז 2008, פתרונות שמע לארגונים, מוסדות ואתרי מבקרים בישראל.</p>
        </div>
    </section>
</div>
