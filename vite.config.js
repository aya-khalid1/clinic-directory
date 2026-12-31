import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            // The two files that the shared layout loads with @vite
            input: ['resources/css/app.css', 'resources/js/app.js'],
            // Reload the browser when a Blade file or route changes (npm run dev)
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
