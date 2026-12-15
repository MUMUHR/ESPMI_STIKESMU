import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                stikes: {
                    forest: '#13522D',
                    'forest-dark': '#0D3B20',
                    green: '#008B3D',
                    'green-hover': '#007031',
                    table: '#0CA44D',
                },
            },
        },
    },
    plugins: [forms],
};
