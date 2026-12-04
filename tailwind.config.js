/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './storage/framework/views/*.php',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['system-ui', '-apple-system', 'BlinkMacSystemFont', '"Segoe UI"', 'sans-serif'],
            },
            // Palet warna SiTOKO
            colors: {
                brand: {
                    DEFAULT: '#2563eb',
                    dark: '#1d4ed8',
                    soft: '#eff6ff',
                },
                ink: '#0f172a',
                muted: '#64748b',
                line: {
                    DEFAULT: '#e2e8f0',
                    input: '#cbd5e1',
                },
                page: '#f4f5f7',
                'dark-btn': '#1e293b',
            },
        },
    },
    plugins: [],
};