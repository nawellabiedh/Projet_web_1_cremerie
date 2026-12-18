<?php

namespace App\Models;

use App\Models\CRUD;

class OrderItem extends CRUD
{
    protected string $table = 'order_items';
    protected string $primaryKey = 'id';
    protected array $fillable = ['quantity', 'unit_price', 'order_id', 'product_id'];


    /**
     * Récupère les articles d'une commande.
     */
    public function findByOrderId(int $orderId)
    {
        $sql = "SELECT
                order_items.*,
                products.name AS product_name
            FROM order_items
            JOIN products ON order_items.product_id = products.id
            WHERE order_items.order_id = :order_id";

        $stmt = $this->prepare($sql);
        $stmt->execute(['order_id' => $orderId]);

        return $stmt->fetchAll();
    }
}
