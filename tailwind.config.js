import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        "./resources/views/**/*.blade.php",
        "./resources/js/**/*.js",
        "./node_modules/preline/**/*.js",
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: [
                    "Geist",
                    ...require("tailwindcss/defaultTheme").fontFamily.sans,
                ],
            },
        },
    },
    safelist: [
        'bg-red-100', 'text-red-600', 'dark:bg-red-900/30', 'dark:text-red-400',
        'bg-yellow-100', 'text-yellow-600', 'dark:bg-yellow-900/30', 'dark:text-yellow-400',
        'bg-green-100', 'text-green-600', 'dark:bg-green-900/30', 'dark:text-green-400',
        'bg-blue-100', 'text-blue-600', 'dark:bg-blue-900/30', 'dark:text-blue-400',
        'bg-gray-100', 'text-gray-600', 'dark:bg-gray-800', 'dark:text-gray-400',
    ],
    plugins: [forms],
};
