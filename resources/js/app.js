import '../css/app.css';

// که Alpine.js کاروئ
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// د dark mode مدیریت
window.utils = {
    toggleDarkMode() {
        const html = document.documentElement;
        const isDark = html.classList.toggle('dark');
        localStorage.setItem('dark-mode', isDark);
        return isDark;
    },

    initDarkMode() {
        const darkMode = localStorage.getItem('dark-mode');
        const html = document.documentElement;

        // یوازې که user په صراحت dark mode غوښتی وي
        if (darkMode === 'true') {
            html.classList.add('dark');
        } else {
            // Default: light mode
            html.classList.remove('dark');
            localStorage.setItem('dark-mode', 'false');
        }
    }
};

// په DOM load کې dark mode initialize کول
document.addEventListener('DOMContentLoaded', function() {
    window.utils.initDarkMode();
});
