/** @type {import('tailwindcss').Config} */
// Clean-room design tokens extracted from Playwright computed styles & screenshots.
// Loaded alongside Tailwind v4 @theme block in resources/css/app.css.
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"Instrument Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            colors: {
                brand: {
                    50: '#EEF4FF',
                    100: '#DCE8FF',
                    400: '#8AB4F8',
                    500: '#346BF1',
                    600: '#1A73E8',
                    700: '#1967D2',
                    800: '#1554AD',
                },
                ink: {
                    DEFAULT: '#111827',
                    muted: '#5F6368',
                    subtle: '#9AA0A6',
                },
                obsidian: {
                    DEFAULT: '#000000',
                    950: '#07090F',
                    900: '#0B0D14',
                    850: '#12151E',
                    800: '#1A1E29',
                    700: '#202124',
                },
            },
            borderRadius: {
                '3xl': '1.5rem',
                '4xl': '2rem',
            },
            boxShadow: {
                soft: '0 8px 30px rgba(17, 24, 39, 0.06)',
                glow: '0 0 0 1px rgba(138, 180, 248, 0.25), 0 24px 64px -16px rgba(26, 115, 232, 0.28)',
            },
        },
    },
    plugins: [],
};
