(() => {
  const root = document.documentElement;
  const themeButtons = document.querySelectorAll("[data-theme-toggle]");
  const icon = document.querySelector("[data-theme-icon]");
  const savedTheme = (() => {
    try { return localStorage.getItem("daydev-theme"); } catch { return null; }
  })();
  const prefersDark = window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches;
  const initialTheme = savedTheme || (prefersDark ? "dark" : "light");

  function setTheme(theme) {
    root.dataset.theme = theme;
    const isDark = theme === "dark";
    if (icon) icon.textContent = isDark ? "☀" : "☾";
    themeButtons.forEach((button) => {
      button.setAttribute("aria-label", isDark ? "Aktifkan tema terang" : "Aktifkan tema gelap");
      button.setAttribute("aria-pressed", String(isDark));
    });
    try { localStorage.setItem("daydev-theme", theme); } catch { /* Storage may be unavailable for local files. */ }
  }

  setTheme(initialTheme);
  themeButtons.forEach((button) => {
    button.addEventListener("click", () => setTheme(root.dataset.theme === "dark" ? "light" : "dark"));
  });

  document.querySelectorAll(".mobile-panel a").forEach((link) => {
    link.addEventListener("click", () => {
      const menu = link.closest(".mobile-menu");
      if (menu) menu.open = false;
    });
  });

  document.querySelectorAll("[data-year]").forEach((element) => {
    element.textContent = String(new Date().getFullYear());
  });
})();