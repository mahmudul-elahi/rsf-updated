@if (config('services.google_analytics_id'))
    {{-- Google Analytics loads only after the visitor accepts all cookies in the cookie banner. --}}
    <script data-navigate-once>
        (function () {
            var measurementId = @js(config('services.google_analytics_id'));
            var consentKey = 'cookie_consent';

            window.dataLayer = window.dataLayer || [];
            window.gtag = window.gtag || function () {
                dataLayer.push(arguments);
            };

            window.rsfLoadAnalytics = function () {
                if (window.rsfAnalyticsLoaded) {
                    return;
                }

                window.rsfAnalyticsLoaded = true;
                window['ga-disable-' + measurementId] = false;

                var script = document.createElement('script');
                script.async = true;
                script.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(measurementId);
                document.head.appendChild(script);

                gtag('js', new Date());
                gtag('config', measurementId);
            };

            window.rsfRemoveAnalytics = function () {
                window['ga-disable-' + measurementId] = true;

                document.cookie.split(';').forEach(function (cookie) {
                    var name = cookie.split('=')[0].trim();

                    if (name.indexOf('_ga') === 0) {
                        var domain = location.hostname.replace(/^www\./, '');
                        document.cookie = name + '=; Max-Age=0; path=/';
                        document.cookie = name + '=; Max-Age=0; path=/; domain=.' + domain;
                    }
                });
            };

            try {
                if (JSON.parse(localStorage.getItem(consentKey)) === 'all') {
                    window.rsfLoadAnalytics();
                }
            } catch (e) {}

            var previousPageLocation = window.location.href;

            // Pages opened with wire:navigate do not reload, so each one is counted here
            document.addEventListener('livewire:navigated', function () {
                var pageLocation = window.location.href;

                if (! window.rsfAnalyticsLoaded || pageLocation === previousPageLocation) {
                    previousPageLocation = pageLocation;

                    return;
                }

                gtag('event', 'page_view', {
                    page_title: document.title,
                    page_location: pageLocation,
                    page_referrer: previousPageLocation
                });

                previousPageLocation = pageLocation;
            });
        })();
    </script>
@endif
