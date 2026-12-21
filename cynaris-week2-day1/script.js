/**
 * Cynaris Internship — Week 2 Day 1: CSS Advanced
 * Minimal JavaScript strictly responsible for toggling the light/dark theme.
 * All visual styling and transitions are handled via CSS custom properties.
 */

const THEME_STORAGE_KEY = "cynaris-week2-day1-theme";
const root = document.documentElement;
const themeToggle = document.getElementById("themeToggle");
const themeLabel = document.getElementById("themeLabel");

/**
 * Safely reads a saved theme preference if storage is available.
 * Defaults strictly to "light" so light theme is always the initial state.
 */
function readSavedTheme() {
  try {
    const saved = window.localStorage.getItem(THEME_STORAGE_KEY);
    return saved === "dark" ? "dark" : "light";
  } catch {
    return "light";
  }
}

/**
 * Safely persists the selected theme when the user toggles it.
 */
function saveTheme(theme) {
  try {
    window.localStorage.setItem(THEME_STORAGE_KEY, theme);
  } catch {
    // Ignore storage errors in restricted browsing contexts.
  }
}

/**
 * Applies the theme attribute to <html> and syncs accessible button state.
 */
function applyTheme(theme) {
  const isDark = theme === "dark";
  root.setAttribute("data-theme", theme);

  if (themeToggle) {
    themeToggle.setAttribute("aria-pressed", String(isDark));
    themeToggle.setAttribute(
      "aria-label",
      isDark ? "Switch to light theme" : "Switch to dark theme"
    );
  }

  if (themeLabel) {
    themeLabel.textContent = isDark ? "Light" : "Dark";
  }
}

// Initialize using saved user preference (default: light).
applyTheme(readSavedTheme());

if (themeToggle) {
  themeToggle.addEventListener("click", () => {
    const currentTheme = root.getAttribute("data-theme");
    const nextTheme = currentTheme === "dark" ? "light" : "dark";
    applyTheme(nextTheme);
    saveTheme(nextTheme);
  });
}
