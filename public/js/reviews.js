class RequestError extends Error {}
/** Entry point */
function main() {
  const reviewLink = document.querySelector('a[href$="/reviews/create"]');
  if (!reviewLink) return;
  reviewLink.addEventListener("click", (event) => {
    event.preventDefault();
    const shopId = getShopId(reviewLink.href);
    const form = createForm();
    form.addEventListener("submit", async (event) => {
      event.preventDefault();

      const oldMessage = form.querySelector("[role='status']");
      if(oldMessage !== null) oldMessage.remove();
      
      const formData = new FormData(form);
      const payload = new URLSearchParams(formData);
      try {
        await sendReview(shopId, payload);
        form.replaceWith(createMessage("Avis publié avec succès!"))
      } catch (error) {
        form.append(createMessage("Impossible de publier l'avis"))
        console.error( error);
        
      }
    });
    reviewLink.replaceWith(form);
  });
}

main();

/**
 * Creates a review form (rating + text) ready to be inserted into the page.
 * @returns {HTMLFormElement}
 */
function createForm() {
  const form = document.createElement("form");
  const select = document.createElement("select");
  form.classList.add("form_details-avis")
  select.name = "rating";
  select.required = true;
  select.classList.add("select_rating");

  // Une option vide en premier force "required" à exiger un vrai choix,
  // plutôt que de présélectionner "5" par défaut
  const optionsData = [
    { value: "", text: "Choisir une note" },
    { value: "5", text: "5 - Excellent" },
    { value: "4", text: "4 - Très bon" },
    { value: "3", text: "3 - Moyen" },
    { value: "2", text: "2 - Mauvais" },
    { value: "1", text: "1 - Très mauvais" },
  ];

  for (const data of optionsData) {
    const option = document.createElement("option");
    option.value = data.value;
    option.textContent = data.text;
    select.appendChild(option);
  }
  const textarea = document.createElement("textarea");
  textarea.name = "text";
  textarea.rows = 8;
  textarea.placeholder = "Votre avis...";
  textarea.required = true;
  textarea.classList.add("textarea_avis");
  const button = document.createElement("button");
  button.type = "submit";
  button.textContent = "Publier l'avis";
  button.classList.add("btn_avis");
  form.append(select, textarea, button);

  return form;
}

/**
 * Extracts the shop's ID from the URL of the "Write a review" link.
 * @param {string} link
 * @returns {string}
 */
function getShopId(link) {
  const url = new URL(link);
  return url.pathname.split("/")[2];
}

/**
 * Sends the review data to the server.
 * @param {string} shopId
 * @param {URLSearchParams} payload
 * @returns {Promise<void>}
 * @throws {RequestError}
 */
async function sendReview(shopId, payload) {
 const url = new URL(`/shops/${shopId}/reviews`, location.origin);
 let response;
 try{
  response = await fetch(url, {
    method : "POST",
    body : payload, 
  });
} catch{ 
   throw new RequestError ("Unable to communicate with the server.")

   }
   if (!response.ok){
     throw new RequestError (`HTTP error : ${response.status}`);
   }
}

/**
 * Creates a paragraph announced by screen readers.
 *
 * @param {string} text
 * @returns {HTMLParagraphElement}
 */
function createMessage(text) {
  const paragraph = document.createElement("p");
  paragraph.setAttribute("role", "status");
  paragraph.textContent = text;
  return paragraph;
}
