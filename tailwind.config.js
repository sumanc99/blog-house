import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        // ADD THIS LINE BELOW (Crucial for MaryUI)
        "./vendor/robsontenorio/mary/src/View/Components/**/*.php"
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    // 1. ADD DAISYUI HERE
    plugins: [
        forms, 
        require("daisyui")
    ],

    // 2. OPTIONAL: Tell daisyUI which themes to use
    daisyui: {
        themes: ["light", "dark", "cupcake"],
    },
};