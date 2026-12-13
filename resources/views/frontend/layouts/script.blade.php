<script src="{{ asset('frontend/lib/jquery/jquery-1.7.min.js') }}" data-navigate-once></script>
<script src="{{ asset('frontend/lib/bootstrap/js/bootstrap.bundle.min.js') }}" data-navigate-once></script>
<script src="{{ asset('frontend/js/script.js') }}" data-navigate-once></script>

<script src="https://unpkg.com/lenis@1.3.17/dist/lenis.min.js" data-navigate-once></script>

<script data-navigate-once>
    const lenis = new Lenis();

    function raf(time) {
        lenis.raf(time);
        requestAnimationFrame(raf);
    }

    requestAnimationFrame(raf);

    // A scroll that is still gliding would otherwise carry on and move the next page
    document.addEventListener('livewire:navigating', () => lenis.stop());
    document.addEventListener('livewire:navigated', () => lenis.start());
</script>

<script>
    $(document).ready(function() {
        if (!localStorage.getItem('cookie_consent_accepted')) {
            setTimeout(function() {
                $('#cookieConsent').fadeIn('slow');
            }, 1500);
        }

        $('#btnAcceptCookies').on('click', function() {
            localStorage.setItem('cookie_consent_accepted', 'true');

            $('#cookieConsent').fadeOut('fast');
        });
    });

    $(document).ready(function () {
        var $html = $('#html-root');
        var $btn = $('#theme-toggle');

        function applyTheme(theme) {
            $html.attr('data-bs-theme', theme);
            localStorage.setItem('theme', theme);
            if (theme === 'dark') {
                $btn.find('.theme-icon-dark').addClass('d-none');
                $btn.find('.theme-icon-light').removeClass('d-none');
            } else {
                $btn.find('.theme-icon-dark').removeClass('d-none');
                $btn.find('.theme-icon-light').addClass('d-none');
            }
        }

        applyTheme(localStorage.getItem('theme') || 'light');

        $btn.on('click', function () {
            var current = $html.attr('data-bs-theme');
            applyTheme(current === 'dark' ? 'light' : 'dark');
        });
    });
</script>
