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
                'lany-black': '#0a0a0a',
                'lany-dark-grey': '#121212',
                'lany-card-bg': '#1e1e1e',
                'lany-blue': '#2952ff',
                'lany-blue-accent': '#3b82f6',
            },
            fontFamily: {
                sans: ['Instrument Sans', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
