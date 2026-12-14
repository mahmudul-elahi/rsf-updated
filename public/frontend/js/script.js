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

    // The navbar scrolls away with the page, then slides back in and stays until the visitor is at the top again
    const updateNavbar = () => {
        const navbar = document.getElementById('navbar');

        // The fixed navbar gets its full padding back over the last 24 pixels before the top
        navbar?.style.setProperty('--navbar-scroll', `${Math.min(24, Math.max(0, window.scrollY))}px`);

        // Leave it alone while the mobile menu is open, so the page does not move under the visitor
        if (! navbar || navbar.querySelector('.navbar-collapse:is(.show, .collapsing)')) {
            return;
        }

        if (window.scrollY <= 0) {
            navbar.classList.remove('navbar-fixed');
        } else if (window.scrollY > Math.max(100, navbar.offsetHeight)) {
            navbar.classList.add('navbar-fixed');
        }
    };

    updateNavbar();
    window.addEventListener('scroll', updateNavbar, { passive: true });
    document.addEventListener('livewire:navigated', updateNavbar);

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const lenis = new Lenis();

    // The scroll event comes one frame later, which would leave a thin gap below the navbar while it grows
    lenis.on('scroll', updateNavbar);

    const animate = (time) => {
        lenis.raf(time);
        requestAnimationFrame(animate);
    };

    requestAnimationFrame(animate);

    // Visitors who stop animations in the accessibility menu scroll without the glide
    const followMotionChoice = () => {
        lenis.options.smoothWheel = ! document.documentElement.matches('[data-a11y~="motion"]');
    };

    followMotionChoice();
    document.addEventListener('accessibility-changed', followMotionChoice);

    // A scroll that is still gliding would otherwise cancel the jump of a page number or an in-page link
    document.addEventListener('click', (event) => {
        if (event.target.closest?.('a')) {
            lenis.stop();
            lenis.start();
        }
    }, true);

    // A scroll that is still gliding would otherwise carry on and move the next page
    document.addEventListener('livewire:navigating', () => lenis.stop());
    document.addEventListener('livewire:navigated', () => lenis.start());
})();
