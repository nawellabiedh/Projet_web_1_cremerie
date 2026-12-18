<?php

namespace App\Models;

class ShopImage extends CRUD
{
    protected string $table = 'shop_images';

    /**
     * Récupère toutes les images d'une crèmerie.
     */
    public function getByShopId(int $shopId): array
    {
        $sql = "
            SELECT *
            FROM shop_images
            WHERE shop_id = :shop_id
            ORDER BY position ASC, id ASC
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute([
            'shop_id' => $shopId
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Récupère l'image principale d'une crèmerie.
     */
    public function getMainImage(int $shopId)
    {
        $sql = "
            SELECT *
            FROM shop_images
            WHERE shop_id = :shop_id
            ORDER BY position ASC, id ASC
            LIMIT 1
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute([
            'shop_id' => $shopId
        ]);

        return $stmt->fetch();
    }

    /**
     * Ajoute une image à une crèmerie.
     */
    public function addImage(
        int $shopId,
        string $imageUrl,
        ?string $caption = null,
        int $position = 1
    ): int {
        return $this->insert([
            'shop_id' => $shopId,
            'image_url' => $imageUrl,
            'caption' => $caption,
            'position' => $position
        ]);
    }

    /**
     * Supprime toutes les images d'une crèmerie.
     */
    public function deleteByShopId(int $shopId): int
    {
        $sql = "
            DELETE FROM shop_images
            WHERE shop_id = :shop_id
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute([
            'shop_id' => $shopId
        ]);

        return $stmt->rowCount();
    }
}
