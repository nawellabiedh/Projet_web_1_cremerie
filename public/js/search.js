import { buildUrl, requestJson } from "./request.js";
import { showMessage, clearMessage } from "./message.js";

const main = document.querySelector("main[data-base]");

const BASE = main?.dataset.base ?? "";
const ASSET = main?.dataset.asset ?? "";

const searchForm = document.querySelector("#search-form");
const filterForm = document.querySelector("#filter-form");

const list = document.querySelector("#shop-list");
const searchMessage = document.querySelector("#search-message");
const count = document.querySelector("#search-count");
const submit = document.querySelector("#search-submit");
const panel = document.querySelector("#filters");

if (searchForm && filterForm && list && count) {

    let currentRequest = null;

    /**
     * Récupère les critères des deux formulaires.
     */
    function getSearchParams() {
        const params = new URLSearchParams();

        const searchData = new FormData(searchForm);
        const filterData = new FormData(filterForm);

        const query = searchData.get("q");

        if (query) {
            params.set("q", query);
        }

        for (const [key, value] of filterData.entries()) {
            if (key === "categories[]") {
                params.append(key, value);
            } else if (value !== "") {
                params.set(key, value);
            }
        }

        return params;
    }

    /**
     * Construit une carte de crèmerie.
     */
    function buildCard(shop) {
      const article = document.createElement("li");
      article.className = "article_creme";

      // Nom
      const title = document.createElement("h2");
      const link = document.createElement("a");

      link.href = `${BASE}/shops/${shop.id}`;
      link.textContent = shop.name;

      title.append(link);

      // Image
      const figure = document.createElement("figure");
      figure.className = "image_creme";

      const image = document.createElement("img");

      image.src = shop.image_url || `${ASSET}/img/popsicles.png`;
      image.alt = shop.image_alt || shop.name;
      image.loading = "lazy";

      figure.append(image);

      const caption = document.createElement("figcaption");
      caption.textContent = shop.image_alt || "Photo de la crèmerie";

      figure.append(caption);

      // Adresse
      const address = document.createElement("address");

      const lightIcon = document.createElement("img");
      lightIcon.className = "icone_adresse icone-clair";
      lightIcon.src = `${ASSET}/img/location1.svg`;
      lightIcon.alt = "";

      const darkIcon = document.createElement("img");
      darkIcon.className = "icone_adresse icone-sombre";
      darkIcon.src = `${ASSET}/img/location2.svg`;
      darkIcon.alt = "";

      address.append(lightIcon, darkIcon);

      address.append(
        document.createTextNode(
          [shop.address, shop.city_name, shop.province_name]
            .filter(Boolean)
            .join(", "),
        ),
      );

      // Note
      const rating = document.createElement("p");
      rating.className = "note";

      rating.textContent =
        shop.average_rating !== null && shop.average_rating !== undefined
          ? `Note moyenne : ${Number(shop.average_rating).toFixed(1)}/5`
          : "Aucun avis";

      article.append(title, figure, address, rating);

      // Catégories
      if (Array.isArray(shop.categories) && shop.categories.length > 0) {
        const categories = document.createElement("ul");
        categories.className = "categories_creme";

        shop.categories.forEach((category) => {
          const item = document.createElement("li");
          item.className = "type_creme";

          const iconName = category
            .toLowerCase()
            .replaceAll("yogourt", "yogurt");
          const iconUrl = encodeURIComponent(iconName);

          // Icône thème clair
          const lightIcon = document.createElement("img");
          lightIcon.className = "icone_creme icone-clair";
          lightIcon.src = `${ASSET}/img/${iconUrl}.svg`;
          lightIcon.alt = "";

          // Icône thème sombre
          const darkIcon = document.createElement("img");
          darkIcon.className = "icone_creme icone-sombre";
          darkIcon.src = `${ASSET}/img/${iconUrl}%20dark.svg`;
          darkIcon.alt = "";

          item.append(lightIcon, darkIcon);
          item.append(document.createTextNode(category));

          categories.append(item);
        });

        article.append(categories);
      }

      // Description
      const description = document.createElement("p");
      description.className = "description";
      description.textContent = shop.description || "";

      article.append(description);

      return article;
    }

    /**
     * Affiche les résultats dans la liste.
     */
    function render(shops) {
        list.replaceChildren();

        if (!shops.length) {
            const empty = document.createElement("li");
            empty.className = "none_creme";
            empty.textContent = "Aucune crèmerie trouvée.";

            list.append(empty);
            return;
        }

        const fragment = document.createDocumentFragment();

        shops.forEach(shop => {
            fragment.append(buildCard(shop));
        });

        list.append(fragment);
    }

    /**
     * Met à jour l'adresse du navigateur.
     */
    function updateAddressBar(params) {
        const url = new URL(`${BASE}/`, window.location.origin);

        url.search = params.toString();

        history.pushState(null, "", url);
    }

    /**
     * Recherche les crèmeries avec l'API.
     */
    async function search() {
        const params = getSearchParams();

        const url = buildUrl(`${BASE}/api/stores`, {
            q: params.get("q"),
            city_id: params.get("city_id"),
            sort: params.get("sort")
        });

        params.getAll("categories[]").forEach(category => {
            url.searchParams.append("categories[]", category);
        });

        // Annule la requête précédente si elle est encore en cours.
        if (currentRequest) {
            currentRequest.abort();
        }

        currentRequest = new AbortController();

        if (submit) {
            submit.disabled = true;
        }

        clearMessage(searchMessage);

        try {
            const data = await requestJson(url, {
                signal: currentRequest.signal
            });

            if (!data.success) {
                throw new Error("La recherche a échoué.");
            }

            render(data.shops);

            count.textContent = `${data.count} crèmerie(s)`;

            updateAddressBar(params);

        } catch (error) {
            if (error.name !== "AbortError") {
                showMessage(
                    searchMessage,
                    "La recherche a échoué. Veuillez réessayer.",
                    "error",
                );

                console.error(error);
            }

        } finally {
            if (submit) {
                submit.disabled = false;
            }

            currentRequest = null;
        }
    }

    // Recherche par texte.
    searchForm.addEventListener("submit", event => {
        event.preventDefault();
        search();
    });

    // Application des filtres.
    filterForm.addEventListener("submit", event => {
        event.preventDefault();

        if (panel?.matches(":popover-open")) {
            panel.hidePopover();
        }

        search();
    });

    // Navigation précédente / suivante.
    window.addEventListener("popstate", () => {
        window.location.reload();
    });
}