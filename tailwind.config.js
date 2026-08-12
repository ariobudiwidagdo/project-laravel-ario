/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.jsx',
        './resources/js/**/*.js',
    ],

    theme: {
        container: {
            center: true,
            padding: {
                DEFAULT: '1rem',
                sm: '1.25rem',
                lg: '1.75rem',
                xl: '2rem',
                '2xl': '3rem',
            },
            screens: {
                sm: '640px',
                md: '768px',
                lg: '1024px',
                xl: '1200px',
                '2xl': '1360px',
            },
        },

        extend: {
            fontFamily: {
                sans: ['Instrument Sans', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                display: ['Sora', 'Plus Jakarta Sans', 'Inter', 'sans-serif'],
                serif: ['Fraunces', 'Playfair Display', 'ui-serif', 'Georgia', 'serif'],
                mono: ['JetBrains Mono', 'ui-monospace', 'monospace'],
            },

            colors: {
                /* ==== NUSANTARALOCAL PALETTE ==== */
                brand: {
                    50:  '#f5f3ff',
                    100: '#ede9fe',
                    200: '#ddd6fe',
                    300: '#c4b5fd',
                    400: '#a78bfa',
                    500: '#8b5cf6',
                    600: '#7c3aed',
                    700: '#6d28d9',
                    800: '#5b21b6',
                    900: '#4c1d95',
                    950: '#2e1065',
                },
                gold: {
                    50:  '#fffbeb',
                    100: '#fef3c7',
                    200: '#fde68a',
                    300: '#fcd34d',
                    400: '#fbbf24',
                    500: '#f59e0b',
                    600: '#d97706',
                    700: '#b45309',
                    800: '#92400e',
                    900: '#78350f',
                },
                ink: {
                    50:  '#f8fafc',
                    100: '#f1f5f9',
                    200: '#e2e8f0',
                    300: '#cbd5e1',
                    400: '#94a3b8',
                    500: '#64748b',
                    600: '#475569',
                    700: '#334155',
                    800: '#1e293b',
                    900: '#0f172a',
                    950: '#020617',
                },
                cream: {
                    50:  '#fefdfb',
                    100: '#fef7ed',
                    200: '#fdecd2',
                    300: '#f9dba3',
                },
                jade: {
                    500: '#10b981',
                    600: '#059669',
                },
            },

            backgroundImage: {
                'nusalocal-gradient':
                    'linear-gradient(135deg, #8b5cf6 0%, #6366f1 35%, #0ea5e9 70%, #10b981 100%)',
                'nusalocal-soft':
                    'radial-gradient(ellipse at top left, rgba(139, 92, 246, 0.18), transparent 50%), radial-gradient(ellipse at bottom right, rgba(245, 158, 11, 0.15), transparent 50%)',
                'nusalocal-grain':
                    "url(\"data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='2' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.35'/%3E%3C/svg%3E\")",
            },

            boxShadow: {
                'nusalocal-card': '0 20px 45px -20px rgba(139, 92, 246, 0.35)',
                'nusalocal-gold': '0 18px 35px -12px rgba(245, 158, 11, 0.4)',
                'nusalocal-lg':   '0 40px 80px -25px rgba(76, 29, 149, 0.4)',
                'nusalocal-inner':'inset 0 0 0 1px rgba(255,255,255,0.08)',
            },

            keyframes: {
                'float-slow': {
                    '0%, 100%': { transform: 'translateY(0) rotate(0deg)' },
                    '50%':      { transform: 'translateY(-14px) rotate(1.2deg)' },
                },
                'blob-morph': {
                    '0%, 100%': { borderRadius: '42% 58% 70% 30% / 45% 45% 55% 55%' },
                    '50%':      { borderRadius: '58% 42% 30% 70% / 55% 55% 45% 45%' },
                },
                'shine': {
                    '0%':   { transform: 'translateX(-120%) skewX(-12deg)' },
                    '100%': { transform: 'translateX(220%) skewX(-12deg)' },
                },
            },
            animation: {
                'float-slow': 'float-slow 7s ease-in-out infinite',
                'blob-morph': 'blob-morph 14s ease-in-out infinite',
                'shine': 'shine 2.8s ease-in-out infinite',
            },
        },
    },

    plugins: [
        require('@tailwindcss/forms')({ strategy: 'class' }),
        require('@tailwindcss/typography'),
    ],
};
