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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    50:  '#fdf2f2',
                    100: '#fce4e3',
                    200: '#fbcbca',
                    300: '#f7a5a3',
                    400: '#f17370',
                    500: '#e74540',
                    600: '#d42b25',
                    700: '#b2201a',
                    800: '#8b0c01', // base brand color
                    900: '#741008',
                    950: '#400503',
                },
            },
        },
    },

    plugins: [forms],
};
