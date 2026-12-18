<?php

namespace App\Controllers;

use App\Providers\View;
use App\Models\Shop;

class HomeController
{
    public function index()
    {
        $shopModel = new Shop();

        // Récupération des filtres.
        $q = trim($_GET['q'] ?? '');
        $cityId = $_GET['city_id'] ?? '';
        $sort = $_GET['sort'] ?? 'name';

        // Récupération des crèmeries.
        $shops = $shopModel->getAllWithDetails(
            $q,
            $cityId,
            $sort
        );

        // Récupération des villes.
        $cities = $shopModel->getCities();

        // Transmission des données à Twig.
        View::render('home', [
            'shops' => $shops,
            'cities' => $cities,
            'q' => $q,
            'city_id' => $cityId,
            'sort' => $sort,
            'selected_categories' => []
        ]);
    }
}
