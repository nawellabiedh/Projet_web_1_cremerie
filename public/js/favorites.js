/**
 * Ajout et retrait des favoris, sans rechargement complet.
 *
 * Chaque bouton est dans un formulaire qui fonctionne déjà sans JavaScript :
 * le serveur traite l'envoi puis redirige. Ce module intercepte l'envoi et
 * ne met à jour que le bouton concerné.
 *
 * L'écouteur est posé sur le document : les cartes recréées par la recherche
 * fonctionnent sans qu'il faille rebrancher quoi que ce soit.
 */

import { requestJson, RequestError } from "./request.js";
import { showMessage } from "./message.js";

/**
 * Retourne le conteneur où afficher le message lié à un formulaire.
 *
 * @param {HTMLFormElement} form
 * @returns {HTMLElement}
 */
function messageTarget(form) {
    const selector = form.dataset.messageTarget;

    return (selector && document.querySelector(selector)) || form;
}

/**
 * Envoie la demande au serveur et met le bouton à jour.
 *
 * @param {HTMLFormElement} form
 * @returns {Promise<void>}
 */
async function toggleFavorite(form) {
    const button = form.querySelector("button");
    button.disabled = true;

    try {
        const data = await requestJson(form.action, {
            method: "POST",
            headers: { Accept: "application/json" },
        });

        button.textContent = data.favorite ? "Retirer des favoris" : "Ajouter aux favoris";
        showMessage(messageTarget(form), data.message, "success");
    } catch (error) {
        const message = error instanceof RequestError
            ? "L’opération a échoué. Veuillez réessayer."
            : error.message;

        showMessage(messageTarget(form), message, "error");
        console.error(error);
    }

    button.disabled = false;
}

document.addEventListener("submit", (event) => {
    const form = event.target.closest(".favorite-form");

    if (!form) {
        return;
    }

    event.preventDefault();
    toggleFavorite(form);
});