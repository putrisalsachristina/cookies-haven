import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                // requested brand palette
                'brand-dark': '#AB1509',
                'brand-cream': '#FFF7D3',
                'brand-peach': '#FFD8B0',
                'brand-warm': '#E8844D',
                // legacy names (kept so existing classes in views keep working)
                'dark-cocoa': '#AB1509',
                'coffee-brown': '#AB1509',
                'golden-cream': '#FFF7D3',
                'choco-dark': '#AB1509',
                'caramel-brown': '#E8B89B',
                'cream-soft': '#FFF7D3',
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
