<?php

namespace App\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Providers\View;

class OrderController
{
    /**
     * Affiche les commandes du client.
     */
    public function index()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE . '/login');
            exit;
        }

        $model = new Order();

        $orders = $model->findByUserId($_SESSION['user']['id']);

        return View::render('account/orders', [
            'orders' => $orders
        ]);
    }


    /**
     * Affiche les détails d'une commande.
     */
    public function show($params)
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE . '/login');
            exit;
        }

        $orderModel = new Order();

        $order = $orderModel->findWithTotal($params['id']);

        // Vérifier que la commande appartient au client
        if (!$order || $order['user_id'] != $_SESSION['user']['id']) {
            http_response_code(404);
            return View::render('erreur', [
                'message' => 'Commande introuvable.'
            ]);
        }

        $itemModel = new OrderItem();

        $items = $itemModel->findByOrderId($order['id']);

        return View::render('account/order_detail', [
            'order' => $order,
            'items' => $items
        ]);
    }
}
