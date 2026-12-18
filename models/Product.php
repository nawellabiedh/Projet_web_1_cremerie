<?php

namespace App\Models;

class Product extends CRUD
{
    protected string $table = 'products';

    /**
     * Récupère tous les produits d'une crèmerie.
     */
    public function getByShopId(int $shopId): array
    {
        $sql = "
            SELECT *
            FROM products
            WHERE shop_id = :shop_id
            ORDER BY name ASC
        ";

        $stmt = $this->prepare($sql);

        $stmt->execute([
            'shop_id' => $shopId
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Récupère un produit par son identifiant.
     */
    public function getProduct(int $id)
    {
        return $this->find($id);
    }

    /**
     * Ajoute un produit à une crèmerie.
     */
    public function addProduct(
        int $shopId,
        string $name,
        float $price
    ): int {
        return $this->insert([
            'shop_id' => $shopId,
            'name' => $name,
            'price' => $price
        ]);
    }

    /**
     * Modifie un produit.
     */
    public function editProduct(
        int $id,
        string $name,
        float $price
    ): int {
        return $this->update($id, [
            'name' => $name,
            'price' => $price
        ]);
    }

    /**
     * Supprime un produit.
     */
    public function removeProduct(int $id): int
    {
        return $this->delete($id);
    }
}
