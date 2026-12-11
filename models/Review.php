<?php

namespace App\Models;

class Review extends CRUD
{
    protected string $table = 'reviews';

    public function getByShopId(int $shopId): array
    {
        $sql = "
            SELECT r.rating, r.comment, r.created_at,
                   u.first_name, u.last_name
            FROM reviews r
            INNER JOIN users u ON u.id = r.user_id
            WHERE r.shop_id = :shop_id
            ORDER BY r.created_at DESC
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute(['shop_id' => $shopId]);

        return $stmt->fetchAll();
    }

    public function hasReviewed(int $userId, int $shopId): bool
    {
        $sql = "
            SELECT 1 FROM reviews
            WHERE user_id = :user_id AND shop_id = :shop_id
            LIMIT 1
        ";

        $stmt = $this->prepare($sql);
        $stmt->execute([
            'user_id' => $userId,
            'shop_id' => $shopId
        ]);

        return (bool) $stmt->fetchColumn();
    }

    public function addReview(
        int $userId,
        int $shopId,
        int $rating,
        string $comment
    ): bool {
        $sql = "
            INSERT INTO reviews
                (user_id, shop_id, rating, comment, created_at)
            VALUES
                (:user_id, :shop_id, :rating, :comment, NOW())
        ";

        $stmt = $this->prepare($sql);

        return $stmt->execute([
            'user_id' => $userId,
            'shop_id' => $shopId,
            'rating' => $rating,
            'comment' => $comment
        ]);
    }
}
