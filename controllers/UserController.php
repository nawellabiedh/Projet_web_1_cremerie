<?php

namespace App\Controllers;

use App\Models\User;
use App\Providers\View;
use App\Providers\Validator;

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
        $_SESSION['errors'] = ['form' => "La création de compte n'est pas encore disponible."];

        header('Location: ' . BASE . '/register');
        exit;
    }
}