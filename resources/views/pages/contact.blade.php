<?php

use App\View\HomepageContent;
use App\View\SiteSettings;
use App\View\StructuredData;
use Illuminate\Contracts\View\View;
use Livewire\Component;

new class extends Component
{
    public function render(): View
    {
        $settings = SiteSettings::all();
        $description = 'צרו קשר עם RSF Israel AV לייעוץ ללא עלות על הדרכה קולית, אודיו גייד, תרגום סימולטני והשכרת מערכות למוזיאונים, לאתרי תיירות ולכנסים.';

        return $this->view([
            'settings' => $settings,
            'homepage' => HomepageContent::from($settings),
        ])->title('צור קשר | הדרכה קולית ותרגום סימולטני')->layoutData([
            'socialTitle' => 'צור קשר | '.SiteSettings::siteName(),
            'description' => $description,
            'keywords' => 'צור קשר RSF Israel, ייעוץ להדרכה קולית, מערכות הדרכה למוזיאונים',
            'schema' => [
                StructuredData::webPage('צור קשר', $description, 'ContactPage'),
                StructuredData::breadcrumbs([['צור קשר', url()->current()]]),
            ],
            'eventContact' => false,
        ]);
    }
};
?>

<div>
    <section class="system-rantal" dir="rtl">
        <div class="container">
            <h1 class="text-start">צור קשר</h1>

            <nav aria-label="נתיב ניווט">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="breadcrumb-link" href="{{ route('home') }}" wire:navigate aria-label="דף הבית"><i class="bi bi-house-door-fill"></i></a></li>
                    <li class="breadcrumb-divider" aria-hidden="true"></li>
                    <li class="breadcrumb-item active" aria-current="page">צור קשר</li>
                </ol>
            </nav>


            <div class="row g-12">
                <div class="lg:col-5">
                    <div class="section-contact-bottom-left contact-details-box h-100">
                        <ul class="list-unstyled">
                            @if (!empty($settings['contact_phone']))
                                <li>
                                    <div class="d-flex align-items-center gap-7">
                                        <div class="c-icon">
                                            <i class="bi bi-telephone"></i>
                                        </div>

                                        <div class="c-detail text-start">
                                            <p class="contact-label">טלפון:</p>
                                            <p class="contact-value"><x-frontend.phone-link :number="$settings['contact_phone']" /></p>
                                        </div>
                                    </div>
                                </li>
                            @endif

                            @if (!empty($settings['whatsapp_number']))
                                <li>
                                    <div class="d-flex align-items-center gap-7">
                                        <div class="c-icon">
                                            <i class="bi bi-whatsapp"></i>
                                        </div>

                                        <div class="c-detail text-start">
                                            <p class="contact-label">וואטסאפ:</p>
                                            <p class="contact-value"><x-frontend.phone-link :number="$settings['whatsapp_number']" whatsapp /></p>
                                        </div>
                                    </div>
                                </li>
                            @endif

                            @if (!empty($settings['contact_email']))
                                <li class="mb-0">
                                    <div class="d-flex align-items-center gap-7">
                                        <div class="c-icon">
                                            <i class="bi bi-envelope"></i>
                                        </div>

                                        <div class="c-detail text-start">
                                            <p class="contact-label">אימייל:</p>
                                            <p class="contact-value"><x-frontend.email-link :address="$settings['contact_email']" /></p>
                                        </div>
                                    </div>
                                </li>
                            @endif
                        </ul>

                        <h2>הישארו מחוברים אלינו!</h2>
                        <div class="d-flex align-items-center gap-5 contact-secton-right">

                            @if (!empty($settings['whatsapp_number']))
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp_number']) }}"
                                    target="_blank" class="c-icon rounded c-icon-lg" aria-label="וואטסאפ">
                                    <i class="fab fa-whatsapp"></i>
                                </a>
                            @endif

                            @if (!empty($settings['instagram_url']))
                                <a href="{{ $settings['instagram_url'] }}" target="_blank" class="c-icon rounded c-icon-lg" aria-label="אינסטגרם">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            @endif

                            @if (!empty($settings['facebook_url']))
                                <a href="{{ $settings['facebook_url'] }}" target="_blank" class="c-icon rounded c-icon-lg" aria-label="פייסבוק">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            @endif

                            @if (!empty($settings['twitter_url']))
                                <a href="{{ $settings['twitter_url'] }}" target="_blank" class="c-icon rounded c-icon-lg" aria-label="X">
                                    <i class="fab fa-x-twitter"></i>
                                </a>
                            @endif

                            @if (!empty($settings['linkedin_url']))
                                <a href="{{ $settings['linkedin_url'] }}" target="_blank" class="c-icon rounded c-icon-lg" aria-label="לינקדאין">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="lg:col-7">
                    <livewire:frontend.contact-form form-id="contactPageForm" :title="$homepage['contact_title']"
                        :intro="$homepage['contact_intro']" :submit-text="$homepage['contact_submit']" />
                </div>
            </div>

        </div>
    </section>
</div>
