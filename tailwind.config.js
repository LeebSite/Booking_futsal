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
                    background: '#0A0C0E',
                    section: '#0B0E11',
                    surface: '#14181D',
                    border: '#232A31',
                    text: '#F2F5F7',
                    muted: '#9AA4AD',
                    faint: '#6B7680',
                    volt: '#C6FF00',
                    cyan: '#22D3EE',
                },
                cream: '#0A0C0E',
                ink: '#F2F5F7',
                primary: {
                    50: '#F7FFE0',
                    100: '#EEFFC2',
                    200: '#E3FF8A',
                    300: '#D6FF52',
                    400: '#CEFF24',
                    500: '#C6FF00',
                    600: '#A8D900',
                    700: '#82A600',
                    800: '#5D7300',
                    900: '#394500',
                },
                zeus: {
                    50: '#F7FFE0',
                    100: '#EEFFC2',
                    200: '#E3FF8A',
                    300: '#D6FF52',
                    400: '#CEFF24',
                    500: '#C6FF00',
                    600: '#A8D900',
                    700: '#82A600',
                    800: '#5D7300',
                    900: '#394500',
                },
                status: {
                    pending: '#FBBF24',
                    accepted: '#C6FF00',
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
