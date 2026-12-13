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
                sans: ['Inter', 'Manrope', ...defaultTheme.fontFamily.sans],
                display: ['Manrope', 'Inter', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                ivory: {
                    50: '#FDFCFA',
                    100: '#FAF8F3',
                    200: '#F3EEE5',
                    300: '#E8E0D5',
                },
                cream: {
                    50: '#FAF8F3',
                    100: '#F3EEE5',
                    200: '#EAE2D6',
                },
                beige: {
                    100: '#F1EAE0',
                    200: '#E8E0D5',
                    300: '#D8CEBF',
                },
                charcoal: {
                    700: '#4F4C47',
                    800: '#373532',
                    900: '#242321',
                    950: '#171614',
                },
                taupe: {
                    400: '#9A958B',
                    500: '#77736B',
                    600: '#5E5B54',
                },
                gold: {
                    50: '#FCF7EC',
                    100: '#F7EBD1',
                    200: '#EED6A1',
                    300: '#E9C379',
                    400: '#E6B45E',
                    500: '#C99642',
                    600: '#AE7D2F',
                    700: '#8C6220',
                },
                success: {
                    50: '#EBF5EF',
                    100: '#D6EBDF',
                    200: '#B5DBBF',
                    600: '#2E7D5B',
                    700: '#236347',
                    800: '#1B4D37',
                },
                danger: {
                    50: '#FBECEB',
                    100: '#F7D7D5',
                    200: '#EBBCB9',
                    600: '#B84A44',
                    700: '#983B36',
                    800: '#7A2F2B',
                },
            },
            boxShadow: {
                'soft': '0 4px 20px -2px rgba(36, 35, 33, 0.05), 0 1px 3px rgba(36, 35, 33, 0.03)',
                'elevated': '0 18px 44px -12px rgba(36, 35, 33, 0.14), 0 4px 14px -4px rgba(36, 35, 33, 0.06)',
                'gold': '0 10px 26px -8px rgba(201, 150, 66, 0.42)',
            },
        },
    },

    plugins: [forms],
};
