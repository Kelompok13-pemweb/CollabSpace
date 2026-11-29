import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import { cpSync, mkdirSync } from 'node:fs';
import { resolve } from 'node:path';

function copyTinyMceAssets() {
    return {
        name: 'copy-tinymce-assets',
        configResolved() {
            const source = resolve('node_modules/tinymce');
            const destination = resolve('public/vendor/tinymce');
            mkdirSync(destination, { recursive: true });
            for (const asset of ['tinymce.min.js', 'icons', 'models', 'themes', 'plugins', 'skins']) {
                cpSync(resolve(source, asset), resolve(destination, asset), { recursive: true, force: true });
            }
        },
    };
}

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
        copyTinyMceAssets(),
    ],
});
