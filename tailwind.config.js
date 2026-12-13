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
                sans: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
                body: ['Inter', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                ivory: {
                    50: '#FCFDF9',
                    100: '#F7F7F2',
                    200: '#ECEEE4',
                },
                forest: {
                    50: '#EEF6F1',
                    100: '#D6EBE0',
                    200: '#AED6C1',
                    500: '#2D6A4F',
                    600: '#1B5E3E',
                    700: '#164A32',
                    800: '#143628',
                    900: '#0F291E',
                    950: '#091A13',
                },
                moss: {
                    400: '#74C69D',
                    500: '#52B788',
                    600: '#40916C',
                },
                amberwarm: {
                    100: '#FEF3C7',
                    500: '#F59E0B',
                    700: '#B45309',
                },
            },
            boxShadow: {
                'soft': '0 4px 20px -2px rgba(15, 41, 30, 0.06), 0 1px 3px rgba(15, 41, 30, 0.04)',
                'elevated': '0 18px 45px -12px rgba(15, 41, 30, 0.14), 0 4px 14px -4px rgba(15, 41, 30, 0.06)',
            },
        },
    },

    plugins: [forms],
};
