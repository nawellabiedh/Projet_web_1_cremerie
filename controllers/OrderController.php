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


    /**
     * Enregistre une nouvelle commande.
     */
    public function store(int $id): void
    {
        // Vérifier que l'utilisateur est connecté comme client.
        if (
            !isset($_SESSION['user']) ||
            $_SESSION['user']['role'] !== 'client'
        ) {
            header('Location: ' . BASE . '/login');
            exit;
        }

        // Récupérer les quantités choisies.
        $quantities = $_POST['quantities'] ?? [];

        if (!is_array($quantities) || empty($quantities)) {
            http_response_code(400);
            View::render('erreur', [
                'message' => 'Veuillez choisir au moins un produit.'
            ]);
            return;
        }

        // Récupérer les produits de cette crèmerie.
        $orderModel = new Order();

        $sql = "SELECT id, name, price
                FROM products
                WHERE shop_id = :shop_id";

        $stmt = $orderModel->prepare($sql);
        $stmt->execute(['shop_id' => $id]);

        $products = $stmt->fetchAll();

        $selectedProducts = [];
        $total = 0;

        foreach ($products as $product) {
            $productId = $product['id'];

            $quantity = filter_var(
                $quantities[$productId] ?? 0,
                FILTER_VALIDATE_INT
            );

            if ($quantity === false || $quantity < 0) {
                http_response_code(400);
                View::render('erreur', [
                    'message' => 'Quantité invalide.'
                ]);
                return;
            }

            if ($quantity > 0) {
                $selectedProducts[] = [
                    'id' => $productId,
                    'quantity' => $quantity,
                    'price' => $product['price']
                ];

                $total += $quantity * $product['price'];
            }
        }

        if (empty($selectedProducts)) {
            http_response_code(400);
            View::render('erreur', [
                'message' => 'Veuillez choisir au moins un produit.'
            ]);
            return;
        }

        // Préparer l'enregistrement de la commande.
        try {
            $orderModel->beginTransaction();

            $orderId = $orderModel->insert([
                'user_id' => $_SESSION['user']['id'],
                'order_number' => 'TEMP-' . uniqid(),
                'status' => 'payee'
            ]);

            $orderNumber = 'CMD-' . date('Y') . '-' . str_pad(
                $orderId,
                4,
                '0',
                STR_PAD_LEFT
            );

            $stmt = $orderModel->prepare(
                "UPDATE orders
                 SET order_number = :order_number
                 WHERE id = :id"
            );

            $stmt->execute([
                'order_number' => $orderNumber,
                'id' => $orderId
            ]);

            // Enregistrer les produits de la commande.
            foreach ($selectedProducts as $product) {
                $stmt = $orderModel->prepare(
                    "INSERT INTO order_items
                    (order_id, product_id, quantity, unit_price)
                    VALUES
                    (:order_id, :product_id, :quantity, :unit_price)"
                );

                $stmt->execute([
                    'order_id' => $orderId,
                    'product_id' => $product['id'],
                    'quantity' => $product['quantity'],
                    'unit_price' => $product['price']
                ]);
            }

            // Confirmer l'enregistrement de la commande.
            $orderModel->commit();

            header('Location: ' . BASE . '/account/orders');
            exit;
            
        } catch (\PDOException $e) {
            if ($orderModel->inTransaction()) {
                $orderModel->rollBack();
            }

            error_log($e->getMessage());

            http_response_code(500);
            View::render('erreur', [
                'message' => 'Une erreur est survenue lors de la création de la commande.'
            ]);
            return;
        }
    }
}
