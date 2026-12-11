/**
 * Construction d'une carte de crèmerie en JavaScript.
 *
 * Le balisage produit ici doit rester identique à celui de
 * views/layouts/shop_card.php : la page rendue par PHP et la page mise à jour
 * sans rechargement doivent se ressembler exactement, et les mêmes règles de
 * cartes.css doivent s'y appliquer.
 */

const BASE = document.body.dataset.base ?? "";
const ASSET = document.body.dataset.asset ?? "";

/**
 * @typedef {Object} Shop
 * @property {number} id
 * @property {string} name
 * @property {string} description
 * @property {string} address
 * @property {string} city_name
 * @property {string} province_name
 * @property {number|null} average_rating
 * @property {number} review_count
 * @property {string|null} image_url
 * @property {string} image_caption
 * @property {string[]} categories
 * @property {number|null} distance_km
 */

/**
 * Retourne l'adresse de l'icône d'une catégorie.
 * Les fichiers ont été nommés « yogurt » alors que la catégorie s'écrit « yogourt ».
 *
 * @param {string} category
 * @param {boolean} dark
 * @returns {string}
 */
function iconUrl(category, dark) {
    const name = category.toLowerCase().replace("yogourt", "yogurt");

    return `${ASSET}/img/${name}${dark ? " dark" : ""}.svg`;
}

/**
 * Crée une image d'icône. Les deux versions, claire et sombre, sont toujours
 * placées dans la page : cartes.css n'en affiche qu'une selon le thème.
 *
 * @param {string} source
 * @param {string} baseClass
 * @param {string} themeClass
 * @returns {HTMLImageElement}
 */
function createIcon(source, baseClass, themeClass) {
    const icon = document.createElement("img");
    icon.src = source;
    icon.alt = "";
    icon.classList.add(baseClass, themeClass);

    return icon;
}

/**
 * Crée la figure de la carte, ou rien quand la crèmerie n'a pas d'image.
 *
 * @param {Shop} shop
 * @returns {HTMLElement|null}
 */
function createFigure(shop) {
    const figure = document.createElement("figure");
    figure.className = "image_creme";

    const link = document.createElement("a");
    link.href = `${BASE}/shops/${shop.id}`;

    const image = document.createElement("img");
    image.loading = "lazy";

    if (shop.image_url) {
        image.src = shop.image_url;
        image.alt = shop.image_caption || `Photo de ${shop.name}`;
    } else {
        image.src = `${ASSET}/img/popsicles.png`;
        image.alt = shop.name;
    }

    link.append(image);

    const caption = document.createElement("figcaption");
    caption.textContent = shop.image_caption || "Photo de la crèmerie";

    figure.append(link, caption);

    return figure;
}

/**
 * Crée la liste des catégories.
 *
 * @param {string[]} categories
 * @returns {HTMLUListElement}
 */
function createCategories(categories) {
    const list = document.createElement("ul");
    list.className = "categories_creme";

    for (const category of categories) {
        const item = document.createElement("li");
        item.className = "type_creme";
        item.append(
            createIcon(iconUrl(category, false), "icone_creme", "icone-clair"),
            createIcon(iconUrl(category, true), "icone_creme", "icone-sombre"),
            category,
        );
        list.append(item);
    }

    return list;
}

/**
 * Crée l'élément de liste d'une crèmerie.
 *
 * @param {Shop} shop
 * @returns {HTMLLIElement}
 */
export function createShopCard(shop) {
    // C'est le <li> lui-même qui porte .article_creme : il est à la fois
    // l'élément de la liste et la grille interne de la carte.
    const article = document.createElement("li");
    article.className = "article_creme";
    article.dataset.shopId = String(shop.id);

    article.append(createFigure(shop));

    const title = document.createElement("h2");
    const titleLink = document.createElement("a");
    titleLink.href = `${BASE}/shops/${shop.id}`;
    titleLink.textContent = shop.name;
    title.append(titleLink);

    const address = document.createElement("address");
    address.append(
        createIcon(`${ASSET}/img/location1.svg`, "icone_adresse", "icone-clair"),
        createIcon(`${ASSET}/img/location2.svg`, "icone_adresse", "icone-sombre"),
        [shop.address, shop.city_name, shop.province_name].filter(Boolean).join(", "),
    );

    const note = document.createElement("p");
    note.className = "note";
    note.textContent = shop.average_rating
        ? `Note moyenne : ${shop.average_rating}/5`
        : "Aucun avis";

    article.append(title, address, note);

    if (shop.categories.length > 0) {
        article.append(createCategories(shop.categories));
    }

    if (shop.description) {
        const description = document.createElement("p");
        description.className = "description";
        description.textContent = shop.description;
        article.append(description);
    }

    if (shop.distance_km !== null && shop.distance_km !== undefined) {
        const distance = document.createElement("p");
        distance.className = "description";
        distance.textContent = `À ${shop.distance_km} km de vous`;
        article.append(distance);
    }


    return article;
}