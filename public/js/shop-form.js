document.addEventListener("DOMContentLoaded", () => {
    initializeImageFields();
    initializeProvinceCity();

    getPicture(1);
    getPicture(2);
    getPicture(3);

    previewLocalImage(1);
    previewLocalImage(2);
    previewLocalImage(3);
});

/* Récupérer le chemin de base du projet */
const BASE = "/projet_cremerie";

/* ----------------------------------
   GESTION DES IMAGES
---------------------------------- */

function getImageFields(n) {
    const input = document.querySelector(`#image${n}_url`);

    if (!input) return null;

    return input.closest(".obligatory_image, .not-obligatory_image");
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

  // Vérifier si les images existent déjà.
  const hasImage2 = image2.querySelector("img.preview_image") !== null;
  const hasImage3 = image3.querySelector("img.preview_image") !== null;

  // Masquer seulement les emplacements vides.
  if (!hasImage2) {
    setFieldVisible(image2, false);
  }

  if (!hasImage3) {
    setFieldVisible(image3, false);
  }

  const addButton = createButton(
    "Ajouter une image",
    () => {
      setFieldVisible(image2, true);
      addButton.hidden = true;
    },
    "btn-image",
  );

  // Ne pas proposer d'ajouter une image 2 si elle existe déjà.
  addButton.hidden = hasImage2;
  image1.append(addButton);

  const addButton2 = createButton(
    "Ajouter une image",
    () => {
      setFieldVisible(image3, true);
      addButton2.hidden = true;
      deleteButton2.hidden = true;
    },
    "btn-image",
  );

  const deleteButton2 = createButton(
    "Supprimer",
    () => {
      setFieldVisible(image2, false);
      addButton.hidden = false;
    },
    "btn-image_delete",
  );
  
  deleteButton2.hidden = false;
  addButton2.hidden = hasImage3;

  image2.append(addButton2, deleteButton2);

  const deleteButton3 = createButton(
    "Supprimer",
    () => {
      setFieldVisible(image3, false);
      addButton2.hidden = false;
      deleteButton2.hidden = false;
    },
    "btn-image_delete",
  );

  deleteButton3.hidden = false;

  image3.append(deleteButton3);
}

/* Aperçu des images */

function getPicture(n) {
  const imageUrl = document.querySelector(`#image${n}_url`);

  if (!imageUrl) return;

  const container = imageUrl.parentElement;

  // Aperçu à partir d'une URL
  imageUrl.addEventListener("blur", () => {
    const url = imageUrl.value.trim();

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


/* Aperçu d'une image sélectionnée sur l'ordinateur */

function previewLocalImage(n) {
    const fileInput = document.querySelector(`#image${n}_file`);

    if (!fileInput) return;

    const container = fileInput.parentElement;

    fileInput.addEventListener("change", () => {
        const file = fileInput.files[0];

        if (!file) return;

        if (!file.type.startsWith("image/")) {
            alert("Veuillez choisir un fichier image.");
            fileInput.value = "";
            return;
        }

        container.querySelector(".preview_image")?.remove();

        const preview = new Image();
        preview.className = "preview_image";
        preview.alt = "Aperçu de l'image";

        preview.src = URL.createObjectURL(file);

        container.append(preview);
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
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        province_id: provinceId,
      }),
    });

    if (!response.ok) {
      throw new Error("Erreur lors de la récupération des villes.");
    }

    return await response.json();
  } catch (error) {
    console.error(error);
    alert("Impossible de mettre à jour la liste des villes.");
    return { city_ids: [] };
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

        result.cities.forEach((city) => {
          const option = document.createElement("option");
          option.value = city.id;
          option.textContent = city.name;
          citySelect.append(option);
        });
    });
}