   <section class="details" dir="rtl">
       <div class="container">
           <div class="row g-12 align-items-start">
               <div class="lg:col-5">
                   <div class="logo-footer">
                       @isset($settings['site_logo'])
                           <img loading="lazy" src="{{ asset($settings['site_logo']) }}" {{ \App\View\ImageSize::attributes($settings['site_logo']) }} alt="{{ \App\View\SiteSettings::siteName() }}">
                       @endisset
                        {!! \App\View\RichText::clean(strip_tags($settings['site_description'] ?? '', '<p><br><strong><em><span><b><i>')) !!}
                   </div>
               </div>
               <div class="md:col-7 lg:col-4 footer-contact">
                   <h2>פרטי התקשרות</h2>

                   <ul class="list-unstyled">
                       @if (!empty($settings['contact_phone']))
                           <li>
                               <div class="d-flex align-items-center gap-5 contact-secton-right">
                                   <div class="c-icon">
                                       <i class="bi bi-telephone"></i>
                                   </div>

                                   <div class="c-detail">
                                       <p class="contact-label">טלפון:</p>
                                       <p class="contact-value"><x-frontend.phone-link :number="$settings['contact_phone']" /></p>
                                   </div>
                               </div>
                           </li>
                       @endif

                       @if (!empty($settings['whatsapp_number']))
                           <li>
                               <div class="d-flex align-items-center gap-5 contact-secton-right">
                                   <div class="c-icon">
                                       <i class="bi bi-whatsapp"></i>
                                   </div>

                                   <div class="c-detail">
                                       <p class="contact-label">וואטסאפ:</p>
                                       <p class="contact-value"><x-frontend.phone-link :number="$settings['whatsapp_number']" whatsapp /></p>
                                   </div>
                               </div>
                           </li>
                       @endif

                       @if (!empty($settings['contact_email']))
                           <li>
                               <div class="d-flex align-items-center gap-5 contact-secton-right">
                                   <div class="c-icon">
                                       <i class="bi bi-envelope"></i>
                                   </div>

                                   <div class="c-detail">
                                       <p class="contact-label">אימייל:</p>
                                       <p class="contact-value"><x-frontend.email-link :address="$settings['contact_email']" /></p>
                                   </div>
                               </div>
                           </li>
                       @endif

                       <li>
                           <div class="d-flex align-items-center gap-5 contact-secton-right">
                               @if (!empty($settings['whatsapp_number']))
                                   <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings['whatsapp_number']) }}"
                                       target="_blank" class="c-icon rounded" aria-label="וואטסאפ">
                                       <i class="fab fa-whatsapp"></i>
                                   </a>
                               @endif

                               @if (!empty($settings['instagram_url']))
                                   <a href="{{ $settings['instagram_url'] }}" target="_blank" class="c-icon rounded" aria-label="אינסטגרם">
                                       <i class="fab fa-instagram"></i>
                                   </a>
                               @endif

                               @if (!empty($settings['facebook_url']))
                                   <a href="{{ $settings['facebook_url'] }}" target="_blank" class="c-icon rounded" aria-label="פייסבוק">
                                       <i class="fab fa-facebook-f"></i>
                                   </a>
                               @endif

                               @if (!empty($settings['twitter_url']))
                                   <a href="{{ $settings['twitter_url'] }}" target="_blank" class="c-icon rounded" aria-label="X">
                                       <i class="fab fa-x-twitter"></i>
                                   </a>
                               @endif

                               @if (!empty($settings['linkedin_url']))
                                   <a href="{{ $settings['linkedin_url'] }}" target="_blank" class="c-icon rounded" aria-label="לינקדאין">
                                       <i class="fab fa-linkedin-in"></i>
                                   </a>
                               @endif
                           </div>
                       </li>
                   </ul>
               </div>
               <div class="md:col-5 lg:col-3">
                   <h2>מפת אתר</h2>
                   <ul class="list-unstyled">
                       @forelse ($footerMenus as $footerMenu)
                           <li><a href="{{ $footerMenu->url }}"
                                   @if ($footerMenu->url !== '#' && !str_starts_with($footerMenu->url, '#') && !preg_match('#^/(admin|login|forgot-password|reset-password|verify-email|confirm-password|logout)(/|$)#', parse_url($footerMenu->url, PHP_URL_PATH) ?: '/')) wire:navigate @endif>{{ $footerMenu->name }}</a></li>
                       @empty
                           <li><a href="{{ route('home') }}" wire:navigate>דף הבית</a></li>
                           <li><a href="{{ route('products.all') }}" wire:navigate>מוצרים</a></li>
                           <li><a href="{{ route('projects.all') }}" wire:navigate>פרויקטים</a></li>
                           <li><a href="{{ route('accessibility.index') }}" wire:navigate>נגישות</a></li>
                           @foreach ($pages as $page)
                               <li>
                                   <a href="{{ route('pages.show_detail', $page) }}" wire:navigate>
                                       {{ $page->title }}
                                   </a>
                               </li>
                           @endforeach
                       @endforelse
                   </ul>
               </div>
           </div>
       </div>
   </section>





   <div id="cookieConsent" class="fixed-bottom p-7" style="z-index: 1050;" dir="rtl" x-cloak
        x-data="{ open: false, accepted: $persist(false).as('cookie_consent_accepted') }" x-init="accepted || setTimeout(() => open = true, 1500)"
        x-show="open" x-transition.opacity.duration.400ms>
       <div class="container">
           <div class="row justify-content-start">
               <div class="col-12 md:col-5 lg:col-4">
                   <div class="card border-0 card-glow rounded-5 overflow-hidden">
                       <div class="card-body p-7">

                           <div class="cookies_header">
                               <div class="mb-5">
                                   <img loading="lazy" src="{{ asset('frontend/img/info-icon.png') }}" {{ \App\View\ImageSize::attributes('frontend/img/info-icon.png') }} alt="">
                               </div>
                           </div>

                           <div class="d-flex align-items-start">
                               <div class="flex-grow-1">
                                   <p class="cookie-title">אתר זה עושה שימוש בעוגיות לצורך תפעולו בלבד.</p>
                                   <p>
                                       המשך הגלישה באתר מהווה הסכמה למדיניות הפרטיות.
                                   </p>
                                   <div class="d-flex gap-3 mt-7">
                                       <button type="button" id="btnAcceptCookies" x-on:click="accepted = true; open = false"
                                           class="button button-primary w-100">אני מסכים/ה</button>
                                   </div>
                               </div>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   </div>
