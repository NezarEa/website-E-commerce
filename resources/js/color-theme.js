// Color theme functionality for admin panel
class ColorTheme {
    constructor() {
        this.init();
    }

    init() {
        this.setupTheme();
        this.setupToggle();
    }

    setupTheme() {
        const savedTheme = localStorage.getItem('admin-color-theme');
        if (savedTheme) {
            this.applyTheme(savedTheme);
        } else {
            this.applyTheme('emerald');
        }
    }

    setupToggle() {
        const toggle = document.getElementById('colorThemeToggle');
        const menu = document.getElementById('colorThemeMenu');
        
        if (toggle) {
            toggle.addEventListener('click', (e) => {
                e.stopPropagation();
                menu.classList.toggle('hidden');
            });
        }

        // Close menu when clicking outside
        document.addEventListener('click', () => {
            if (menu) {
                menu.classList.add('hidden');
            }
        });

        // Prevent menu from closing when clicking inside
        if (menu) {
            menu.addEventListener('click', (e) => {
                e.stopPropagation();
            });
        }
    }

    applyTheme(theme) {
        const root = document.documentElement;
        
        // Remove existing theme classes
        root.classList.remove('theme-emerald', 'theme-violet', 'theme-rose', 'theme-amber', 'theme-sky');
        
        // Add new theme class
        root.classList.add(`theme-${theme}`);
        
        // Save preference
        localStorage.setItem('admin-color-theme', theme);
        
        // Update CSS variables for the theme
        this.updateThemeVariables(theme);
    }

    updateThemeVariables(theme) {
        const root = document.documentElement;
        const themes = {
            emerald: {
                primary: 'from-emerald-500 to-teal-600',
                primaryHover: 'hover:from-emerald-600 hover:to-teal-700',
                accent: 'emerald',
                light: 'from-emerald-50 to-teal-50'
            },
            violet: {
                primary: 'from-violet-500 to-purple-600',
                primaryHover: 'hover:from-violet-600 hover:to-purple-700',
                accent: 'violet',
                light: 'from-violet-50 to-purple-50'
            },
            rose: {
                primary: 'from-rose-500 to-pink-600',
                primaryHover: 'hover:from-rose-600 hover:to-pink-700',
                accent: 'rose',
                light: 'from-rose-50 to-pink-50'
            },
            amber: {
                primary: 'from-amber-500 to-orange-600',
                primaryHover: 'hover:from-amber-600 hover:to-orange-700',
                accent: 'amber',
                light: 'from-amber-50 to-orange-50'
            },
            sky: {
                primary: 'from-sky-500 to-blue-600',
                primaryHover: 'hover:from-sky-600 hover:to-blue-700',
                accent: 'sky',
                light: 'from-sky-50 to-blue-50'
            }
        };

        const selectedTheme = themes[theme] || themes.emerald;
        
        // You can use these variables in your CSS if needed
        root.style.setProperty('--theme-primary', selectedTheme.primary);
        root.style.setProperty('--theme-primary-hover', selectedTheme.primaryHover);
        root.style.setProperty('--theme-accent', selectedTheme.accent);
        root.style.setProperty('--theme-light', selectedTheme.light);
    }
}

// Global function for button onclick handlers
window.setColorTheme = function(theme) {
    if (window.colorThemeInstance) {
        window.colorThemeInstance.applyTheme(theme);
    }
};

// Initialize color theme
document.addEventListener('DOMContentLoaded', () => {
    window.colorThemeInstance = new ColorTheme();
});
