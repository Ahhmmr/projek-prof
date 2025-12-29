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
                sea: "#118ab2",
                growth: "#06d6a0",
                sun: "#ffd166",
                gold: "ffd54a",
                ember: "ff9f1c",
                redd: "#ea4867",
                yell: "#ff9551",
                orr: "#f66b61",
                repi: "#d84975",
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
