<?php

namespace App\Providers;

use Twig\Loader\FilesystemLoader;
use Twig\Environment;

class View
{
    static public function render(string $template, $data = [])
    {
        $loader = new FilesystemLoader('views');
        $twig = new Environment($loader);
        $twig->addGlobal('asset', ASSET);
        $twig->addGlobal('base', BASE);
        $twig->addGlobal('session', $_SESSION);
        // Raccourci utilisé par la barre de navigation : {% if user %}
        $twig->addGlobal('user', $_SESSION['user'] ?? null);
        if (isset($_SESSION['fingerPrint']) && $_SESSION['fingerPrint'] == md5($_SERVER['HTTP_USER_AGENT'] . $_SERVER['REMOTE_ADDR'])) {
            $guest = false;
        } else {
            $guest = true;
        }
        $twig->addGlobal('guest', $guest);
        echo $twig->render($template . ".php", $data);
    }

    static public function redirect(string $url)
    {
        header('Location: ' . BASE . '/' . $url);
        exit;
    }
}
