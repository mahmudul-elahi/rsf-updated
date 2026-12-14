(() => {
    const applyTheme = (theme) => document.documentElement.setAttribute('data-bs-theme', theme);

    const savedTheme = () => {
        try {
            return localStorage.getItem('theme') || 'light';
        } catch {
            return 'light';
        }
    };

    // Listen on the document, so the button keeps working after Livewire swaps the page
    document.addEventListener('click', (event) => {
        if (! event.target.closest('#theme-toggle')) {
            return;
        }

        const theme = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';

        applyTheme(theme);

        try {
            localStorage.setItem('theme', theme);
        } catch {}
    });

    document.addEventListener('livewire:navigating', (event) => {
        event.detail?.onSwap?.(() => applyTheme(savedTheme()));
    });

    document.addEventListener('livewire:navigated', () => applyTheme(savedTheme()));

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const lenis = new Lenis();

    const animate = (time) => {
        lenis.raf(time);
        requestAnimationFrame(animate);
    };

    requestAnimationFrame(animate);

    // A scroll that is still gliding would otherwise carry on and move the next page
    document.addEventListener('livewire:navigating', () => lenis.stop());
    document.addEventListener('livewire:navigated', () => lenis.start());
})();
