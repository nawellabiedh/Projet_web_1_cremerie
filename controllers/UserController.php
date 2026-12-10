<?php

namespace App\Controllers;

use App\Models\User;
use App\Providers\View;

class UserController
{
    /**
     * Affiche le formulaire de création de compte.
     */
    public function register()
    {
        return View::render('auth/register');
    }


    public function storeRegister()
    {


        $errors = [];

        // Récupérer les données du formulaire
        $email = trim($_POST['email'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $password = $_POST['password'] ?? '';

        // Vérifier le courriel
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Veuillez saisir une adresse courriel valide.';
        }

        // Vérifier le nom complet
        $parts = preg_split('/\s+/', $name, 2);

        if (count($parts) < 2 || empty($parts[0]) || empty($parts[1])) {
            $errors['name'] = 'Veuillez saisir votre prénom et votre nom.';
        }

        // Vérifier le mot de passe
        if (
            strlen($password) < 8 ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[0-9]/', $password)
        ) {
            $errors['password'] =
                'Le mot de passe doit contenir au moins 8 caractères, une majuscule et un chiffre.';
        }

        $user = new User();

        // Vérifier si le courriel existe déjà
        if (empty($errors['email']) && $user->findByEmail($email)) {
            $errors['email'] = 'Cette adresse courriel est déjà utilisée.';
        }

        // En cas d'erreurs, réafficher le formulaire
        if (!empty($errors)) {
            return View::render('auth/register', [
                'errors' => $errors,
                'old' => [
                    'email' => $email,
                    'name' => $name
                ]
            ]);
        }

        // Préparer les données pour la table users
        $data = [
            'first_name' => $parts[0],
            'last_name' => $parts[1],
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role' => 'client'
        ];

        // Enregistrer le compte dans MySQL
        try {
            $user->beginTransaction();

            // Créer le compte
            $userId = $user->insert($data);

            // Créer le profil client avec la même connexion
            $sql = "INSERT INTO customer_profiles (user_id)
            VALUES (:user_id)";

            $stmt = $user->prepare($sql);
            $stmt->execute([
                'user_id' => $userId
            ]);

            $user->commit();

            header('Location: ' . BASE . '/login');
            exit;
        } catch (\PDOException $e) {

            if ($user->inTransaction()) {
                $user->rollBack();
            }

            $errors['form'] = "Une erreur est survenue lors de la création du compte.";

            return View::render('auth/register', [
                'errors' => $errors,
                'old' => [
                    'email' => $email,
                    'name' => $name
                ]
            ]);
        }
    }
}
