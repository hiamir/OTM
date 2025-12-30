/** @type {import('tailwindcss').Config} */
import preset from './vendor/filament/support/tailwind.config.preset';
import flowbite from 'flowbite/plugin';

const defaultTheme = require("tailwindcss/defaultTheme");

export default {
    presets: [preset],  // Filament v3 preset for .fi-* classes and compatibility
    darkMode: 'class',  // Changed to 'class' for Filament dark mode (fixes warning; 'false' behaves like 'media')
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './vendor/codewithdennis/filament-simple-alert/resources/**/*.blade.php',
        // Filament paths (essential for @apply utilities like gap-y-4)
        './vendor/filament/**/*.blade.php',
        './app/Filament/**/*.php',
        './storage/framework/views/*.php',
        // Flowbite paths
        './node_modules/flowbite/**/*.js',
    ],
    theme: {
        extend: {
            screens: {
                ...defaultTheme.screens,
                sm: "640px",
                // => @media (min-width: 640px) { ... }

                md: "768px",
                // => @media (min-width: 768px) { ... }

                lg: "1024px",
                // => @media (min-width: 1024px) { ... }

                xl: "1280px",
                // => @media (min-width: 1280px) { ... }

                "2xl": "1536px",
                // => @media (min-width: 1536px) { ... }
            },
            fontWeight: {
                hairline: 100,
                "extra-light": 100,
                thin: 200,
                light: 300,
                normal: 400,
                medium: 500,
                semibold: 600,
                bold: 700,
                extrabold: 800,
                "extra-bold": 800,
                black: 900,
            },

            fontFamily: {
                sans: ["Fira Sans", ...defaultTheme.fontFamily.sans],
                serif: ["Roboto Serif", ...defaultTheme.fontFamily.sans],
                garamond: ["Cormorant Garamond", ...defaultTheme.fontFamily.serif],
            },

            fontSize: {
                "9xl": [
                    "8rem",
                    {
                        lineHeight: "1rem",
                        letterSpacing: "0em",
                        fontWeight: "300",
                    },
                ],
                "8xl": [
                    "6rem",
                    {
                        lineHeight: "1rem",
                        letterSpacing: "0em",
                        fontWeight: "300",
                    },
                ],
                "7xl": [
                    "4.5rem",
                    {
                        lineHeight: "1rem",
                        letterSpacing: "0em",
                        fontWeight: "300",
                    },
                ],
                "6xl": [
                    "3.75rem",
                    {
                        lineHeight: "1rem",
                        letterSpacing: "0em",
                        fontWeight: "300",
                    },
                ],
                "5xl": [
                    "3rem",
                    {
                        lineHeight: "1rem",
                        letterSpacing: "0em",
                        fontWeight: "300",
                    },
                ],
                "4xl": [
                    "2.25rem",
                    {
                        lineHeight: "2.5rem",
                        letterSpacing: "0em",
                        fontWeight: "300",
                    },
                ],
                "3xl": [
                    "1.875rem",
                    {
                        lineHeight: "2.25rem",
                        letterSpacing: "0em",
                        fontWeight: "300",
                    },
                ],
                "2xl": [
                    "1.5rem",
                    {
                        lineHeight: "2rem",
                        letterSpacing: "0em",
                        fontWeight: "300",
                    },
                ],
                xl: [
                    "1.25rem",
                    {
                        lineHeight: "1.75rem",
                        letterSpacing: "0em",
                        fontWeight: "400",
                    },
                ],
                lg: [
                    "1.25rem",
                    {
                        lineHeight: "1.75rem",
                        letterSpacing: "0em",
                        fontWeight: "400",
                    },
                ],
                md: [
                    "1.125rem",
                    {
                        lineHeight: "1.75rem",
                        letterSpacing: "0em",
                        fontWeight: "300",
                    },
                ],
                base: [
                    "1.05rem",
                    {
                        lineHeight: "1.5rem",
                        letterSpacing: "0em",
                        fontWeight: "300",
                    },
                ],
                sm: [
                    "0.975rem",
                    {
                        lineHeight: "1.25rem",
                        letterSpacing: "0em",
                        fontWeight: "300",
                    },
                ],
                xs: [
                    "0.85rem",
                    {
                        lineHeight: "1rem",
                        letterSpacing: "0em",
                        fontWeight: "300",
                    },
                ],
                xxs: [
                    "0.75rem",
                    {
                        lineHeight: "0.95rem",
                        letterSpacing: "0em",
                        fontWeight: "300",
                    },
                ],
            },

            boxShadow: {
                "3xl": "0 35px 35px 0px rgba(0, 0, 0, 0.3)",
            },
        }, // Add custom fonts/colors here if needed (e.g., fontFamily: { sans: ['Fira Sans'] })
    },
    plugins: [
        require('@tailwindcss/forms'),  // For form styles
        require('@tailwindcss/typography'),  // For prose
        flowbite,  // Flowbite plugin (removes top-level flowbite config; handles darkTheme internally)
    ],
};
