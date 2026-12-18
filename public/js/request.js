/** Erreur levée lorsqu'une requête échoue, quelle qu'en soit la cause. */
export class RequestError extends Error {}

/**
 * Construit une URL en y ajoutant des paramètres de requête.
 * Les valeurs vides sont ignorées.
 *
 * @param {string} path
 * @param {Object} params
 * @returns {URL}
 */
export function buildUrl(path, params = {}) {
  const url = new URL(path, location.origin);

  for (const [key, value] of Object.entries(params)) {
    if (value !== "" && value !== null && value !== undefined) {
      url.searchParams.set(key, value);
    }
  }

  return url;
}

/**
 * Envoie une requête et retourne la réponse JSON.
 *
 * @param {string|URL} url
 * @param {Object} options
 * @returns {Promise<any>}
 * @throws {RequestError}
 */
export async function requestJson(url, options = {}) {
  let response;

  try {
    response = await fetch(url, options);
  } catch {
    throw new RequestError("Impossible de communiquer avec le serveur.");
  }

  if (!response.ok) {
    throw new RequestError(
      `Le serveur a répondu avec une erreur (${response.status}).`,
    );
  }

  try {
    return await response.json();
  } catch {
    throw new RequestError("La réponse du serveur est invalide.");
  }
}
