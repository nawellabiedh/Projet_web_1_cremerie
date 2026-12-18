<?php

namespace App\Controllers;

use App\Models\CustomerProfile;
use App\Models\City;
use App\Models\User;
use App\Providers\View;

class AccountController
{
    /**
     * Affiche le profil du client.
     */
    public function index()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE . '/login');
            exit;
        }

        if ($_SESSION['user']['role'] === 'proprietaire') {
            $model = new User();
            $profile = $model->find($_SESSION['user']['id']);
        } else {
            $model = new CustomerProfile();
            $profile = $model->findByUserId($_SESSION['user']['id']);
        }

        return View::render('account/profile', [
            'profile' => $profile
        ]);
    }


    /**
     * Affiche le formulaire de modification du profil.
     */
    public function edit()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE . '/login');
            exit;
        }

        if ($_SESSION['user']['role'] === 'proprietaire') {
            $model = new User();
            $profile = $model->find($_SESSION['user']['id']);
        } else {
            $model = new CustomerProfile();
            $profile = $model->findByUserId($_SESSION['user']['id']);
        }

        $cityModel = new City();
        $cities = $cityModel->select('name');

        return View::render('account/edit', [
            'profile' => $profile,
            'cities' => $cities
        ]);
    }


    public function password()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE . '/login');
            exit;
        }

        return View::render('account/password');
    }


    public function updatePassword()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE . '/login');
            exit;
        }

        $userModel = new User();

        $user = $userModel->find($_SESSION['user']['id']);
        $oldPassword = $_POST['old_password'];
        $newPassword = $_POST['new_password'];
        $passwordConfirmation = $_POST['password_confirmation'];

        $errors = [];

        if (!password_verify($oldPassword, $user['password_hash'])) {
            $errors['old_password'] = 'Le mot de passe actuel est incorrect.';
        }

        if (strlen($newPassword) < 8) {
            $errors['new_password'] = 'Le mot de passe doit contenir au moins 8 caractères.';
        } elseif (!preg_match('/[A-Z]/', $newPassword)) {
            $errors['new_password'] = 'Le mot de passe doit contenir une lettre majuscule.';
        } elseif (!preg_match('/[0-9]/', $newPassword)) {
            $errors['new_password'] = 'Le mot de passe doit contenir un chiffre.';
        }

        if ($newPassword !== $passwordConfirmation) {
            $errors['password_confirmation'] = 'Les mots de passe ne correspondent pas.';
        }

        if (!empty($errors)) {
            return View::render('account/password', [
                'errors' => $errors
            ]);
        }

        $passwordHash = $userModel->hashPassword($newPassword);

        $userModel->update($_SESSION['user']['id'], [
            'password_hash' => $passwordHash
        ]);

        header('Location: ' . BASE . '/account');
        exit;
    }


    /**
     * Enregistre les modifications du compte.
     */
    public function update()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE . '/login');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $name = trim($_POST['name'] ?? '');

        $errors = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Veuillez saisir une adresse courriel valide.';
        }

        $parts = preg_split('/\s+/', $name, 2);

        if (count($parts) < 2 || empty($parts[0]) || empty($parts[1])) {
            $errors['name'] = 'Veuillez saisir votre prénom et votre nom.';
        }

        $userModel = new User();

        if (empty($errors['email'])) {
            $existingUser = $userModel->findByEmail($email);

            if ($existingUser && $existingUser['id'] != $_SESSION['user']['id']) {
                $errors['email'] = 'Cette adresse courriel est déjà utilisée.';
            }
        }

        if (!empty($errors)) {
            if ($_SESSION['user']['role'] === 'proprietaire') {
                $profileModel = new User();
                $profile = $profileModel->find($_SESSION['user']['id']);
            } else {
                $profileModel = new CustomerProfile();
                $profile = $profileModel->findByUserId($_SESSION['user']['id']);
            }

            return View::render('account/edit', [
                'profile' => $profile,
                'errors' => $errors,
                'old' => [
                    'email' => $email,
                    'name' => $name
                ]
            ]);
        }

        $data = [
            'email' => $email,
            'first_name' => $parts[0],
            'last_name' => $parts[1]
        ];

        $userModel->update($_SESSION['user']['id'], $data);

        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['first_name'] = $parts[0];
        $_SESSION['user']['last_name'] = $parts[1];

        header('Location: ' . BASE . '/account');
        exit;
    }


    /**
     * Supprime le compte de l'utilisateur.
     */
    public function delete()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE . '/login');
            exit;
        }

        $userModel = new User();

        try {
            $userModel->delete($_SESSION['user']['id']);

            session_unset();
            session_destroy();

            header('Location: ' . BASE . '/login');
            exit;
        } catch (\PDOException $e) {
            return View::render('account/delete', [
                'deleteError' => 'Impossible de supprimer le compte.'
            ]);
        }
    }


    public function confirmDelete()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE . '/login');
            exit;
        }

        return View::render('account/delete');
    }
}
