<?php

namespace App\Controllers;

use App\Models\Review;
use App\Models\Shop;
use App\Providers\View;

class ReviewController
{
    /**
     * Enregistre un avis pour une crèmerie.
     * POST /shops/{id}/reviews
     */
    public function store(int $id): void
    {
        // Vérifier si l'utilisateur est connecté.
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        if (!$userId) {
            View::redirect('login');
            return;
        }

        // Vérifier si la crèmerie existe.
        $shopModel = new Shop();
        $shop = $shopModel->getShopWithDetails($id);

        if (!$shop) {
            http_response_code(404);

            View::render('erreur', [
                'message' => 'Crèmerie introuvable.'
            ]);
            return;
        }

        // Récupérer les données du formulaire.
        $rating = filter_var(
            $_POST['rating'] ?? '',
            FILTER_VALIDATE_INT
        );

        $comment = trim($_POST['comment'] ?? '');

        // Valider la note.
        if ($rating === false || $rating < 1 || $rating > 5) {
            $_SESSION['review_error'] = 'Veuillez choisir une note entre 1 et 5.';
            View::redirect('shops/' . $id);
            return;
        }

        // Valider le commentaire.
        if ($comment === '') {
            $_SESSION['review_error'] = 'Veuillez écrire un commentaire.';
            View::redirect('shops/' . $id);
            return;
        }

        if (mb_strlen($comment) > 2000) {
            $_SESSION['review_error'] = 'Le commentaire ne doit pas dépasser 2000 caractères.';
            View::redirect('shops/' . $id);
            return;
        }

        // Vérifier si l'utilisateur a déjà laissé un avis.
        $reviewModel = new Review();

        if ($reviewModel->hasReviewed($userId, $id)) {
            $_SESSION['review_error'] = 'Vous avez déjà laissé un avis pour cette crèmerie.';
            View::redirect('shops/' . $id);
            return;
        }

        // Enregistrer l'avis.
        try {
            $reviewModel->addReview(
                $userId,
                $id,
                $rating,
                $comment
            );

            $_SESSION['review_success'] = 'Votre avis a été publié avec succès.';
        } catch (\PDOException $exception) {
            error_log($exception->getMessage());

            $_SESSION['review_error'] = 'Une erreur est survenue lors de la publication de votre avis.';
        }

        View::redirect('shops/' . $id);
    }
}
