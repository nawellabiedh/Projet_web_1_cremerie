document.addEventListener("DOMContentLoaded", () => {
    initializeImageFields();
    initializeProvinceCity();

    getPicture(1);
    getPicture(2);
    getPicture(3);
});

/* Récupérer le chemin de base du projet */
const BASE = "/projet_cremerie";

/* ----------------------------------
   GESTION DES IMAGES
---------------------------------- */

function getImageFields(n) {
    const input = document.querySelector(`#image${n}_url`);
    return input ? input.parentElement : null;
}

function createButton(text, onClick, className) {
    const button = document.createElement("button");
    button.type = "button";
    button.textContent = text;
    button.className = className;
    button.addEventListener("click", onClick);
    return button;
}

function setFieldVisible(field, visible) {
    if (!field) return;

    field.hidden = !visible;

    field.querySelectorAll("input").forEach(input => {
        input.disabled = !visible;

        if (!visible) {
            input.value = "";
        }
    });

    if (!visible) {
        field.querySelector("img.preview_image")?.remove();
    }
}

function initializeImageFields() {
    const image1 = getImageFields(1);
    const image2 = getImageFields(2);
    const image3 = getImageFields(3);

    if (!image1 || !image2 || !image3) return;

    setFieldVisible(image2, false);
    setFieldVisible(image3, false);

    const addButton = createButton(
        "Ajouter une image",
        () => {
            setFieldVisible(image2, true);
            addButton.hidden = true;
        },
        "btn-image"
    );

    image1.append(addButton);

    const addButton2 = createButton(
        "Ajouter une image",
        () => {
            setFieldVisible(image3, true);
            addButton2.hidden = true;
            deleteButton2.hidden = true;
        },
        "btn-image"
    );

    const deleteButton2 = createButton(
        "Supprimer",
        () => {
            setFieldVisible(image2, false);
            addButton.hidden = false;
        },
        "btn-image_delete"
    );

    image2.append(addButton2, deleteButton2);

    const deleteButton3 = createButton(
        "Supprimer",
        () => {
            setFieldVisible(image3, false);
            addButton2.hidden = false;
            deleteButton2.hidden = false;
        },
        "btn-image_delete"
    );

    image3.append(deleteButton3);
}

/* Aperçu des images */

function getPicture(n) {
    const imageUrl = document.querySelector(`#image${n}_url`);

    if (!imageUrl) return;

    imageUrl.addEventListener("blur", async () => {
        const url = imageUrl.value.trim();
        const container = imageUrl.parentElement;

        container.querySelector(".preview_image")?.remove();

        if (!url) return;

        const preview = new Image();
        preview.className = "preview_image";
        preview.alt = "Aperçu de l'image";

        preview.onload = () => {
            container.append(preview);
        };

        preview.onerror = () => {
            alert("Erreur : L'image est invalide.");
        };

        preview.src = url;
    });
}

/* ----------------------------------
   PROVINCE ET VILLE
---------------------------------- */

async function getCities(provinceId) {
    try {
        const response = await fetch(`${BASE}/api/cities`, {
            method: "POST",
            headers: {
                "Content-Type": "text/plain"
            },
            body: provinceId
        });

        if (!response.ok) {
            throw new Error("Erreur lors de la récupération des villes.");
        }

        return await response.text();

    } catch (error) {
        console.error(error);
        alert("Impossible de mettre à jour la liste des villes.");
        return "";
    }
}

function initializeProvinceCity() {
    const provinceSelect = document.querySelector("#province");
    const citySelect = document.querySelector("#city");

    if (!provinceSelect || !citySelect) return;

    provinceSelect.addEventListener("change", async () => {
        const provinceId = provinceSelect.value;

        citySelect.innerHTML =
            '<option value="">Choisir une ville</option>';

        if (!provinceId) return;

        const result = await getCities(provinceId);

        const cityIds = result.trim().split(/\s+/).filter(Boolean);

        cityIds.forEach(cityId => {
            const option = document.createElement("option");
            option.value = cityId;
            option.textContent = cityId;
            citySelect.append(option);
        });
    });
}