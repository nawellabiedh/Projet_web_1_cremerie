<?php

namespace App\Controllers\Api;

use App\Models\Shop;

class StoreApiController
{
    public function index($queryParams = [])
    {
        header('Content-Type: application/json; charset=utf-8');

        try {
            $shopModel = new Shop();

            $q = trim($queryParams['q'] ?? '');
            $cityId = $queryParams['city_id'] ?? '';
            $sort = $queryParams['sort'] ?? 'name';
            $categories = $queryParams['categories'] ?? [];

            $shops = $shopModel->getAllWithDetails($q, $cityId, $sort, $categories);

            echo json_encode([
                'success' => true,
                'count' => count($shops),
                'shops' => $shops
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } catch (\Throwable $error) {
            http_response_code(500);

            echo json_encode([
                'success' => false,
                'message' => 'Erreur pendant la recherche.'
            ], JSON_UNESCAPED_UNICODE);
        }

        exit;
    }
}
