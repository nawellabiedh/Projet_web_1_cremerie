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
}