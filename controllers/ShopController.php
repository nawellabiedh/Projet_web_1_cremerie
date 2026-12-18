<?php

namespace App\Controllers;

use App\Models\Shop;
use App\Models\ShopImage;
use App\Models\Product;
use App\Models\Favorite;
use App\Models\Review;
use App\Providers\View;

class ShopController
{

    private function uploadImage(int $position): ?string
    {
        $file = $_FILES["image{$position}_file"] ?? null;

        // Aucune image sélectionnée.
        if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        // Vérifier le fichier
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new \Exception("Erreur lors de l'envoi de l'image.");
        }

        // Vérifier le format de l'image.
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new \Exception("Fichier image invalide.");
        }

        $type = mime_content_type($file['tmp_name']);

        $formats = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp'
        ];

        if (!isset($formats[$type])) {
            throw new \Exception("Format d'image non accepté.");
        }

        // Créer un nom unique.
        $filename = uniqid() . '.' . $formats[$type];

        // Enregistrer l'image.
        $folder = $_SERVER['DOCUMENT_ROOT'] . BASE . '/public/img/shops/';

        if (!move_uploaded_file($file['tmp_name'], $folder . $filename)) {
            throw new \Exception("Impossible d'enregistrer l'image.");
        }

        return BASE . '/public/img/shops/' . $filename;
    }


    /**
     * Affiche les détails d'une crèmerie.
     * GET /shops/{id}
     */
    public function show(int $id): void
    {
        $shopModel = new Shop();
        $shop = $shopModel->getShopWithDetails($id);

        if (!$shop) {
            http_response_code(404);

            View::render('erreur', [
                'message' => 'Crèmerie introuvable.'
            ]);

            return;
        }

        $imageModel = new ShopImage();
        $productModel = new Product();
        $reviewModel = new Review();
        $favoriteModel = new Favorite();

        $images = $imageModel->getByShopId($id);
        $products = $productModel->getByShopId($id);

        $userId = (int) ($_SESSION['user']['id'] ?? 0);
        $user = $_SESSION['user'] ?? null;

        // Vérifier si l'utilisateur est propriétaire.
        $canManage = $userId > 0
            && (int) $shop['owner_id'] === $userId;

        // Vérifier si la crèmerie est dans les favoris.
        $isFavorite = $userId > 0
            && $favoriteModel->isFavorite($userId, $id);

        // Récupérer les avis.
        $reviews = $reviewModel->getByShopId($id);

        // Vérifier si le client a déjà laissé un avis.
        $hasReview = $userId > 0
            && $reviewModel->hasReviewed($userId, $id);

        View::render('shops/detail', [
            'shop' => $shop,
            'images' => $images,
            'products' => $products,
            'categories' => $shop['categories'],
            'user' => $user,
            'can_manage' => $canManage,
            'is_favorite' => $isFavorite,
            'reviews' => $reviews,
            'has_review' => $hasReview
        ]);
    }

    /**
     * Affiche le formulaire d'ajout d'une crèmerie.
     */
    public function create(): void
    {
        // Vérifier que l'utilisateur est connecté et propriétaire.
        if (
            !isset($_SESSION['user']['id'])
            || $_SESSION['user']['role'] !== 'proprietaire'
        ) {
            http_response_code(403);

            View::render('erreur', [
                'message' => 'Vous n’avez pas la permission d’ajouter une crèmerie.'
            ]);

            return;
        }

        $db = new class extends \App\Models\CRUD {
            protected string $table = 'provinces';
        };

        $provinces = $db->query(
            "SELECT id, name FROM provinces ORDER BY name ASC"
        )->fetchAll();

        View::render('shops/form', [
            'shop' => null,
            'images' => [],
            'products' => [],
            'provinces' => $provinces
        ]);
    }


    /**
     * Affiche le formulaire pour modifier une crèmerie.
     */
    public function edit(int $id): void
    {
        // Vérifier que l'utilisateur est connecté.
        if (!isset($_SESSION['user']['id'])) {
            header('Location: ' . BASE . '/login');
            exit;
        }

        $shopModel = new Shop();

        // Vérifier que la crèmerie appartient à l'utilisateur.
        if (!$shopModel->isOwnedBy($id, (int) $_SESSION['user']['id'])) {
            header('Location: ' . BASE . '/shops/owned');
            exit;
        }

        // Récupérer les informations de la crèmerie.
        $shop = $shopModel->getShopWithDetails($id);

        // Récupérer les images de la crèmerie.
        $imageModel = new ShopImage();
        $images = $imageModel->getByShopId($id);

        // Récupérer les provinces.
        $provinces = $shopModel->query("
        SELECT id, name
        FROM provinces
        ORDER BY name ASC
        ")->fetchAll();

        // Récupérer la province de la ville actuelle.
        $stmt = $shopModel->prepare("
        SELECT province_id
        FROM cities
        WHERE id = :city_id
    ");

        $stmt->execute([
            'city_id' => $shop['city_id']
        ]);

        $provinceId = $stmt->fetchColumn();

        // Récupérer les villes de cette province.
        $stmt = $shopModel->prepare("
        SELECT id, name
        FROM cities
        WHERE province_id = :province_id
        ORDER BY name ASC
    ");

        $stmt->execute([
            'province_id' => $provinceId
        ]);

        $cities = $stmt->fetchAll();

        // Afficher le formulaire.
        View::render('shops/form', [
            'shop' => $shop,
            'images' => $images,
            'provinces' => $provinces,
            'cities' => $cities,
            'province_id' => $provinceId
        ]);
    }


    /**
     * Enregistre une nouvelle crèmerie.
     * POST /shops/create
     */
    public function store(): void
    {
        // Vérifier que l'utilisateur est connecté et propriétaire.
        if (
            !isset($_SESSION['user']['id'])
            || $_SESSION['user']['role'] !== 'proprietaire'
        ) {
            http_response_code(403);

            View::render('erreur', [
                'message' => 'Vous n’avez pas la permission d’ajouter une crèmerie.'
            ]);

            return;
        }

        // Récupérer les informations du formulaire.
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $postalCode = trim($_POST['postal_code'] ?? '');
        $provinceId = (int) ($_POST['province_id'] ?? 0);
        $cityId = (int) ($_POST['city_id'] ?? 0);

        // Récupérer les catégories.
        $categories = $_POST['categories'] ?? [];

        // Récupérer les images.
        $image1 = trim($_POST['image1_url'] ?? '');
        $image2 = trim($_POST['image2_url'] ?? '');
        $image3 = trim($_POST['image3_url'] ?? '');

        // Préparer les erreurs.
        $errors = [];

        // Vérifier les champs obligatoires.
        if ($name === '') {
            $errors['name'] = 'Le nom est obligatoire.';
        }

        if ($address === '') {
            $errors['address'] = 'L’adresse est obligatoire.';
        }

        if ($postalCode === '') {
            $errors['postal_code'] = 'Le code postal est obligatoire.';
        }

        if ($provinceId <= 0) {
            $errors['form'] = 'Veuillez choisir une province.';
        }

        if ($cityId <= 0) {
            $errors['form'] = 'Veuillez choisir une ville.';
        }

        // Catégories autorisées.
        $categoriesAutorisees = [
            'Crème glacée',
            'Gelato',
            'Granita',
            'Kulfi',
            'Molle',
            'Paletas',
            'Roulée',
            'Sans gluten',
            'Sans noix',
            'Sans produits laitiers',
            'Sorbet',
            'Végane',
            'Yogourt glacé'
        ];

        // Vérifier les catégories choisies.
        if (!is_array($categories) || empty($categories)) {
            $errors['categories'] = 'Choisissez au moins une catégorie.';
        } else {
            foreach ($categories as $category) {
                if (
                    !is_string($category)
                    || !in_array($category, $categoriesAutorisees, true)
                ) {
                    $errors['categories'] = 'Une catégorie sélectionnée est invalide.';
                    break;
                }
            }
        }

        // Vérifier que la première image existe.
        if (
            $image1 === ''
            && empty($_FILES['image1_file']['name'])
        ) {
            $errors['form'] = 'Veuillez fournir une première image.';
        }

        // Vérifier l'URL si elle est utilisée.
        if (
            $image1 !== ''
            && !filter_var($image1, FILTER_VALIDATE_URL)
        ) {
            $errors['form'] = 'L’URL de la première image est invalide.';
        }

        // Vérifier la deuxième image si elle est remplie.
        if (
            $image2 !== ''
            && !filter_var($image2, FILTER_VALIDATE_URL)
        ) {
            $errors['form'] = 'L’URL de la deuxième image est invalide.';
        }

        // Vérifier la troisième image si elle est remplie.
        if (
            $image3 !== ''
            && !filter_var($image3, FILTER_VALIDATE_URL)
        ) {
            $errors['form'] = 'L’URL de la troisième image est invalide.';
        }

        // Vérifier que la ville appartient à la province choisie.
        if ($provinceId > 0 && $cityId > 0) {
            $shopModel = new Shop();

            $stmt = $shopModel->prepare("
            SELECT id
            FROM cities
            WHERE id = :city_id
            AND province_id = :province_id
        ");

            $stmt->execute([
                'city_id' => $cityId,
                'province_id' => $provinceId
            ]);

            if (!$stmt->fetch()) {
                $errors['form'] = 'La ville choisie ne correspond pas à la province.';
            }
        }

        // S'il y a des erreurs, réafficher le formulaire.
        if (!empty($errors)) {

            $db = new class extends \App\Models\CRUD {
                protected string $table = 'provinces';
            };

            $provinces = $db->query(
                "SELECT id, name FROM provinces ORDER BY name ASC"
            )->fetchAll();

            View::render('shops/form', [
                'shop' => null,
                'images' => [],
                'products' => [],
                'provinces' => $provinces,
                'errors' => $errors,
                'old' => $_POST
            ]);

            return;
        }

        // Préparer la connexion et commencer une transaction.
        $shopModel = new Shop();
        $shopModel->beginTransaction();

        try {

            // Enregistrer la crèmerie.
            $shopId = $shopModel->insert([
                'owner_id' => (int) $_SESSION['user']['id'],
                'city_id' => $cityId,
                'name' => $name,
                'description' => $description,
                'address' => $address,
                'postal_code' => $postalCode
            ]);

            // Enregistrer les catégories.
            $stmt = $shopModel->prepare("
            INSERT INTO shop_categories (shop_id, category)
            VALUES (:shop_id, :category)
            ");

            foreach ($categories as $category) {
                $stmt->execute([
                    'shop_id' => $shopId,
                    'category' => $category
                ]);
            }

            // Préparer les chemins des images.
            $imagePaths = [
                1 => $this->uploadImage(1) ?? $image1,
                2 => $this->uploadImage(2) ?? $image2,
                3 => $this->uploadImage(3) ?? $image3
            ];

            // Enregistrer les images.
                $stmt = $shopModel->prepare("
                INSERT INTO shop_images (shop_id, image_url, caption, position)
                VALUES (:shop_id, :image_url, :caption, :position)
            ");

            foreach ($imagePaths as $position => $imagePath) {

                // Ignorer les images facultatives non fournies.
                if ($imagePath === '') {
                    continue;
                }

                $stmt->execute([
                    'shop_id' => $shopId,
                    'image_url' => $imagePath,
                    'caption' => $_POST['image' . $position . '_caption'] ?? null,
                    'position' => $position
                ]);
            }

            // Confirmer l'enregistrement.
            $shopModel->commit();
        } catch (\Exception $e) {

            // Annuler les changements en cas d'erreur.
            $shopModel->rollBack();

            // Enregistrer l'erreur dans le journal PHP.
            error_log($e->getMessage());

            // Afficher un message général.
            http_response_code(500);

            View::render('erreur', [
                'message' => 'Une erreur est survenue lors de la création de la crèmerie.'
            ]);

            return;
        }

        // Rediriger vers la fiche de la crèmerie.
        header('Location: ' . BASE . '/shops/' . $shopId);
        exit;
    }


    /**
     * Enregistre les modifications d'une crèmerie.
     */
    public function update(int $id): void
    {
        // Vérifier que l'utilisateur est connecté.
        if (!isset($_SESSION['user']['id'])) {
            header('Location: ' . BASE . '/login');
            exit;
        }

        $shopModel = new Shop();

        // Vérifier que la crèmerie appartient à l'utilisateur.
        if (!$shopModel->isOwnedBy($id, (int) $_SESSION['user']['id'])) {
            header('Location: ' . BASE . '/shops/owned');
            exit;
        }

        // Récupérer les images déjà enregistrées.
        $imageModel = new ShopImage();
        $images = $imageModel->getByShopId($id);

        // Récupérer les informations du formulaire.
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $postalCode = trim($_POST['postal_code'] ?? '');
        $cityId = (int) ($_POST['city_id'] ?? 0);

        // Récupérer les nouvelles informations des images.
        $imageData = [];

        for ($i = 1; $i <= 3; $i++) {

            $imageData[$i] = [
                'url' => trim($_POST["image{$i}_url"] ?? ''),
                'caption' => trim($_POST["image{$i}_caption"] ?? '')
            ];
        }

        // Préparer les erreurs.
        $errors = [];

        // Vérifier les nouvelles images.
        foreach ($imageData as $position => $image) {

            // Vérifier l'URL si elle est remplie.
            if (
                $image['url'] !== ''
                && !filter_var($image['url'], FILTER_VALIDATE_URL)
            ) {
                $errors['form'] = "L’URL de l’image $position est invalide.";
            }
        }

        // Vérifier les champs obligatoires.
        if ($name === '') {
            $errors['name'] = 'Le nom est obligatoire.';
        }

        if ($address === '') {
            $errors['address'] = 'L’adresse est obligatoire.';
        }

        if ($postalCode === '') {
            $errors['postal_code'] = 'Le code postal est obligatoire.';
        }

        if ($cityId <= 0) {
            $errors['form'] = 'Veuillez choisir une ville.';
        }

        // Vérifier que la ville existe.
        $stmt = $shopModel->prepare("
        SELECT id
        FROM cities
        WHERE id = :city_id
        ");

        $stmt->execute([
            'city_id' => $cityId
        ]);

        if (!$stmt->fetch()) {
            $errors['form'] = 'La ville choisie est invalide.';
        }

        // Arrêter si le formulaire contient des erreurs.
        if (!empty($errors)) {
            View::render('erreur', [
                'message' => 'Veuillez corriger les informations du formulaire.'
            ]);

            return;
        }

        // Associer chaque image à sa position.
        $existingImages = [];

        foreach ($images as $existingImage) {
            $existingImages[(int) $existingImage['position']] = $existingImage;
        }

        // Préparer les chemins des images.
        $imagePaths = [];

        try {

            foreach ($imageData as $position => $image) {

                // Conserver le chemin de l'image existante.
                $imagePaths[$position] = $existingImages[$position]['image_url'] ?? '';

                // Utiliser la nouvelle URL si elle est fournie.
                if ($image['url'] !== '') {
                    $imagePaths[$position] = $image['url'];
                }

                // Utiliser l'image téléversée si un fichier est sélectionné.
                $uploadedImage = $this->uploadImage($position);

                if ($uploadedImage !== null) {
                    $imagePaths[$position] = $uploadedImage;
                }
            }
        } catch (\Exception $e) {

            error_log($e->getMessage());

            http_response_code(400);

            View::render('erreur', [
                'message' => 'Une erreur est survenue lors de l’envoi de l’image.'
            ]);

            return;
        }

        // Modifier les informations de la crèmerie.
        $shopModel->update($id, [
            'name' => $name,
            'description' => $description,
            'address' => $address,
            'postal_code' => $postalCode,
            'city_id' => $cityId
        ]);

        // Récupérer les catégories sélectionnées.
        $categories = $_POST['categories'] ?? [];

        // Mettre à jour les catégories.
        $shopModel->updateCategories($id, $categories);

        // Enregistrer les images.
        foreach ($imagePaths as $position => $imagePath) {

            // Récupérer l'image déjà enregistrée à cette position.
            $existingImage = $existingImages[$position] ?? null;

            // Préparer la légende.
            $caption = $imageData[$position]['caption'];

            // Mettre à jour l'image existante.
            if ($existingImage) {

                $stmt = $shopModel->prepare("
            UPDATE shop_images
            SET image_url = :image_url,
                caption = :caption
            WHERE id = :id
        ");

                $stmt->execute([
                    'image_url' => $imagePath,
                    'caption' => $caption !== '' ? $caption : $existingImage['caption'],
                    'id' => $existingImage['id']
                ]);

                // Ajouter une nouvelle image si l'emplacement est vide.
            } elseif ($imagePath !== '') {

                $stmt = $shopModel->prepare("
            INSERT INTO shop_images (shop_id, image_url, caption, position)
            VALUES (:shop_id, :image_url, :caption, :position)
        ");

                $stmt->execute([
                    'shop_id' => $id,
                    'image_url' => $imagePath,
                    'caption' => $caption,
                    'position' => $position
                ]);
            }
        }

        // Retourner à la fiche de la crèmerie.
        header('Location: ' . BASE . '/shops/' . $id);
        exit;
    }


    /**
     * Affiche les crèmeries du propriétaire connecté.
     */
    public function owned(): void
    {
        if (!isset($_SESSION['user']['id'])) {
            header('Location: ' . BASE . '/login');
            exit;
        }

        $shopModel = new Shop();

        $shops = $shopModel->getOwnedByUserId(
            (int) $_SESSION['user']['id']
        );

        View::render('shops/owned', [
            'shops' => $shops
        ]);
    }


    /**
     * Supprime une crèmerie appartenant au propriétaire connecté.
     */
    public function delete(int $id): void
    {
        // Vérifier que l'utilisateur est connecté.
        if (!isset($_SESSION['user']['id'])) {
            header('Location: ' . BASE . '/login');
            exit;
        }

        $shopModel = new Shop();

        // Vérifier que la crèmerie appartient à l'utilisateur.
        if (!$shopModel->isOwnedBy($id, (int) $_SESSION['user']['id'])) {
            header('Location: ' . BASE . '/shops/owned');
            exit;
        }

        // Supprimer la crèmerie.
        $shopModel->delete($id);

        // Retourner à la liste des crèmeries du propriétaire.
        header('Location: ' . BASE . '/shops/owned');
        exit;
    }
}
