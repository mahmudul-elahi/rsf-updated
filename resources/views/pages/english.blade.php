<?php

use App\View\ImageSize;
use App\View\SiteSettings;
use App\View\StructuredData;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::landing')] class extends Component
{
    public function render(): View
    {
        $settings = SiteSettings::all();
        $siteName = SiteSettings::siteName();
        $contactPhone = $settings['contact_phone'] ?? '';
        $whatsappDigits = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? $contactPhone);
        $title = $siteName.' | Museum Audio Guides & Multimedia in Israel';
        $description = 'RSF Israel supplies audio guides, multimedia guides, visitor apps and AI simultaneous translation to museums, visitor centers and heritage sites in Israel.';
        $questions = [
            ['question' => 'What does RSF Israel do?', 'answer' => StructuredData::ENGLISH_DESCRIPTION.' It was founded in 2008, and its founders have more than 30 years of combined experience.'],
            ['question' => 'Do visitors have to download an app?', 'answer' => 'Not necessarily. Browser-based guides open on the visitor\'s own smartphone without an app.'],
            ['question' => 'Can the guide be offered in several languages?', 'answer' => 'Yes. Guides and content can be offered in several languages, depending on the system and the needs of the site.'],
            ['question' => 'How much does an audio guide project cost?', 'answer' => 'The price depends on the type of solution, the number of users, the amount of content, the number of languages and the equipment. After a short review of your needs we can give a more accurate estimate.'],
        ];

        return $this->view([
            'siteName' => $siteName,
            'logoPath' => ($settings['site_logo'] ?? null) ?: 'frontend/img/logo.png',
            'contactEmail' => $settings['contact_email'] ?? config('mail.from.address'),
            'phoneHref' => $contactPhone ? 'tel:'.preg_replace('/[^0-9+]/', '', $contactPhone) : null,
            'whatsappHref' => $whatsappDigits ? "https://wa.me/{$whatsappDigits}?text=".rawurlencode('Hello, I would like to know more about your audio guides') : null,
            'questions' => $questions,
        ])->title($title)->layoutData([
            'siteName' => $siteName,
            'socialTitle' => $title,
            'description' => $description,
            'keywords' => 'RSF Israel, RSF Israel AV, audio guide Israel, museum audio guide, multimedia guide, tour guide system, audio guide rental, visitor center, simultaneous translation Israel',
            'lang' => 'en',
            'dir' => 'ltr',
            'locale' => 'en_US',
            'schema' => [
                StructuredData::webPage($title, $description, extra: [
                    'inLanguage' => 'en',
                    'about' => ['@id' => url('/').'#organization'],
                ]),
                [...StructuredData::faq($questions), 'inLanguage' => 'en'],
            ],
        ]);
    }
};
?>

<div>
    <nav class="nav">
        <div class="nav-inner">
            <a class="logo" href="{{ route('home') }}" aria-label="{{ $siteName }}">
                <img src="{{ asset($logoPath) }}" {{ ImageSize::attributes($logoPath) }} alt="{{ $siteName }}">
            </a>
            <a href="{{ route('home') }}" lang="he" hreflang="he">עברית</a>
        </div>
    </nav>

    <main>
        <header class="hero">
            <div class="wrap">
                <h1>Audio guides and multimedia for museums and visitor sites in Israel</h1>
                <p class="lede">RSF Israel helps museums, visitor centers and heritage sites tell their story clearly, to groups and to individual visitors, in the languages they speak.</p>
                <div class="hero-ctas">
                    <a href="#contact" class="btn btn-primary">Contact us</a>
                    <a href="{{ route('products.all') }}" class="btn btn-ghost">See products (Hebrew)</a>
                </div>
            </div>
        </header>

        <section class="audience">
            <div class="wrap">
                <div class="section-head">
                    <h2>What we offer</h2>
                </div>
                <div class="aud-grid">
                    <div class="aud-card">
                        <h3>Audio guide and multimedia devices</h3>
                        <p>Dedicated devices for individual visitors and groups, for purchase or long-term rental: TWISTER, Trend, Style and the LOOK mini tablet.</p>
                    </div>
                    <div class="aud-card">
                        <h3>Guides on the visitor's smartphone</h3>
                        <p>Multilingual tours on the visitor's own phone, with or without an app. Visitors can start by scanning a QR code.</p>
                    </div>
                    <div class="aud-card">
                        <h3>AI simultaneous translation</h3>
                        <p>Live translation for conferences, company events and training, in more than 35 languages, straight to each participant's phone.</p>
                    </div>
                    <div class="aud-card">
                        <h3>Content, accessibility and sound</h3>
                        <p>Multilingual content production, solutions for visitors with disabilities, headphones, and directional speakers for exhibitions.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="why">
            <div class="wrap">
                <div class="section-head">
                    <h2>About {{ $siteName }}</h2>
                </div>
                <div class="why-grid">
                    <p>We do not start with technology. We first look at how visitors move through the site, how they take in the content and where they lose the story. Only then do we match the right solution. We are based in Israel and work with clients in Israel and abroad.</p>
                    <div class="facts">
                        <div class="fact">
                            <div class="f-num">Since 2008</div>
                            <div class="f-label">Founders with more than 30 years of combined experience</div>
                        </div>
                        <div class="fact">
                            <div class="f-num">Selected projects</div>
                            <div class="f-label">Masada National Park, Rosh Hanikra, the Caesarea port visitor center, the Bank of Israel visitor center and Weizmann House. <a href="{{ route('projects.all') }}"><u>All projects (Hebrew)</u></a></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="langs">
            <div class="wrap">
                <div class="section-head">
                    <h2>Questions and answers</h2>
                </div>
                <div class="facts">
                    @foreach ($questions as $item)
                        <div class="fact">
                            <h3>{{ $item['question'] }}</h3>
                            <p class="f-label">{{ $item['answer'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="lead" id="contact">
            <div class="wrap">
                <div class="lead-copy">
                    <h2>Talk to us in English</h2>
                    <p>Tell us about your museum, site or event, and we will look together at what suits it.</p>
                    <div class="quick-contact">
                        @if ($phoneHref)
                            <a href="{{ $phoneHref }}">
                                <span class="ic"><i class="fa-solid fa-phone" aria-hidden="true"></i></span>
                                <span class="qc-label">Call us</span>
                            </a>
                        @endif
                        @if ($whatsappHref)
                            <a href="{{ $whatsappHref }}">
                                <span class="ic"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></span>
                                <span class="qc-label">Write on WhatsApp</span>
                            </a>
                        @endif
                        @if ($contactEmail)
                            <a href="mailto:{{ $contactEmail }}">
                                <span class="ic"><i class="fa-solid fa-envelope" aria-hidden="true"></i></span>
                                <span class="qc-label">{{ $contactEmail }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="translate-footer">
        <div class="wrap foot-inner">
            <span>{{ $siteName }} · Israel</span>
            <a href="{{ route('home') }}" lang="he" hreflang="he">לאתר בעברית</a>
        </div>
    </footer>
</div>
