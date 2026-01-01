/**
 * Theme Management
 * Handles light/dark mode toggle with localStorage persistence
 */

(function() {
    'use strict';

    const STORAGE_KEY = 'qwirkle-theme';

    // Initialize theme on page load
    function initTheme() {
        const savedTheme = localStorage.getItem(STORAGE_KEY);
        let theme;

        if (savedTheme) {
            theme = savedTheme;
        } else {
            // Check system preference
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            theme = prefersDark ? 'dark' : 'light';
        }

        applyTheme(theme);
    }

    // Apply theme to document
    function applyTheme(theme) {
        if (theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
        localStorage.setItem(STORAGE_KEY, theme);
        updateThemeIcon(theme);
    }

    // Get current theme
    function getCurrentTheme() {
        return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
    }

    // Toggle theme
    function toggleTheme() {
        const currentTheme = getCurrentTheme();
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        applyTheme(newTheme);

        // Haptic feedback if supported
        if (navigator.vibrate) {
            navigator.vibrate(20);
        }
    }

    // Update theme toggle icon
    function updateThemeIcon(theme) {
        const icon = document.getElementById('theme-icon');
        if (icon) {
            if (theme === 'dark') {
                // Simple sun icon (fully filled)
                icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="4"/><rect x="11" y="1" width="2" height="4" rx="1"/><rect x="11" y="19" width="2" height="4" rx="1"/><rect x="1" y="11" width="4" height="2" rx="1"/><rect x="19" y="11" width="4" height="2" rx="1"/><rect x="4.93" y="4.93" width="2" height="4" rx="1" transform="rotate(45 5.93 6.93)"/><rect x="17.07" y="4.93" width="2" height="4" rx="1" transform="rotate(-45 18.07 6.93)"/><rect x="4.93" y="17.07" width="2" height="4" rx="1" transform="rotate(-45 5.93 19.07)"/><rect x="17.07" y="17.07" width="2" height="4" rx="1" transform="rotate(45 18.07 19.07)"/></svg>';
            } else {
                // Simple moon icon
                icon.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>';
            }
        }
    }

    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTheme);
    } else {
        initTheme();
    }

    // Expose toggle function globally
    window.toggleTheme = toggleTheme;
})();
