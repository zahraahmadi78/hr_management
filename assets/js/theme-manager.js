// Theme Manager - Handles dark/light mode switching with persistence
class ThemeManager {
    constructor() {
        this.currentTheme = this.getStoredTheme() || 'light';
        this.init();
    }

    // Initialize theme manager
    init() {
        // Apply stored theme on page load
        this.applyTheme(this.currentTheme);
        
        // Add theme toggle buttons if they don't exist
        this.addThemeToggles();
        
        // Set up event listeners
        this.setupEventListeners();
    }

    // Get theme from localStorage
    getStoredTheme() {
        return localStorage.getItem('theme') || 'light';
    }

    // Store theme in localStorage
    storeTheme(theme) {
        localStorage.setItem('theme', theme);
    }

    // Apply theme to document
    applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        this.currentTheme = theme;
        this.storeTheme(theme);
        this.updateToggleButtons(theme);
        
        // Dispatch custom event for chart updates
        const event = new CustomEvent('themeChanged', {
            detail: { theme: theme }
        });
        document.dispatchEvent(event);
    }

    // Switch to light mode
    switchToLight() {
        this.applyTheme('light');
    }

    // Switch to dark mode
    switchToDark() {
        this.applyTheme('dark');
    }

    // Toggle between light and dark
    toggleTheme() {
        const newTheme = this.currentTheme === 'light' ? 'dark' : 'light';
        this.applyTheme(newTheme);
    }

    // Update toggle button states
    updateToggleButtons(theme) {
        const lightBtn = document.getElementById('lightBtn');
        const darkBtn = document.getElementById('darkBtn');
        
        if (lightBtn && darkBtn) {
            lightBtn.classList.toggle('active', theme === 'light');
            darkBtn.classList.toggle('active', theme === 'dark');
        }
    }

    // Add theme toggle buttons if they don't exist
    addThemeToggles() {
        // Check if theme toggles already exist
        if (document.getElementById('lightBtn') && document.getElementById('darkBtn')) {
            return;
        }

        // Find a good place to add theme toggles
        let container = null;
        
        // Try to find existing theme toggle container
        container = document.querySelector('.theme-toggle-container');
        
        // If not found, try to find sidebar
        if (!container) {
            container = document.querySelector('.sidebar');
        }
        
        // If not found, try to find navbar
        if (!container) {
            container = document.querySelector('.navbar-nav');
        }
        
        // If still not found, create a new container in the header
        if (!container) {
            const header = document.querySelector('header') || document.querySelector('.navbar') || document.body;
            container = document.createElement('div');
            container.className = 'theme-toggle-container d-flex gap-2 align-items-center ms-auto';
            header.appendChild(container);
        }

        // Create theme toggle buttons
        const lightBtn = document.createElement('button');
        lightBtn.id = 'lightBtn';
        lightBtn.className = 'btn btn-light btn-sm theme-toggle';
        lightBtn.innerHTML = '<i class="fa-solid fa-sun"></i> Light';
        
        const darkBtn = document.createElement('button');
        darkBtn.id = 'darkBtn';
        darkBtn.className = 'btn btn-dark btn-sm theme-toggle';
        darkBtn.innerHTML = '<i class="fa-solid fa-moon"></i> Dark';

        // Add buttons to container
        container.appendChild(lightBtn);
        container.appendChild(darkBtn);
        
        // Update button states
        this.updateToggleButtons(this.currentTheme);
    }

    // Set up event listeners
    setupEventListeners() {
        // Use event delegation for theme toggle buttons
        document.addEventListener('click', (e) => {
            if (e.target.closest('#lightBtn')) {
                this.switchToLight();
            } else if (e.target.closest('#darkBtn')) {
                this.switchToDark();
            }
        });

        // Listen for theme changes from other sources
        window.addEventListener('storage', (e) => {
            if (e.key === 'theme') {
                this.applyTheme(e.newValue || 'light');
            }
        });
    }
}

// Initialize theme manager when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.themeManager = new ThemeManager();
});

// Also initialize immediately if DOM is already loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        window.themeManager = new ThemeManager();
    });
} else {
    window.themeManager = new ThemeManager();
} 