/*
 * All scripts of the public pages, built into public/build/app.js with: vendor/bin/sail npm run build
 */
import { Livewire } from '../../vendor/livewire/livewire/dist/livewire.esm.js';

// The two parts of Bootstrap the pages use: the mobile menu drawer and the menus of the navbar
import 'bootstrap/js/dist/drawer.js';
import 'bootstrap/js/dist/menu.js';

import './accessibility.js';
import startSite from './script.js';

// The /translate page has its own design, without the theme button, the project slider and the gliding scroll
const isTranslatePage = document.body.matches('.translate-landing');

if (! isTranslatePage) {
    startSite();
}

// It also has its own styles, so links to it and back to the site load the whole page instead of swapping the content
document.addEventListener('livewire:navigate', (event) => {
    const { url } = event.detail;

    if ((url.pathname === '/translate') !== isTranslatePage) {
        event.preventDefault();
        window.location.href = url.href;
    }
});

Livewire.start();
