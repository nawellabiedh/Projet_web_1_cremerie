/**
 * Affiche un message dans un conteneur, en remplaçant le précédent.
 *
 * @param {HTMLElement} container
 * @param {string} text
 * @param {"success"|"error"} type
 * @returns {void}
 */
export function showMessage(container, text, type = "success") {
  clearMessage(container);

  const message = document.createElement("p");
  message.textContent = text;
  message.classList.add("message", `message--${type}`);
  message.setAttribute("role", type === "error" ? "alert" : "status");

  container.append(message);
}

/**
 * Retire le message affiché dans un conteneur, s'il y en a un.
 *
 * @param {HTMLElement} container
 * @returns {void}
 */
export function clearMessage(container) {
  container.querySelector(".message")?.remove();
}
