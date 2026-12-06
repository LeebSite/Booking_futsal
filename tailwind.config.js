import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        // TallStackUI v2: kelas-kelas Tailwind yang dipakai komponen paket
        // tinggal di file PHP vendor, jadi path ini wajib dipindai.
        // (Preset vendor tidak dipakai: preset itu menarik plugin
        // @tailwindcss/forms yang bukan dependensi proyek ini.)
        './vendor/tallstackui/tallstackui/src/**/*.php',
        // Kelas di dalam config/tallstackui.php (soft customization)
        // juga harus ikut dipindai.
        './config/tallstackui.php',
    ],
    theme: {
        extend: {
            colors: {
                cream: '#F5F7FB',
                ink: '#0F172A',
                zeus: {
                    50: '#EEF2FF',
                    100: '#E0E7FF',
                    200: '#C7D2FE',
                    300: '#A5B4FC',
                    400: '#818CF8',
                    500: '#6366F1',
                    600: '#4F46E5',
                    700: '#4338CA',
                    800: '#3730A3',
                    900: '#312E81',
                },
                primary: {
                    50: '#EEF2FF',
                    100: '#E0E7FF',
                    200: '#C7D2FE',
                    300: '#A5B4FC',
                    400: '#818CF8',
                    500: '#6366F1',
                    600: '#4F46E5',
                    700: '#4338CA',
                    800: '#3730A3',
                    900: '#312E81',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Inter', ...defaultTheme.fontFamily.sans],
                body: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                card: '0 2px 8px rgba(15, 23, 42, 0.04)',
                'card-hover': '0 8px 20px rgba(15, 23, 42, 0.08)',
            },
            animation: {
                'fade-in': 'fadeIn 0.6s ease-out',
                'slide-up': 'slideUp 0.6s ease-out',
                // Dipindah dari inline tailwind.config Play CDN di
                // landing/login/register (dipakai animate-bounce-slow
                // dan animate-pulse-slow). Keyframes bounce/pulse
                // adalah keyframes default Tailwind.
                'bounce-slow': 'bounce 2s infinite',
                'pulse-slow': 'pulse 3s infinite',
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
    plugins: [],
};
