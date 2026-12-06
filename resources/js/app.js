import './bootstrap';

import Alpine from 'alpinejs';

// Alpine 3 (dipin di package.json). Livewire 3 memakai window.Alpine
// kalau sudah ada — jadi @livewireScripts di layout memakai instance
// ini pada halaman yang memuat build Vite; pada halaman yang tidak
// memuat @vite (semua layout saat ini memakai Tailwind lewat CDN),
// Livewire memuat Alpine bawaannya sendiri.
window.Alpine = Alpine;

Alpine.start();
