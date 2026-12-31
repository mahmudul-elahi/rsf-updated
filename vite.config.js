import { createHash } from 'node:crypto';
import { globSync, readFileSync } from 'node:fs';
import laravel from 'laravel-vite-plugin';
import { Features } from 'lightningcss';
import { defineConfig } from 'vite';

/**
 * Saves a fingerprint of every source file with the build, so a test can tell when a build was forgotten.
 */
const fingerprint = () => ({
    name: 'fingerprint',
    generateBundle() {
        const files = [...globSync('resources/{css,js,fonts}/**/*.*'), 'package-lock.json', 'vendor/livewire/livewire/dist/livewire.esm.js'];
        const sources = Object.fromEntries(files.sort().map((file) => [file, createHash('sha1').update(readFileSync(file)).digest('hex')]));

        this.emitFile({ type: 'asset', fileName: 'sources.json', source: JSON.stringify(sources, null, 4) });
    },
});

export default defineConfig({
    plugins: [
        laravel({
            // The script comes first, or its name would become app2.js
            input: ['resources/js/app.js', 'resources/css/app.css', 'resources/css/landing.css'],
            refresh: true,
        }),
        fingerprint(),
    ],
    css: {
        // Phones from before 2023 do not know the short form (width >= 768px)
        lightningcss: { include: Features.MediaQueries },
    },
    build: {
        // Browsers choose between the light and the dark colours themselves, so leave light-dark() as it is
        cssTarget: 'esnext',
        // The few icons on every page travel inside app.css. The complete icon fonts stay separate files.
        assetsInlineLimit: (file) => file.includes('site-icons'),
        rolldownOptions: {
            external: [/^\/frontend\//],
            output: {
                // Fixed names. Laravel adds a version to the address, and Livewire reloads an open tab when that version changes.
                entryFileNames: '[name].js',
                assetFileNames: ({ names }) => (names[0].endsWith('.css') ? '[name][extname]' : 'fonts/[name]-[hash][extname]'),
            },
        },
    },
});
