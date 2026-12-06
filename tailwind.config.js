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
                // Palet Zeus dipertahankan sebagai skala `primary`, jadi
                // `color="primary"` pada komponen TallStackUI merender
                // pink #EC2E7B. `zeus`/`cream`/`ink` dipertahankan untuk
                // kelas-kelas lama yang masih memakainya. Halaman yang
                // memakai Tailwind lewat CDN (landing, login, register,
                // ketiga layout) membawa token yang sama di blok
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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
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
    plugins: [],
};
