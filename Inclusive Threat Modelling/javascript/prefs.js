(function () {
  const KEY = "hp_prefs";

  function applyPrefs(prefs) {
    // Text size
    const size = prefs.textSize || 100;
    document.documentElement.style.fontSize = size + "%";

    // body-based classes (only if body is available yet)
    if (document.body) {
      document.body.classList.toggle("reduced-motion", !!prefs.reducedMotion);
      document.body.classList.toggle("high-contrast", !!prefs.highContrast);
    }
  }

  function loadPrefs() {
    try {
      return JSON.parse(localStorage.getItem(KEY) || "{}");
    } catch (e) {
      return {};
    }
  }

  const prefs = loadPrefs();

  // Apply immediately (font-size always works)
  applyPrefs(prefs);

  // If body isn't ready yet, re-apply once DOM is ready
  document.addEventListener("DOMContentLoaded", () => {
    applyPrefs(prefs);
  });

  // Expose helpers for pages that need UI controls (Account page)
  window.HP_PREFS = {
    KEY,
    loadPrefs,
    applyPrefs,
    savePrefs: function (newPrefs) {
      localStorage.setItem(KEY, JSON.stringify(newPrefs));
      applyPrefs(newPrefs);
    }
  };
})();
