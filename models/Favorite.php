<?php

namespace App\Models;

class Favorite extends CRUD
{
    protected string $table = 'favorites';

    /**
     * Vérifie si une crèmerie est déjà dans les favoris d'un client.
     */
    public function isFavorite(int $userId, int $shopId): bool
    {
        $sql = "
            SELECT 1
            FROM favorites
            WHERE user_id = :user_id
              AND shop_id = :shop_id
        ";

        $stmt = $this->prepare($sql);

        $stmt->execute([
            'user_id' => $userId,
            'shop_id' => $shopId
        ]);

        return (bool) $stmt->fetchColumn();
    }

    /**
     * Récupère les identifiants des crèmeries mises en favori par un client.
     * Sert à afficher le bon libellé de bouton sur chaque carte.
     */
    public function getShopIdsByUserId(int $userId): array
    {
        $sql = "
            SELECT shop_id
            FROM favorites
            WHERE user_id = :user_id
        ";

        $stmt = $this->prepare($sql);

        $stmt->execute([
            'user_id' => $userId
        ]);

        return array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
    }

    /**
     * Ajoute une crèmerie aux favoris.
     * INSERT IGNORE : si la ligne existe déjà, la requête ne fait rien
     * au lieu de lever une erreur de clé dupliquée.
     */
    public function addFavorite(int $userId, int $shopId): void
    {
        $sql = "
            INSERT IGNORE INTO favorites (user_id, shop_id)
            VALUES (:user_id, :shop_id)
        ";

        $stmt = $this->prepare($sql);

        $stmt->execute([
            'user_id' => $userId,
            'shop_id' => $shopId
        ]);
    }

    /**
     * Retire une crèmerie des favoris.
     */
    public function removeFavorite(int $userId, int $shopId): void
    {
        $sql = "
            DELETE FROM favorites
            WHERE user_id = :user_id
              AND shop_id = :shop_id
        ";

        $stmt = $this->prepare($sql);

        $stmt->execute([
            'user_id' => $userId,
            'shop_id' => $shopId
        ]);
    }
}
