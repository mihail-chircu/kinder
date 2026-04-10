import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                display: ['Fredoka', ...defaultTheme.fontFamily.sans],
                body: ['Nunito', ...defaultTheme.fontFamily.sans],
                sans: ['Nunito', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                /* Primary brand — warm rose/pink */
                kinder: {
                    50:  '#fff1f3',
                    100: '#ffe0e6',
                    200: '#ffc6d3',
                    300: '#ffa1b4',
                    400: '#ff6b8a',
                    500: '#f83b65',
                    600: '#e51850',
                    700: '#c20d42',
                    800: '#a10e3d',
                    900: '#8a103b',
                },
                /* Warm neutral — replaces kinder-brown */
                'kinder-brown': {
                    50:  '#faf9f7',
                    100: '#f3f1ed',
                    200: '#e8e4dd',
                    300: '#d5cfc4',
                    400: '#b5ac9d',
                    500: '#9a8f7f',
                    600: '#7d7164',
                    700: '#665c51',
                    800: '#4a4239',
                    900: '#3a332c',
                },
                /* Accent palette — controlled, intentional use */
                candy: {
                    pink:   '#f83b65',
                    blue:   '#3b82f6',
                    green:  '#22c55e',
                    yellow: '#eab308',
                    purple: '#8b5cf6',
                    orange: '#f97316',
                    teal:   '#14b8a6',
                },
            },
            borderRadius: {
                '4xl': '2rem',
            },
            boxShadow: {
                'soft':    '0 2px 8px -2px rgba(0,0,0,0.08)',
                'soft-md': '0 4px 16px -4px rgba(0,0,0,0.1)',
                'soft-lg': '0 8px 32px -8px rgba(0,0,0,0.12)',
                'soft-xl': '0 16px 48px -12px rgba(0,0,0,0.16)',
                'glow':    '0 4px 24px -4px rgba(248,59,101,0.25)',
                'glow-lg': '0 8px 32px -4px rgba(248,59,101,0.3)',
            },
            fontSize: {
                '2xs': ['0.625rem', { lineHeight: '0.875rem' }],
            },
            animation: {
                'float':       'float 6s ease-in-out infinite',
                'float-delay': 'float 6s ease-in-out 2s infinite',
                'float-slow':  'float 8s ease-in-out 1s infinite',
                'wiggle':      'wiggle 3s ease-in-out infinite',
                'fade-in':     'fadeIn 0.3s ease-out',
                'slide-up':    'slideUp 0.4s ease-out',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%':      { transform: 'translateY(-12px)' },
                },
                wiggle: {
                    '0%, 100%': { transform: 'rotate(-3deg)' },
                    '50%':      { transform: 'rotate(3deg)' },
                },
                fadeIn: {
                    '0%':   { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%':   { opacity: '0', transform: 'translateY(12px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
        },
    },
    plugins: [],
};
