{{--
    Asks before analytics cookies are used. Google Analytics loads only after "accept all" (see frontend.layouts.analytics),
    and the footer's "cookie settings" link opens this again so the choice can be changed.
    The bar tells the page its height, so the page and the floating buttons make room for it instead of being covered.
--}}
<div id="cookieConsent" class="cookie-bar" dir="rtl" x-cloak
    x-data="{ open: false, choice: $persist(null).as('cookie_consent') }"
    x-init="choice || setTimeout(() => open = true, 1500);
        new ResizeObserver(() => document.documentElement.style.setProperty('--cookie-bar-height', $el.offsetHeight + 'px')).observe($el)"
    x-on:open-cookie-settings.window="open = true"
    x-show="open" x-transition.opacity.duration.400ms
    role="region" aria-label="הודעה על עוגיות">
    <div class="cookie-bar-inner">
        <p>
            עוגיות הכרחיות מפעילות את האתר. באישורך נשתמש גם בעוגיות של Google Analytics.
            <a href="{{ route('pages.show_detail', 'פרטיות') }}">מדיניות הפרטיות</a>
        </p>
        <div class="cookie-bar-actions">
            <button type="button" id="btnAcceptCookies" class="cookie-bar-accept"
                x-on:click="choice = 'all'; open = false; window.rsfLoadAnalytics && window.rsfLoadAnalytics()">אישור כל העוגיות</button>
            <button type="button" id="btnNecessaryCookies"
                x-on:click="choice = 'necessary'; open = false; window.rsfRemoveAnalytics && window.rsfRemoveAnalytics()">רק הכרחיות</button>
        </div>
    </div>
</div>
