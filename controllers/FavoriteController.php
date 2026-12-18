<?php

namespace App\Controllers;

use App\Models\Favorite;
use App\Models\Shop;
use App\Providers\View;

class FavoriteController
{
    public function toggle(int $id): void
    {
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        if (!$userId) {
            $this->json(['error' => 'Connectez-vous pour gérer vos favoris.'], 401);
            return;
        }

        if (!(new Shop())->find($id)) {
            $this->json(['error' => 'Crèmerie introuvable.'], 404);
            return;
        }

        $model = new Favorite();

        try {
            if ($model->isFavorite($userId, $id)) {
                $model->removeFavorite($userId, $id);
                $favorite = false;
                $message = 'Crèmerie retirée des favoris.';
            } else {
                $model->addFavorite($userId, $id);
                $favorite = true;
                $message = 'Crèmerie ajoutée aux favoris.';
            }
        } catch (\PDOException $exception) {
            error_log($exception->getMessage());

            $this->json([
                'error' => 'L’opération a échoué. Veuillez réessayer.'
            ], 500);
            return;
        }

        if (!$this->wantsJson()) {
            header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? BASE . '/'));
            exit;
        }

        $this->json([
            'favorite' => $favorite,
            'message' => $message
        ]);
    }

    public function index(): void
    {
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        if (!$userId) {
            View::redirect('login');
            return;
        }

        $favoriteModel = new Favorite();

        View::render('Shops/favorites', [
            'title' => 'Mes favoris',
            'shops' => (new Shop())->getFavoritesByUserId($userId),
            'favorites' => $favoriteModel->getShopIdsByUserId($userId),
            'user' => $_SESSION['user'],
            'show_favorite' => true
        ]);
    }

    private function wantsJson(): bool
    {
        return str_contains(
            $_SERVER['HTTP_ACCEPT'] ?? '',
            'application/json'
        );
    }

    private function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
}
