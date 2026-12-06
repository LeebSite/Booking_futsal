/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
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
                vault: {
                    background: '#060A0A',
                    section: '#0A2622',
                    surface: '#191C1A',
                    border: '#00B058',
                    text: '#D8E3DD',
                    muted: '#AAB9B1',
                    faint: '#7F9187',
                    volt: '#10C76B',
                    cyan: '#6EE7B7',
                },
                cream: '#060A0A',
                ink: '#D8E3DD',
                primary: {
                    50: '#ECFDF3',
                    100: '#D1FAE5',
                    200: '#A7F3D0',
                    300: '#6EE7B7',
                    400: '#34D399',
                    500: '#10C76B',
                    600: '#00B058',
                    700: '#087F49',
                    800: '#07633A',
                    900: '#064D32',
                },
                zeus: {
                    50: '#ECFDF3',
                    100: '#D1FAE5',
                    200: '#A7F3D0',
                    300: '#6EE7B7',
                    400: '#34D399',
                    500: '#10C76B',
                    600: '#00B058',
                    700: '#087F49',
                    800: '#07633A',
                    900: '#064D32',
                },
                status: {
                    pending: '#FBBF24',
                    accepted: '#10C76B',
                    rejected: '#FB7185',
                    info: '#38BDF8',
                },
            },
            fontFamily: {
                sans: ['Aspekta', 'Inter', 'system-ui', 'sans-serif'],
                display: ['Aspekta', 'Inter', 'system-ui', 'sans-serif'],
                body: ['Aspekta', 'Inter', 'system-ui', 'sans-serif'],
            },
            fontWeight: {
                thin: '400',
                extralight: '400',
                light: '400',
                normal: '400',
                medium: '400',
                semibold: '600',
                bold: '600',
                extrabold: '600',
                black: '600',
            },
            boxShadow: {
                card: '0 0 0 transparent',
                'card-hover': '0 0 0 transparent',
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
