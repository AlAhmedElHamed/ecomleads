// Theme management and system theme detection
document.addEventListener('DOMContentLoaded', () => {
    const themeManager = {
        init() {
            this.setupSystemThemeDetection();
            this.setupThemeListeners();
            this.applyTheme();
        },

        setupSystemThemeDetection() {
            const darkModeMediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
            darkModeMediaQuery.addEventListener('change', (e) => {
                if (this.getUseSystemTheme()) {
                    this.applyTheme(e.matches ? 'dark' : 'light');
                }
            });
        },

        setupThemeListeners() {
            window.addEventListener('theme-updated', (event) => {
                const { theme, useSystemTheme } = event.detail;
                localStorage.setItem('useSystemTheme', useSystemTheme);
                
                if (useSystemTheme) {
                    const isDarkMode = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    this.applyTheme(isDarkMode ? 'dark' : 'light');
                } else {
                    this.applyTheme(theme);
                }
            });
        },

        getUseSystemTheme() {
            return localStorage.getItem('useSystemTheme') === 'true';
        },

        applyTheme(theme = null) {
            if (!theme) {
                if (this.getUseSystemTheme()) {
                    const isDarkMode = window.matchMedia('(prefers-color-scheme: dark)').matches;
                    theme = isDarkMode ? 'dark' : 'light';
                } else {
                    theme = localStorage.getItem('theme') || 'light';
                }
            }

            const root = document.documentElement;
            const isDark = theme === 'dark';

            // Apply theme class
            root.classList.remove('light', 'dark');
            root.classList.add(theme);

            // Update meta theme-color
            document.querySelector('meta[name="theme-color"]')?.setAttribute(
                'content',
                isDark ? '#111827' : '#ffffff'
            );

            // Store theme
            localStorage.setItem('theme', theme);
        }
    };

    themeManager.init();
});
