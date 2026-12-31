import Lenis from 'lenis';
import Swiper from 'swiper';
import { A11y, Keyboard, Pagination } from 'swiper/modules';

export default function startSite() {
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

        // Leave it alone while the mobile menu drawer is open, so the page does not move under the visitor
        if (! navbar || navbar.querySelector('.drawer[open]')) {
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

    // A tapped link in the mobile menu drawer closes it through its close button, before Livewire swaps in the next page
    document.addEventListener('click', (event) => {
        const drawer = event.target.closest?.('#site-menu[open]');

        if (drawer && event.target.closest('a[href]:not([href="#"]):not([data-bs-toggle])')) {
            drawer.querySelector('[data-bs-dismiss="drawer"]')?.click();
        }
    });

    // Bootstrap locks page scrolling with a class on <html>, which Livewire keeps between pages. Without an open dialog, unlock it.
    document.addEventListener('livewire:navigated', () => {
        if (! document.querySelector('dialog[open]')) {
            document.documentElement.classList.remove('dialog-open');
        }
    });

    // Homepage projects: one and a bit on phones, two on tablets, all three side by side on wide screens
    const startProjectSlider = () => {
        const slider = document.querySelector('.home-projects-list.swiper');

        if (! slider || slider.swiper) {
            return;
        }

        new Swiper(slider, {
            modules: [A11y, Keyboard, Pagination],
            slidesPerView: 1.15,
            spaceBetween: 16,
            loop: true,
            watchOverflow: true,
            grabCursor: true,
            speed: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 300,
            keyboard: { enabled: true, onlyInViewport: true },
            pagination: { el: slider.querySelector('.swiper-pagination'), clickable: true },
            a11y: {
                prevSlideMessage: 'הפרויקט הקודם',
                nextSlideMessage: 'הפרויקט הבא',
                paginationBulletMessage: 'מעבר לפרויקט {{index}}',
                // The cards are links, so screen readers read their own text, with the name of the project
                slideRole: null,
                slideLabelMessage: null,
            },
            breakpoints: {
                768: { slidesPerView: 2, spaceBetween: 24 },
                1024: { slidesPerView: 3, spaceBetween: 32 },
            },
        });
    };

    startProjectSlider();
    document.addEventListener('livewire:navigated', startProjectSlider);
    document.addEventListener('livewire:navigating', () => document.querySelector('.home-projects-list.swiper')?.swiper?.destroy());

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

    // The page behind the open menu drawer stays still
    document.addEventListener('show.bs.drawer', () => lenis.stop());
    document.addEventListener('hidden.bs.drawer', () => lenis.start());

    // A scroll that is still gliding would otherwise carry on and move the next page
    document.addEventListener('livewire:navigating', () => lenis.stop());
    document.addEventListener('livewire:navigated', () => lenis.start());
}
