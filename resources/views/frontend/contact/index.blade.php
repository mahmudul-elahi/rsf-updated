@extends('frontend.master')

@section('title', 'צור קשר')

@section('meta')
    <meta name="description"
        content="צרו איתנו קשר לקבלת מידע על פתרונות שמע, תרגום ומולטימדיה לאירועים, מוזיאונים ואתרי תיירות.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="צור קשר | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta property="og:description"
        content="צרו איתנו קשר לקבלת מידע על פתרונות שמע, תרגום ומולטימדיה לאירועים, מוזיאונים ואתרי תיירות.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset($settings['site_logo'] ?? '') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="צור קשר | {{ $settings['site_name'] ?? 'RSF' }}">
    <meta name="twitter:description"
        content="צרו איתנו קשר לקבלת מידע על פתרונות שמע, תרגום ומולטימדיה לאירועים, מוזיאונים ואתרי תיירות.">
    <meta name="twitter:image" content="{{ asset($settings['site_logo'] ?? '') }}">
@endsection

@section('hideEventContact', 'true')

@section('content')


    <section class="system-rantal" dir="rtl">
        <div class="container">
            <h2 class="text-start">צור קשר</h2>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" wire:navigate><i class="bi bi-house-door-fill"></i></a></li>
                    <li class="breadcrumb-item active" aria-current="page">צור קשר</li>
                </ol>
            </nav>


            <div class="row g-5">
                <div class="col-md-6">

                    <div class="contact-form-section left h-100">
                        <h5 class="mb-5">
                            צרו איתנו קשר לקבלת ייעוץ חינם, או פנו אלינו כאן:
                        </h5>

                        <h6>לפניות:</h6>
                        <h4><x-frontend.email-link :address="$settings['contact_email'] ?? 'udi@rsf-israel.com'" /></h4>
                    </div>

                </div>

                <div class="col-md-6">
                    @include('frontend.includes.contact-form', [
                        'formId' => 'contactPageForm',
                        'modalId' => 'contactPagePrivacyModal',
                        'dir' => 'rtl',
                        'title' => 'קבלו ייעוץ חינם!',
                        'submitText' => 'שלח בקשת התקשרות',
                        'fullNameLabel' => 'שם מלא',
                        'fullNamePlaceholder' => 'למשל: ישראל ישראלי',
                        'companyLabel' => 'שם החברה',
                        'companyPlaceholder' => "למשל: טכנולוגיות בע''מ",
                        'emailLabel' => 'אימייל',
                        'emailPlaceholder' => 'name@example.com',
                        'phoneLabel' => 'טלפון',
                        'phonePlaceholder' => '050-0000000',
                        'detailsLabel' => 'פרטים נוספים',
                        'detailsPlaceholder' => 'ספרו לנו עוד על הצורך שלכם...',
                    ])
                </div>
            </div>

        </div>
    </section>

    <div class="section-contact-bottom" dir="rtl">
        <div class="row g-0">
            <div class="col-md-6">
                <div class="section-contact-bottom-left">
                    <ul class="list-unstyled">
                        @if (!empty($settings['contact_phone']))
                            <li>
                                <div class="d-flex align-items-center gap-4">
                                    <div class="c-icon">
                                        <i class="bi bi-telephone"></i>
                                    </div>

                                    <div class="c-detail text-start">
                                        <h5>טלפון:</h5>
                                        <h6><x-frontend.phone-link :number="$settings['contact_phone']" /></h6>
                                    </div>
                                </div>
                            </li>
                        @endif

                        @if (!empty($settings['whatsapp_number']))
                            <li>
                                <div class="d-flex align-items-center gap-4">
                                    <div class="c-icon">
                                        <i class="bi bi-whatsapp"></i>
                                    </div>

                                    <div class="c-detail text-start">
                                        <h5>וואטסאפ:</h5>
                                        <h6><x-frontend.phone-link :number="$settings['whatsapp_number']" whatsapp /></h6>
                                    </div>
                                </div>
                            </li>
                        @endif

                        @if (!empty($settings['contact_email']))
                            <li class="mb-0">
                                <div class="d-flex align-items-center gap-4">
                                    <div class="c-icon">
                                        <i class="bi bi-envelope"></i>
                                    </div>

                                    <div class="c-detail text-start">
                                        <h5>אימייל:</h5>
                                        <h6><x-frontend.email-link :address="$settings['contact_email']" /></h6>
                                    </div>
                                </div>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
            <div class="col-md-6">
                <div class="section-contact-bottom-right h-100 text-start">
                    <h5>הישארו מחוברים אלינו!</h5>

                    <div class="d-flex align-items-center gap-3 contact-secton-right">

                        @if (!empty($settings['whatsapp_number']))
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp_number']) }}"
                                target="_blank" class="c-icon rounded c-icon-lg">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        @endif

                        @if (!empty($settings['instagram_url']))
                            <a href="{{ $settings['instagram_url'] }}" target="_blank" class="c-icon rounded c-icon-lg">
                                <i class="fab fa-instagram"></i>
                            </a>
                        @endif

                        @if (!empty($settings['facebook_url']))
                            <a href="{{ $settings['facebook_url'] }}" target="_blank" class="c-icon rounded c-icon-lg">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        @endif

                        @if (!empty($settings['twitter_url']))
                            <a href="{{ $settings['twitter_url'] }}" target="_blank" class="c-icon rounded c-icon-lg">
                                <i class="fab fa-x-twitter"></i>
                            </a>
                        @endif

                        @if (!empty($settings['linkedin_url']))
                            <a href="{{ $settings['linkedin_url'] }}" target="_blank" class="c-icon rounded c-icon-lg">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
