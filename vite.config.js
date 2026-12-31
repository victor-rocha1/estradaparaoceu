import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/site.css', 'resources/css/painel.css', 'resources/js/tema.js', 'resources/js/site.js', 'resources/js/painel.js'],
            refresh: true,
        }),
    ],
});
