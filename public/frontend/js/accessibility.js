/*
 * Accessibility menu. Loaded in the head without defer, so saved choices apply before the page is drawn.
 * The choices live on the <html> element: data-a11y="contrast links" and data-a11y-text="1".
 */
(() => {
    const STORAGE_KEY = 'accessibility';
    const MAX_TEXT_SIZE = 3;
    const OPTIONS = ['contrast', 'gray', 'font', 'spacing', 'links', 'motion', 'cursor', 'guide', 'focus'];

    const PROFILES = {
        lowVision: { text: 2, options: ['contrast', 'links'] },
        colorBlind: { text: 0, options: ['contrast', 'links', 'focus'] },
        dyslexia: { text: 1, options: ['font', 'spacing'] },
        motor: { text: 0, options: ['cursor', 'focus'] },
        tremor: { text: 1, options: ['cursor', 'focus', 'motion'] },
        attention: { text: 0, options: ['guide', 'motion'] },
        epilepsy: { text: 0, options: ['motion', 'gray'] },
        cognitive: { text: 1, options: ['spacing', 'links', 'motion'] },
        senior: { text: 2, options: ['cursor', 'links'] },
    };

    const saved = () => {
        let state = {};

        try {
            state = JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
        } catch {}

        return {
            profile: Object.hasOwn(PROFILES, state.profile) ? state.profile : null,
            text: Math.min(Math.max(Number.parseInt(state.text, 10) || 0, 0), MAX_TEXT_SIZE),
            options: OPTIONS.filter((option) => Array.isArray(state.options) && state.options.includes(option)),
        };
    };

    const apply = ({ text, options }) => {
        const root = document.documentElement;

        root.toggleAttribute('data-a11y', options.length > 0);
        root.toggleAttribute('data-a11y-text', text > 0);

        if (options.length > 0) {
            root.setAttribute('data-a11y', options.join(' '));
        }

        if (text > 0) {
            root.setAttribute('data-a11y-text', text);
        }

        document.dispatchEvent(new CustomEvent('accessibility-changed'));
    };

    apply(saved());

    // Livewire replaces the attributes of <html> when it swaps the page
    document.addEventListener('livewire:navigating', (event) => event.detail?.onSwap?.(() => apply(saved())));
    document.addEventListener('livewire:navigated', () => apply(saved()));

    document.addEventListener('alpine:init', () => {
        window.Alpine.data('accessibilityMenu', () => ({
            open: false,
            guideTop: window.innerHeight / 2,
            maxText: MAX_TEXT_SIZE,
            ...saved(),

            isOn(option) {
                return this.options.includes(option);
            },

            get isChanged() {
                return this.text > 0 || this.options.length > 0;
            },

            toggle(option) {
                this.update(null, this.text, this.isOn(option)
                    ? this.options.filter((active) => active !== option)
                    : [...this.options, option]);
            },

            resize(step) {
                this.update(null, Math.min(Math.max(this.text + step, 0), MAX_TEXT_SIZE), this.options);
            },

            choose(profile) {
                if (this.profile === profile) {
                    this.reset();

                    return;
                }

                this.update(profile, PROFILES[profile].text, [...PROFILES[profile].options]);
            },

            reset() {
                this.update(null, 0, []);
            },

            update(profile, text, options) {
                Object.assign(this, { profile, text, options });

                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify({ profile, text, options }));
                } catch {}

                apply({ text, options });
            },
        }));
    });
})();
