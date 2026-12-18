class RequestError extends Error {}
class ValidationError extends Error {}

/** Entry point */
function main() {
  const passwordEl = document.querySelector("#password");
  const hintEl = document.querySelector(".register-form__hint");

  if (passwordEl === null || hintEl === null) {
    return;
  }
  
  const fieldEl = passwordEl.closest(".register-form__field");
  if (fieldEl === null) {
    return;
  }

  const feedbackEl = createFeedbackElement();

  const serverError = fieldEl.querySelector(".register-form__error");
  if (serverError !== null) {
    feedbackEl.textContent = serverError.textContent;
    serverError.remove();
  }

  fieldEl.appendChild(feedbackEl);
  
  passwordEl.addEventListener("blur", async () => {
    const password = passwordEl.value;

    if (password === "") {
      feedbackEl.textContent = "";
      return;
    }

    try {
      await checkPassword(password);
      feedbackEl.textContent = "Mot de passe valide";
    } catch (error) {
      switch (true) {
        case error instanceof ValidationError:
          feedbackEl.textContent = error.message;
          break;
        case error instanceof RequestError:
          feedbackEl.textContent =
            "Vérification indisponible. Vous pouvez quand même soumettre le formulaire.";
          console.error(error);
          break;
        default:
          throw error;
      }
    }
  });
}

main();

/**
 * Dynamically creates the container for the password validation messages.
 * @returns {HTMLParagraphElement}
 */
function createFeedbackElement() {
  const p = document.createElement("p");
  p.className = "password-feedback register-form__error";
  return p;
}

/**
 * Sends the password to the server and returns the validation message.
 * @param {string} password
 * @returns {Promise<void>}
 * @throws {RequestError}
 * @throws {ValidationError}
 */
async function checkPassword(password) {
  let response;
  try {
    // TEMPORAIRE
    const url = new URL(
      "/projet_cremerie/api/account/password/validate",
      window.location.origin,
    );
    response = await fetch(url, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
      },
      body: JSON.stringify({ password }),
    });
  } catch {
    throw new RequestError("Impossible de communiquer avec le serveur.");
  }

  if (response.status === 422) {
    let data;
    try {
      data = await response.json();
    } catch {
      throw new RequestError("Le serveur n'a pas retourné un JSON valide.");
    }
    if (data && data.field_errors && data.field_errors.password) {
      throw new ValidationError(data.field_errors.password); 
    }
  }

  if (!response.ok) {
    throw new RequestError(`Erreur HTTP: ${response.status}`);
  }
}
