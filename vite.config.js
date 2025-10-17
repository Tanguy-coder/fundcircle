import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        host: '0.0.0.0', // ← Important pour l'accès réseau
        port: 5173,
        cors: true,
        hmr: {
            host: 'localhost' // ou votre adresse IP locale
        }
    },
});
