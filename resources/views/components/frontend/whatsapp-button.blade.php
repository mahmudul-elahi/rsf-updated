@props(['number', 'promptDelaySeconds' => 120])

@php
    $digits = preg_replace('/\D+/', '', $number ?? '');
    $siteSettings = \App\View\SiteSettings::all();
    $promptAvatar = ($siteSettings['whatsapp_avatar'] ?? null) ?: ($siteSettings['site_logo'] ?? null);
@endphp

@if ($digits !== '')
    <div class="whatsapp-prompt" role="status" data-delay="{{ $promptDelaySeconds }}" hidden>
        <a href="https://wa.me/{{ $digits }}?text={{ rawurlencode('שלום, אשמח לעזרה') }}" target="_blank" rel="noopener noreferrer" class="whatsapp-prompt-link">
            <span class="whatsapp-prompt-avatar">
                @if ($promptAvatar)
                    <img src="{{ asset($promptAvatar) }}" @class(['is-logo' => blank($siteSettings['whatsapp_avatar'] ?? null)]) alt="" width="56" height="56" loading="lazy">
                @else
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                @endif
                <span class="whatsapp-prompt-online" aria-hidden="true"></span>
            </span>
            <span class="whatsapp-prompt-message">היי! 👋 איך נוכל לעזור לך?</span>
        </a>
        <button type="button" class="whatsapp-prompt-close" aria-label="סגירה">&times;</button>
    </div>

    <a href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener noreferrer"
        {{ $attributes->merge(['class' => 'whatsapp-float']) }} aria-label="דברו איתנו בוואטסאפ" title="דברו איתנו בוואטסאפ">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    </a>

    <script>
        (function () {
            var prompt = document.currentScript.parentElement.querySelector('.whatsapp-prompt');
            var dismissedKey = 'whatsappPromptDismissedAt';
            var startedKey = 'whatsappPromptStartedAt';
            var hideForMs = 7 * 24 * 60 * 60 * 1000;

            clearTimeout(window.whatsappPromptTimer);

            if (!prompt) {
                return;
            }

            try {
                if (Date.now() - Number(localStorage.getItem(dismissedKey) || 0) < hideForMs) {
                    return;
                }

                if (!sessionStorage.getItem(startedKey)) {
                    sessionStorage.setItem(startedKey, String(Date.now()));
                }
            } catch (e) {
                return;
            }

            function remember() {
                try {
                    localStorage.setItem(dismissedKey, String(Date.now()));
                } catch (e) {}
            }

            function close() {
                prompt.classList.remove('is-visible');
                setTimeout(function () { prompt.hidden = true; }, 300);
            }

            var elapsed = Date.now() - Number(sessionStorage.getItem(startedKey));
            var remaining = Math.max(0, Number(prompt.dataset.delay) * 1000 - elapsed);

            function show() {
                var cookieConsent = document.getElementById('cookieConsent');

                if (cookieConsent && cookieConsent.getClientRects().length) {
                    window.whatsappPromptTimer = setTimeout(show, 2000);

                    return;
                }

                remember();
                prompt.hidden = false;
                void prompt.offsetWidth;
                prompt.classList.add('is-visible');
            }

            window.whatsappPromptTimer = setTimeout(show, remaining);

            prompt.querySelector('.whatsapp-prompt-close').addEventListener('click', close);
            prompt.querySelector('.whatsapp-prompt-link').addEventListener('click', close);
        })();
    </script>
@endif
