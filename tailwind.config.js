/** @type {import('tailwindcss').Config} */
import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

export default {
    content: [
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/View/Components/**/*.php',
    ],

    theme: {
        extend: {
            colors: {
                honey: {
                    50:  '#FFF9EB',
                    100: '#FFEFC8',
                    200: '#FFE08F',
                    300: '#FFCB47',
                    400: '#FFB31F',
                    500: '#F59E0B',
                    600: '#D97706',
                    700: '#B45309',
                    800: '#92400E',
                    900: '#78350F',
                },
                cream: {
                    50:  '#FDFCFA',
                    100: '#FAF6EE',
                    200: '#F4ECD8',
                    300: '#EBDDB6',
                    400: '#D9BE82',
                    500: '#C9A455',
                },
            },
            fontFamily: {
                sans: ['Inter', 'system-ui', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                bangla: ['"Noto Sans Bengali"', 'SolaimanLipi', 'sans-serif'],
            },
            boxShadow: {
                'soft': '0 4px 20px -2px rgba(245, 158, 11, 0.15)',
                'card': '0 2px 12px -1px rgba(0, 0, 0, 0.06)',
            },
        },
    },

    plugins: [forms, typography],
};
