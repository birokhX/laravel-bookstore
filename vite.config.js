import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        host: true,
        hmr: {
            host: '10.134.147.180'  // آی‌پی کامپیوترت
        },
         cors: {
            origin: 'http://10.134.147.180:8000', // آدرس سرور لاراول خود را اینجا قرار دهید
        },
    },
    
       
});