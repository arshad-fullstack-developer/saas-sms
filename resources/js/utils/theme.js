// Global theme management utility - Updated for server-based themes
export const applyGlobalTheme = (themeSettings) => {
  if (!themeSettings) return;
  
  const root = document.documentElement;
  
  // Apply all theme colors from server
  if (themeSettings.primary_color) {
    root.style.setProperty('--primary-color', themeSettings.primary_color);
  }
  if (themeSettings.secondary_color) {
    root.style.setProperty('--secondary-color', themeSettings.secondary_color);
    root.style.setProperty('--primary-color-light', themeSettings.secondary_color);
  }
  if (themeSettings.accent_color) {
    root.style.setProperty('--accent-color', themeSettings.accent_color);
    root.style.setProperty('--primary-color-dark', themeSettings.accent_color);
  }
  if (themeSettings.background_color) {
    root.style.setProperty('--background-color', themeSettings.background_color);
    root.style.setProperty('--primary-color-10', themeSettings.background_color + '20');
    root.style.setProperty('--primary-color-20', themeSettings.background_color + '40');
  }
  if (themeSettings.text_color) {
    root.style.setProperty('--text-color', themeSettings.text_color);
  }
  
  // Dispatch custom event for other components
  window.dispatchEvent(new CustomEvent('themeChanged', {
    detail: { 
      primaryColor: themeSettings.primary_color,
      secondaryColor: themeSettings.secondary_color,
      accentColor: themeSettings.accent_color
    }
  }));
};

// Legacy function for backward compatibility - now uses server theme
export const applyLegacyTheme = (primaryColor) => {
  if (!primaryColor) return;
  
  // Only update primary color for legacy compatibility
  document.documentElement.style.setProperty('--primary-color', primaryColor);
  
  // Update localStorage for legacy support
  localStorage.setItem('theme-primary-color', primaryColor);
  
  // Dispatch custom event
  window.dispatchEvent(new CustomEvent('themeChanged', {
    detail: { primaryColor, secondaryColor: primaryColor, accentColor: primaryColor }
  }));
};

// Get current theme from localStorage (legacy support)
export const getCurrentTheme = () => {
  return {
    primary: localStorage.getItem('theme-primary-color') || '#8B5CF6',
    secondary: localStorage.getItem('theme-secondary-color') || '#A78BFA',
    accent: localStorage.getItem('theme-accent-color') || '#C4B5FD',
  };
};

// Initialize theme on page load - now handled by LandlordLayout and TenantLayout
export const initializeTheme = () => {
  // This function is now handled by the LandlordLayout and TenantLayout components
  // which receive server-provided theme data via Inertia
  console.log('Theme initialization now handled by LandlordLayout and TenantLayout');
};
