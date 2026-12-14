/*
 * Starts the fade-up of reveal.css when a section scrolls into view. The stylesheet decides what
 * animates; this file only pauses the animations below the screen and plays them in time.
 */
(() => {
    const held = new Map();

    const play = (element) => {
        held.get(element)?.play();
        held.delete(element);
        observer.unobserve(element);
    };

    const observer = new IntersectionObserver((entries) => {
        entries.filter((entry) => entry.isIntersecting).forEach((entry) => play(entry.target));
    }, { rootMargin: '0px 0px -6% 0px' });

    const showAll = () => {
        held.forEach((animation, element) => {
            observer.unobserve(element);
            animation.finish();
        });
        held.clear();
    };

    const holdBelowScreen = () => {
        held.forEach((animation, element) => {
            if (! element.isConnected) {
                observer.unobserve(element);
                held.delete(element);
            }
        });

        if (document.documentElement.matches('[data-a11y~="motion"]')) {
            showAll();

            return;
        }

        document.getAnimations()
            .filter((animation) => animation.animationName === 'reveal-up' && ! held.has(animation.effect.target))
            .forEach((animation) => {
                const element = animation.effect.target;

                if (element.getBoundingClientRect().top < window.innerHeight) {
                    return;
                }

                animation.pause();
                animation.currentTime = 0;
                held.set(element, animation);
                observer.observe(element);
            });
    };

    holdBelowScreen();

    document.addEventListener('livewire:navigated', holdBelowScreen);
    document.addEventListener('accessibility-changed', holdBelowScreen);
    window.addEventListener('beforeprint', showAll);

    // New results of a search or another page of a list
    const followUpdates = () => window.Livewire.hook('morphed', holdBelowScreen);

    window.Livewire ? followUpdates() : document.addEventListener('livewire:init', followUpdates);
})();
