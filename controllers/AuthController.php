<?php

namespace App\Controllers;

use App\Models\User;
use App\Providers\View;
use App\Providers\Validator;

class AuthController
{
    /**
     * Affiche le formulaire de connexion.
     */
    public function create()
    {
        return View::render('auth/login');
    }

    /**
     * Traite la soumission du formulaire de connexion.
     */
    public function store()
    {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $errors   = [];
        $user     = false;

        if ($email === '') {
            $errors['email'] = 'Le courriel est obligatoire.';
        }

        if ($password === '') {
            $errors['password'] = 'Le mot de passe est obligatoire.';
        }

        if (!$errors) {
            $model = new User();
            $user  = $model->findByEmail($email);

            if (!$user || !password_verify($password, $user['password_hash'])) {
                $errors['form'] = 'Courriel ou mot de passe incorrect.';
            }
        }

        if ($errors) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old']    = ['email' => $email];

            header('Location: ' . BASE . '/login');
            exit;
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id'         => $user['id'],
            'first_name' => $user['first_name'],
            'last_name'  => $user['last_name'],
            'email'      => $user['email'],
            'role'       => $user['role'],
        ];

        header('Location: ' . BASE . '/');
        exit;
    }

    /**
     * Ferme la session et redirige vers l'accueil.
     */
    public function delete()
    {
        $_SESSION = [];
        session_destroy();

        header('Location: ' . BASE . '/');
        exit;
    }
}