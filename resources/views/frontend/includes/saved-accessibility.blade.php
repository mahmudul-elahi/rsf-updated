{{-- Applies the visitor's saved accessibility choices before the page is drawn. resources/js/accessibility.js does the rest. --}}
<script>
    (function () {
        try {
            var saved = JSON.parse(localStorage.getItem('accessibility')) || {};
            var root = document.documentElement;

            if (Array.isArray(saved.options) && saved.options.length > 0) {
                root.setAttribute('data-a11y', saved.options.join(' '));
            }

            if (saved.text > 0) {
                root.setAttribute('data-a11y-text', saved.text);
            }
        } catch (e) {}
    })();
</script>
