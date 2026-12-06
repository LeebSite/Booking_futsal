import defaultTheme from 'tailwindcss/defaultTheme';
import flowbite from 'flowbite/plugin';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './node_modules/flowbite/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                // Palet Zeus — menggantikan skala hijau brand Andi's Futsal.
                // `primary` kini menunjuk ke pink Zeus, jadi kelas
                // `primary-*` yang sudah ada di halaman Vite ikut berubah.
                // Halaman yang memakai Tailwind lewat CDN (landing, login,
                // register, ketiga layout) membawa token yang sama di blok
                // `tailwind.config` inline masing-masing.
                cream: '#FAF6EF',
                ink: '#111111',
                zeus: {
                    50: '#FDE7F1',
                    100: '#FBD3E6',
                    200: '#F7A8CC',
                    300: '#F27AAE',
                    400: '#EF4E94',
                    500: '#EC2E7B',
                    600: '#D11F68',
                    700: '#A81650',
                    800: '#7E113D',
                    900: '#5C0D2E',
                },
                primary: {
                    50: '#FDE7F1',
                    100: '#FBD3E6',
                    200: '#F7A8CC',
                    300: '#F27AAE',
                    400: '#EF4E94',
                    500: '#EC2E7B',
                    600: '#D11F68',
                    700: '#A81650',
                    800: '#7E113D',
                    900: '#5C0D2E',
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                display: ['Inter', ...defaultTheme.fontFamily.sans],
                body: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                card: '0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1)',
                'card-hover': '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
            },
            animation: {
                'fade-in': 'fadeIn 0.6s ease-out',
                'slide-up': 'slideUp 0.6s ease-out',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideUp: {
                    '0%': { transform: 'translateY(30px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
            },
        },
    },
    plugins: [flowbite],
};
