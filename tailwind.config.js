import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    // 1. Critical: Tell Tailwind where to look for classes
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],

    theme: {
        extend: {
            // 2. Your custom color palette
            colors: {
                primary: '#FF6B6B',
                secondary: '#4ECDC4',
                accent: '#FFE66D',
            },
            // 3. Proper font integration
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            // 4. Custom spacing
            spacing: {
                '18': '4.5rem',
            }
        },
    },

    // 5. Including the forms plugin
    plugins: [forms],
};