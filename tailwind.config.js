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
            // Warna sesuai desain Figma AndGames
            colors: {
                latar: '#121212',
                kartu: '#1b1e25',
                garis: '#2c313b',
                aksen: '#f5b800',
            },
        },
    },

    plugins: [forms],
};
