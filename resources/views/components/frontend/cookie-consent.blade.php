{{--
    Asks before analytics cookies are used. Google Analytics loads only after "accept all" (see frontend.layouts.analytics),
    and the footer's "cookie settings" link opens this again so the choice can be changed.
--}}
<div id="cookieConsent" class="fixed-bottom p-7" style="z-index: 1050;" dir="rtl" x-cloak
    x-data="{ open: false, choice: $persist(null).as('cookie_consent') }"
    x-init="choice || setTimeout(() => open = true, 1500)"
    x-on:open-cookie-settings.window="open = true"
    x-show="open" x-transition.opacity.duration.400ms
    role="dialog" aria-labelledby="cookieConsentTitle">
    <div class="container">
        <div class="row justify-content-start">
            <div class="col-12 md:col-5 lg:col-4">
                <div class="card border-0 card-glow rounded-5 overflow-hidden">
                    <div class="card-body p-7">
                        <p class="cookie-title" id="cookieConsentTitle">האתר משתמש בעוגיות</p>
                        <p>
                            עוגיות הכרחיות מפעילות את האתר. באישורך נשתמש גם בעוגיות של Google Analytics, כדי להבין אילו עמודים מועילים למבקרים.
                            אפשר לשנות את הבחירה בכל עת בקישור "הגדרות עוגיות" בתחתית האתר.
                            <a href="{{ route('pages.show_detail', 'פרטיות') }}">מדיניות הפרטיות</a>
                        </p>
                        <div class="d-flex gap-3 mt-7">
                            <button type="button" id="btnAcceptCookies" class="button button-primary w-100"
                                x-on:click="choice = 'all'; open = false; window.rsfLoadAnalytics && window.rsfLoadAnalytics()">אישור כל העוגיות</button>
                            <button type="button" id="btnNecessaryCookies" class="button button-outline-primary w-100"
                                x-on:click="choice = 'necessary'; open = false; window.rsfRemoveAnalytics && window.rsfRemoveAnalytics()">רק הכרחיות</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
