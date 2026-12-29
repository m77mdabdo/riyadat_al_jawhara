import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './resources/**/*.blade.php',
        './app/Support/HomeSections.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                charcoal: {
                    DEFAULT: '#2B2B2B',
                    50: '#F2F2F2',
                    100: '#E0E0E0',
                    200: '#B8B8B8',
                    300: '#8F8F8F',
                    400: '#5C5C5C',
                    500: '#2B2B2B',
                    600: '#242424',
                    700: '#1C1C1C',
                    800: '#141414',
                    900: '#0A0A0A',
                },
                stone: {
                    DEFAULT: '#8B8680',
                    50: '#F5F4F3',
                    100: '#EBE9E7',
                    200: '#D5D1CC',
                    300: '#BEB9B2',
                    400: '#A6A099',
                    500: '#8B8680',
                    600: '#726D67',
                    700: '#59554F',
                    800: '#403D39',
                    900: '#282623',
                },
                cream: {
                    DEFAULT: '#F8F6F3',
                    100: '#FFFFFF',
                    200: '#F8F6F3',
                    300: '#EFEBE4',
                },
                // Warm accents. Contrast on cream #F8F6F3:
                // sand-700 5.2, gold-600 4.3 (icons/lines), gold-700 6.2,
                // terracotta-600 5.5. gold-400/500 are decorative only on
                // light backgrounds (use gold-400 on charcoal: 6.0).
                sand: {
                    100: '#F3EBDD',
                    200: '#E8DAC0',
                    300: '#D9C39C',
                    500: '#B99A63',
                    700: '#7D6437',
                },
                gold: {
                    DEFAULT: '#B08A3E',
                    400: '#C9A45A',
                    500: '#B08A3E',
                    600: '#946F2B',
                    700: '#765720',
                },
                // Warm near-black for dark sections (hero, testimonials, journey,
                // stats, footer): stone in shade rather than flat grey.
                // cream on night 16.2, gold-400 on night 7.5, stone-300 9.0.
                night: '#1C1915',
                // Al Sadu weave red: pattern accent only (7.8 on cream).
                sadu: '#8A2F24',
                // WhatsApp action only; darkened for white text (5.3).
                whatsapp: '#1F7A4D',
                terracotta: {
                    DEFAULT: '#B9623F',
                    400: '#CF8062',
                    500: '#B9623F',
                    600: '#9C4E30',
                    700: '#7E3E26',
                },
            },
            // Fluid type scale: grows smoothly with the viewport and lands on the
            // previous fixed sizes (text-3xl/4xl/5xl) at desktop widths.
            // Small sizes come from CSS variables (resources/css/app.css) so
            // Arabic gets its own optical size and line height.
            fontSize: {
                hero: ['clamp(1.875rem, 1.3rem + 2.6vw, 3rem)', { lineHeight: 'var(--leading-hero)' }],
                'page-title': ['clamp(1.75rem, 1.45rem + 1.3vw, 2.25rem)', { lineHeight: 'var(--leading-page-title)' }],
                'section-title': ['clamp(1.5rem, 1.3rem + 0.9vw, 1.875rem)', { lineHeight: 'var(--leading-section-title)' }],
                xs: ['var(--text-xs)', { lineHeight: 'var(--leading-xs)' }],
                sm: ['var(--text-sm)', { lineHeight: 'var(--leading-sm)' }],
                base: ['var(--text-base)', { lineHeight: 'var(--leading-base)' }],
                lg: ['var(--text-lg)', { lineHeight: 'var(--leading-lg)' }],
                xl: ['var(--text-xl)', { lineHeight: 'var(--leading-xl)' }],
            },
            lineHeight: {
                // Running text (paragraphs): 1.625 English, 1.85 Arabic.
                prose: 'var(--leading-prose)',
            },
            // Self-hosted via @fontsource (resources/css/app.css); no font CDN.
            fontFamily: {
                sans: ['"IBM Plex Sans Arabic"', ...defaultTheme.fontFamily.sans],
                arabic: ['"IBM Plex Sans Arabic"', ...defaultTheme.fontFamily.sans],
                'display-ar': ['"Noto Kufi Arabic Variable"', '"IBM Plex Sans Arabic"', ...defaultTheme.fontFamily.sans],
                'display-en': ['Marcellus', '"IBM Plex Sans Arabic"', ...defaultTheme.fontFamily.serif],
            },
            // Three weights only: regular, medium, semibold. Hierarchy comes
            // from size and colour, so "bold" maps to semibold.
            fontWeight: {
                bold: '600',
                extrabold: '600',
                black: '600',
            },
        },
    },
    plugins: [
        require('@tailwindcss/typography'),
    ],
};
