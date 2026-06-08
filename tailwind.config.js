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
            fontFamily: {
                sans: ['Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                warung: {
                    orange: '#FF7A00',
                    brown: '#6F4E37',
                    red: '#FF5A5F',
                    light: '#FDFBF7',
                    dark: '#2B1E16',
                }
            },
        },
    },

    plugins: [forms],
};
