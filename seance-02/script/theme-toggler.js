const button = document.getElementById("theme-switch");
const icon = document.getElementById("theme-icon");
const html = document.documentElement;

function syncThemeUI(theme) {
  const isDark = theme === "dark";
  html.setAttribute("data-bs-theme", theme);
  icon.className = isDark ? "bi bi-sun-fill" : "bi bi-moon-fill";
}

syncThemeUI(html.getAttribute("data-bs-theme") === "dark" ? "dark" : "light");

button?.addEventListener("click", () => {
  const current = html.getAttribute("data-bs-theme") === "dark" ? "dark" : "light";
  syncThemeUI(current === "dark" ? "light" : "dark");
});