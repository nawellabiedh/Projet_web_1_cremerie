<?php

namespace App\Models;

use App\Models\CRUD;

class Order extends CRUD
{
    protected string $table = 'orders';
    protected string $primaryKey = 'id';
    protected array $fillable = ['order_number', 'status', 'created_at', 'user_id'];


    /**
     * Récupère les commandes d'un client.
     */
    public function findByUserId(int $userId)
    {
        $sql = "SELECT
                orders.*,
                SUM(order_items.quantity * order_items.unit_price) AS total
            FROM orders
            LEFT JOIN order_items ON orders.id = order_items.order_id
            WHERE orders.user_id = :user_id
            GROUP BY orders.id
            ORDER BY orders.created_at DESC";

        $stmt = $this->prepare($sql);
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public function findWithTotal(int $id)
    {
        $sql = "SELECT
                orders.*,
                SUM(order_items.quantity * order_items.unit_price) AS total
            FROM orders
            LEFT JOIN order_items ON orders.id = order_items.order_id
            WHERE orders.id = :id
            GROUP BY orders.id";

        $stmt = $this->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }
}
