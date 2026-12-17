@props(['number', 'promptDelaySeconds' => 120])

@php($digits = preg_replace('/\D+/', '', $number ?? ''))

@if ($digits !== '')
    <div class="whatsapp-prompt" role="status" data-delay="{{ $promptDelaySeconds }}" hidden>
        <button type="button" class="whatsapp-prompt-close" aria-label="סגירה">&times;</button>
        <a href="https://wa.me/{{ $digits }}?text={{ rawurlencode('שלום, אשמח לעזרה') }}" target="_blank" rel="noopener noreferrer" class="whatsapp-prompt-link">
            <strong>היי! 👋</strong>
            <span>איך נוכל לעזור לך?</span>
        </a>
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

            window.whatsappPromptTimer = setTimeout(function () {
                remember();
                prompt.hidden = false;
                requestAnimationFrame(function () { prompt.classList.add('is-visible'); });
            }, remaining);

            prompt.querySelector('.whatsapp-prompt-close').addEventListener('click', close);
            prompt.querySelector('.whatsapp-prompt-link').addEventListener('click', close);
        })();
    </script>
@endif
