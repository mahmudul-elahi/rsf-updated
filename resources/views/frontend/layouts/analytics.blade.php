@if (config('services.google_analytics_id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('services.google_analytics_id') }}"></script>
    <script data-navigate-once>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', '{{ config('services.google_analytics_id') }}');

        var isInitialPageView = true;
        var previousPageLocation = window.location.href;

        document.addEventListener('livewire:navigated', function () {
            if (isInitialPageView) {
                isInitialPageView = false;
                previousPageLocation = window.location.href;
                return;
            }

            var pageLocation = window.location.href;

            gtag('event', 'page_view', {
                page_title: document.title,
                page_location: pageLocation,
                page_referrer: previousPageLocation
            });

            previousPageLocation = pageLocation;
        });
    </script>
@endif
