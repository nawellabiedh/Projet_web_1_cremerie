<?php

namespace App\Controllers\Api;

use App\Models\City;

class CityApiController
{
    public function index()
    {
        // Récupérer les données envoyées en JSON
        $data = json_decode(file_get_contents('php://input'), true);

        $provinceId = $data['province_id'] ?? 0;

        // Récupérer les villes de la province
        $city = new City();

        $sql = "SELECT id, name FROM cities WHERE province_id = :province_id";

        $stmt = $city->prepare($sql);
        $stmt->execute([
            'province_id' => $provinceId
        ]);

        $cities = $stmt->fetchAll();

        // Préparer la liste des villes
        $cityList = [];

        foreach ($cities as $item) {
            $cityList[] = [
                'id' => $item['id'],
                'name' => $item['name']
            ];
        }

        // Retourner les données en JSON
        header('Content-Type: application/json');

        echo json_encode([
            'cities' => $cityList
        ]);
    }
}
