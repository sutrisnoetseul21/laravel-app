import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite'; // <-- Ini adalah plugin v4 yang benar

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',    // <-- Ini untuk layout user
                'resources/js/app.js',     // <-- Ini untuk layout user
                
                'resources/css/admin.css',  // <-- Tambahkan ini untuk layout admin
                'resources/js/admin.js' // Tambahkan jika Anda punya JS admin terpisah
            ],
            refresh: true,
        }),
        tailwindcss(), // <-- Panggil pluginnya di sini
    ],
});