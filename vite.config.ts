import { defineConfig, splitVendorChunkPlugin } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.tsx'],
            refresh: true,
        }),
        react(),
        tailwindcss(),
        splitVendorChunkPlugin(),
    ],
    server: {
        host: 'localhost',
        port: 5173,
        watch: {
            usePolling: true,
            ignored: ['**/vendor/**'],
        },
    },
});
