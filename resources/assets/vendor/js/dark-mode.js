/**
 * Dark Mode Manager
 * Handles switching between light and dark mode with localStorage persistence
 */

class DarkModeManager {
  constructor() {
    this.STORAGE_KEY = 'theme-mode';
    this.DARK_MODE_CLASS = 'dark-mode';
    this.DARK_MODE_ATTR = 'data-theme';
    this.DARK_MODE_VALUE = 'dark';
    this.TRANSITIONING_CLASS = 'theme-transitioning';
    this.TRANSITION_DURATION = 300; // ms - matches CSS $theme-transition-duration
    this._transitionTimer = null;
    
    this.init();
  }

  /**
   * Initialize dark mode based on saved preference or system preference
   */
  init() {
    const savedTheme = this.getSavedTheme();
    const prefersDark = this.getSystemPreference();
    
    const isDarkMode = savedTheme === 'dark' || (savedTheme === null && prefersDark);
    
    // Apply immediately without transitions on page load
    if (isDarkMode) {
      this._applyDark();
    } else {
      this._applyLight();
    }
  }

  /**
   * Get saved theme from localStorage
   * @returns {string|null} 'dark' | 'light' | null
   */
  getSavedTheme() {
    return localStorage.getItem(this.STORAGE_KEY);
  }

  /**
   * Get system preference for dark mode
   * @returns {boolean}
   */
  getSystemPreference() {
    return window.matchMedia('(prefers-color-scheme: dark)').matches;
  }

  /**
   * Apply dark mode classes/attributes (no transition, no event)
   */
  _applyDark() {
    document.documentElement.classList.add(this.DARK_MODE_CLASS);
    document.documentElement.setAttribute(this.DARK_MODE_ATTR, this.DARK_MODE_VALUE);
  }

  /**
   * Apply light mode classes/attributes (no transition, no event)
   */
  _applyLight() {
    document.documentElement.classList.remove(this.DARK_MODE_CLASS);
    document.documentElement.removeAttribute(this.DARK_MODE_ATTR);
  }

  /**
   * Start a smooth theme transition with the transitioning class
   */
  _startTransition() {
    // Clear any pending timer from a previous rapid toggle
    if (this._transitionTimer) {
      clearTimeout(this._transitionTimer);
    }
    document.documentElement.classList.add(this.TRANSITIONING_CLASS);
  }

  /**
   * End the smooth theme transition after CSS completes
   */
  _endTransition() {
    this._transitionTimer = setTimeout(() => {
      document.documentElement.classList.remove(this.TRANSITIONING_CLASS);
      this._transitionTimer = null;
    }, this.TRANSITION_DURATION);
  }

  /**
   * Enable dark mode with smooth transition
   */
  enableDarkMode() {
    this._startTransition();
    // Apply on next frame so the transitioning class is painted first
    requestAnimationFrame(() => {
      this._applyDark();
      localStorage.setItem(this.STORAGE_KEY, 'dark');
      document.dispatchEvent(new CustomEvent('darkModeToggled', { detail: { isDark: true } }));
      this._endTransition();
    });
  }

  /**
   * Disable dark mode (enable light mode) with smooth transition
   */
  disableDarkMode() {
    this._startTransition();
    requestAnimationFrame(() => {
      this._applyLight();
      localStorage.setItem(this.STORAGE_KEY, 'light');
      document.dispatchEvent(new CustomEvent('darkModeToggled', { detail: { isDark: false } }));
      this._endTransition();
    });
  }

  /**
   * Toggle dark mode
   */
  toggle() {
    if (this.isDarkMode()) {
      this.disableDarkMode();
    } else {
      this.enableDarkMode();
    }
  }

  /**
   * Check if dark mode is currently enabled
   * @returns {boolean}
   */
  isDarkMode() {
    return document.documentElement.classList.contains(this.DARK_MODE_CLASS);
  }

  /**
   * Set theme explicitly
   * @param {string} theme 'dark' or 'light'
   */
  setTheme(theme) {
    if (theme === 'dark') {
      this.enableDarkMode();
    } else if (theme === 'light') {
      this.disableDarkMode();
    }
  }
}

// Initialize dark mode manager when DOM is ready
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', () => {
    window.darkModeManager = new DarkModeManager();
    setupDarkModeToggleButton();
  });
} else {
  window.darkModeManager = new DarkModeManager();
  setupDarkModeToggleButton();
}

/**
 * Setup dark mode toggle button
 */
function setupDarkModeToggleButton() {
  const toggleButton = document.getElementById('darkModeToggle');
  
  if (!toggleButton) return;

  // Avoid first-render animation jump when syncing the saved theme state.
  toggleButton.classList.add('is-initializing');

  // Update button icon on page load
  updateToggleButtonUI();

  requestAnimationFrame(() => {
    toggleButton.classList.remove('is-initializing');
  });

  // Handle toggle button click
  toggleButton.addEventListener('click', function() {
    window.darkModeManager.toggle();
  });

  // Listen for theme changes from other tabs/windows
  document.addEventListener('darkModeToggled', updateToggleButtonUI);
}

/**
 * Update toggle button UI based on current theme
 */
function updateToggleButtonUI() {
  const toggleButton = document.getElementById('darkModeToggle');
  if (!toggleButton) return;

  const isDark = window.darkModeManager.isDarkMode();

  toggleButton.classList.toggle('is-dark', isDark);
  toggleButton.setAttribute('aria-checked', isDark ? 'true' : 'false');
  toggleButton.title = isDark ? 'Switch to light mode' : 'Switch to dark mode';
}
