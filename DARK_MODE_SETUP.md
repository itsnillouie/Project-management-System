# Dark Mode Implementation Guide

## Files Created/Modified

1. **_bootstrap-extended/_variables.scss** - Enabled `$enable-dark-mode: true` and added dark color variables
2. **_dark-mode.scss** - Complete dark mode stylesheet with component styles
3. **core.scss** - Added dark mode import
4. **dark-mode.js** - JavaScript manager for theme toggling

## How to Use

### 1. Include JavaScript in Your Layout

Add this to your main layout file (e.g., `resources/views/layouts/app.blade.php` or `resources/views/layouts/main.blade.php`):

```html
<!-- At the end of your <body> or <head> -->
<script src="{{ asset('assets/vendor/js/dark-mode.js') }}"></script>
```

### 2. Create a Dark Mode Toggle Button

Add a button to your navbar or settings:

```html
<!-- Simple Toggle Button -->
<button id="darkModeToggle" class="btn btn-sm btn-outline-secondary">
  <i class="fas fa-moon"></i> <!-- Use your preferred icon -->
</button>

<script>
  document.getElementById('darkModeToggle').addEventListener('click', function() {
    window.darkModeManager.toggle();
    // Update button icon/text if desired
    updateToggleButtonUI();
  });

  function updateToggleButtonUI() {
    const isDark = window.darkModeManager.isDarkMode();
    const btn = document.getElementById('darkModeToggle');
    if (isDark) {
      btn.innerHTML = '<i class="fas fa-sun"></i>';
      btn.title = 'Light Mode';
    } else {
      btn.innerHTML = '<i class="fas fa-moon"></i>';
      btn.title = 'Dark Mode';
    }
  }

  // Initialize button state on page load
  updateToggleButtonUI();

  // Listen for theme changes from other tabs/windows
  document.addEventListener('darkModeToggled', updateToggleButtonUI);
</script>
```

### 3. Alternative: Using Select/Dropdown

```html
<select id="themeSelector" class="form-select form-select-sm">
  <option value="light">Light Mode</option>
  <option value="dark">Dark Mode</option>
</select>

<script>
  const selector = document.getElementById('themeSelector');
  
  // Set initial value
  selector.value = window.darkModeManager.isDarkMode() ? 'dark' : 'light';
  
  // Handle change
  selector.addEventListener('change', function(e) {
    window.darkModeManager.setTheme(e.target.value);
  });

  // Update on other changes
  document.addEventListener('darkModeToggled', function() {
    selector.value = window.darkModeManager.isDarkMode() ? 'dark' : 'light';
  });
</script>
```

## Features

- ✅ **Automatic Detection**: Respects system preference if no saved preference exists
- ✅ **Persistent Storage**: Saves user choice in localStorage
- ✅ **Real-time Toggle**: Instantly switches between themes
- ✅ **Custom Events**: Dispatches `darkModeToggled` event for other scripts to listen
- ✅ **Comprehensive Styling**: All Bootstrap components styled for dark mode
- ✅ **Easy Integration**: Single class/attribute controls the entire theme

## Dark Mode Colors

The stylesheet includes dark mode versions for:
- Background & text colors
- Cards & containers
- Form inputs & controls
- Tables
- Buttons
- Navbar & navigation
- Pagination
- Dropdowns
- Alerts
- Code blocks

## Customization

To customize dark mode colors, edit `_dark-mode.scss`:

```scss
$dark-bg: #1a1a1a;              // Main background
$dark-text: #e8e8e8;            // Main text color
$dark-card-bg: #252525;         // Card backgrounds
$dark-input-bg: #2a2a2a;        // Input backgrounds
$dark-border: rgba(255, 255, 255, 0.12); // Border color
$dark-hover-bg: #333333;        // Hover backgrounds
$dark-muted-text: #a0a0a0;      // Secondary text
```

## Browser Compatibility

- Works on all modern browsers (Chrome, Firefox, Safari, Edge)
- Falls back to light mode on older browsers
- localStorage support required for persistence

## API Reference

```javascript
// Get dark mode manager instance
window.darkModeManager

// Methods:
window.darkModeManager.toggle()          // Toggle between light/dark
window.darkModeManager.isDarkMode()      // Check current theme
window.darkModeManager.enableDarkMode()  // Force dark mode
window.darkModeManager.disableDarkMode() // Force light mode
window.darkModeManager.setTheme('dark')  // Set theme explicitly
window.darkModeManager.getSavedTheme()   // Get saved preference
window.darkModeManager.getSystemPreference() // Check system preference
```

## Testing

Test in browser console:
```javascript
// Toggle dark mode
window.darkModeManager.toggle();

// Check current state
console.log(window.darkModeManager.isDarkMode());

// Set specific theme
window.darkModeManager.setTheme('dark');
```
