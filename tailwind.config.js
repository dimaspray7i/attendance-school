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
                sans: ['Plus Jakarta Sans', 'Inter', 'Poppins', ...defaultTheme.fontFamily.sans],
                display: ['Plus Jakarta Sans', 'Poppins', 'sans-serif'],
            },
            colors: {
                brand: {
                    bg: '#F4F3EF',           // Warm soft editorial cream
                    card: '#FFFFFF',         // Crisp clean white card
                    dark: '#111215',         // Pitch-deck deep solid black
                    darker: '#0B0C0E',       // Pure dark obsidian
                    border: '#E4E2DC',       // Subtle clean structural border
                    muted: '#6B7280',        // Legible secondary text
                    primary: '#FF4D00',      // Vibrant Punch Orange (Chuckle reference)
                    'primary-hover': '#E04400',
                    purple: '#5B21B6',       // Bold Royal Purple (Chuckle reference)
                    lime: '#B8F500',         // Bright Electric Lime (Chuckle reference)
                    'lime-dark': '#84CC16',
                    yellow: '#FBBF24',
                    blue: '#2563EB',
                    red: '#DC2626',
                },
                status: {
                    hadir: '#16A34A',        // Green
                    terlambat: '#EA580C',    // Punch orange
                    izin: '#2563EB',         // Blue
                    sakit: '#7C3AED',        // Purple
                    dispensasi: '#D97706',   // Amber
                    alpa: '#DC2626',         // Red
                }
            },
            borderRadius: {
                '2xl': '18px',
                '3xl': '26px',
                '4xl': '34px',
            },
            boxShadow: {
                'card': '0 2px 10px rgba(18, 19, 22, 0.04)',
                'card-hover': '0 12px 30px rgba(18, 19, 22, 0.08)',
                'punch': '0 8px 24px rgba(255, 77, 0, 0.25)',
                'purple': '0 8px 24px rgba(91, 33, 182, 0.25)',
            }
        },
    },

    plugins: [forms],
};
