const STORAGE_KEY = "theme";

/**
 * Lit le thème enregistré, ou null si aucun choix n'a été fait.
 *
 * @returns {"dark"|"light"|null}
 */
function readSavedTheme() {
  try {
    const saved = localStorage.getItem(STORAGE_KEY);
    return saved === "dark" || saved === "light" ? saved : null;
  } catch (error) {
    // Stockage indisponible (navigation privée, cookies bloqués)
    console.error(error);
    return null;
  }
}

/**
 * Enregistre le thème choisi.
 *
 * @param {"dark"|"light"} theme
 * @returns {void}
 */
function saveTheme(theme) {
  try {
    localStorage.setItem(STORAGE_KEY, theme);
  } catch (error) {
    // Le thème s'appliquera quand même, il ne sera juste pas mémorisé
    console.error(error);
  }
}

const buttons = document.querySelectorAll(".theme-toggle");

/**
 * Applique un thème à la page et met les boutons à jour.
 *
 * @param {"dark"|"light"} theme
 * @returns {void}
 */
function applyTheme(theme) {
  document.body.classList.toggle("dark", theme === "dark");

  for (const button of buttons) {
    button.setAttribute("aria-pressed", String(theme === "dark"));
    button.setAttribute(
      "aria-label",
      theme === "dark" ? "Passer au thème clair" : "Passer au thème sombre",
    );
  }
}

let theme =
  readSavedTheme() ??
  (matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light");
applyTheme(theme);

for (const button of buttons) {
  button.addEventListener("click", () => {
    theme = theme === "dark" ? "light" : "dark";
    applyTheme(theme);
    saveTheme(theme);
  });
}
