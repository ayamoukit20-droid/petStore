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
                'pet-green': {
                    50: '#f0f9f0',
                    100: '#dcf0dc',
                    200: '#b8e0b8',
                    300: '#86c986',
                    400: '#5aad5a',
                    500: '#4A7C59',
                    600: '#3d6648',
                    700: '#325239',
                    800: '#2a422f',
                    900: '#233627',
                },
                'pet-cream': {
                    50: '#FFFDF7',
                    100: '#FFF8F0',
                    200: '#FFF3E4',
                    300: '#FFEBD0',
                    400: '#FFE0B5',
                    500: '#F5D5A0',
                },
                'pet-brown': {
                    50: '#fdf8ef',
                    100: '#f5ecda',
                    200: '#e8d4ad',
                    300: '#d4b577',
                    400: '#c49a4e',
                    500: '#8B6914',
                    600: '#7a5c12',
                    700: '#644b10',
                    800: '#4f3b0e',
                    900: '#3a2c0b',
                },
                'pet-beige': '#F5F0E8',
                'pet-light': '#FAFAF5',
            },
            fontFamily: {
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                'xl': '1rem',
                '2xl': '1.5rem',
                '3xl': '2rem',
            },
        },
    },

    plugins: [forms],
};
