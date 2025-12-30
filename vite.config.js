import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import inject from '@rollup/plugin-inject';

export default defineConfig({
    plugins: [
        // Inject jQuery globally, but ONLY in .js files to avoid CSS parsing warnings
        inject({
            $: 'jquery',
            jQuery: 'jquery',
            include: ['resources/js/**/*.js'], // Only process your own JS files
            exclude: ['node_modules/**/*'],
        }),
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/filament/user/theme.css',
                'resources/css/filament/admin/theme.css',
            ],
            refresh: true,
        }),

    ],
    optimizeDeps: {
        include: ['jquery', 'flowbite'],
    },
});
