@props(['number', 'promptDelaySeconds' => 10])

@php($digits = preg_replace('/\D+/', '', $number ?? ''))

@if ($digits !== '')
    <div class="whatsapp-prompt" role="status" data-delay="{{ $promptDelaySeconds }}" hidden>
        <a href="https://wa.me/{{ $digits }}?text={{ rawurlencode('שלום, אשמח לעזרה') }}" target="_blank" rel="noopener noreferrer" class="whatsapp-prompt-link">היי! 👋 איך נוכל לעזור לך?</a>
        <button type="button" class="whatsapp-prompt-close" aria-label="סגירה">&times;</button>
    </div>

    <a href="https://wa.me/{{ $digits }}" target="_blank" rel="noopener noreferrer"
        {{ $attributes->merge(['class' => 'whatsapp-float']) }} aria-label="דברו איתנו בוואטסאפ" title="דברו איתנו בוואטסאפ">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    </a>

    <script>
        (function () {
            var prompt = document.currentScript.parentElement.querySelector('.whatsapp-prompt');
            var closedKey = 'whatsappPromptClosed';

            clearTimeout(window.whatsappPromptTimer);

            if (!prompt) {
                return;
            }

            try {
                if (localStorage.getItem(closedKey)) {
                    return;
                }
            } catch (e) {}

            function hide() {
                prompt.classList.remove('is-visible');
                setTimeout(function () { prompt.hidden = true; }, 300);
            }

            function show() {
                var cookieConsent = document.getElementById('cookieConsent');

                if (cookieConsent && cookieConsent.getClientRects().length) {
                    window.whatsappPromptTimer = setTimeout(show, 2000);

                    return;
                }

                prompt.hidden = false;
                void prompt.offsetWidth;
                prompt.classList.add('is-visible');
            }

            window.whatsappPromptTimer = setTimeout(show, Number(prompt.dataset.delay) * 1000);

            prompt.querySelector('.whatsapp-prompt-link').addEventListener('click', hide);
            prompt.querySelector('.whatsapp-prompt-close').addEventListener('click', function () {
                try {
                    localStorage.setItem(closedKey, '1');
                } catch (e) {}

                hide();
            });
        })();
    </script>
@endif
