<?php

namespace App\Controllers\Api;

class PasswordApiController
{
    public function validate()
    {
        // Récupérer les données JSON envoyées par JavaScript
        $data = json_decode(file_get_contents('php://input'), true);

        $password = $data['password'] ?? '';

        $errors = [];

        if (strlen($password) < 8) {
            $errors['password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        } elseif (!preg_match('/[A-Z]/', $password)) {
            $errors['password'] = 'Le mot de passe doit contenir une majuscule.';
        } elseif (!preg_match('/[0-9]/', $password)) {
            $errors['password'] = 'Le mot de passe doit contenir un chiffre.';
        }


        // Retourner les erreurs au format JSON
        if (!empty($errors)) {
            http_response_code(422);

            echo json_encode([
                'field_errors' => $errors
            ]);

            return;
        }

        http_response_code(200);

        echo json_encode([
            'message' => 'Mot de passe valide'
        ]);
    }
}
