<?php

namespace App\Routes;

use App\Providers\View;

class Route
{
    private static $routes = [];

    static public function get(string $url, string $controller): void
    {
        self::$routes[] = ['url' => $url, 'controller' => $controller, 'method' => 'GET'];
    }

    static public function post(string $url, string $controller): void
    {
        self::$routes[] = ['url' => $url, 'controller' => $controller, 'method' => 'POST'];
    }

    static public function dispatch()
    {
        $url         = $_SERVER['REQUEST_URI'];
        $urlSegments = explode('?', $url);
        $urlPath     = rawurldecode($urlSegments[0]);
        $method      = $_SERVER['REQUEST_METHOD'];

        foreach (self::$routes as $route) {
            if ($route['method'] != $method) {
                continue;
            }

            $params = self::match(BASE . $route['url'], $urlPath);

            if ($params === false) {
                continue;
            }

            $controllerSegments = explode('@', $route['controller']);
            $controllerName     = "App\\Controllers\\" . str_replace('/', '\\', $controllerSegments[0]);
            $methodName         = $controllerSegments[1];

            if (!class_exists($controllerName) || !method_exists($controllerName, $methodName)) {
                http_response_code(500);
                return View::render('erreur', ['message' => "Contrôleur introuvable : $controllerName"]);
            }

            $controllerInstance = new $controllerName();

            // Une route à paramètres transmet ses valeurs : /shops/12 appelle show(12).
            if ($params) {
                return $controllerInstance->$methodName(...$params);
            }

            // Sinon on garde la façon d'appeler déjà en place dans le projet.
            if ($method == 'POST') {
                return $controllerInstance->$methodName($_POST);
            }

            if (isset($urlSegments[1])) {
                parse_str($urlSegments[1], $queryParams);
                return $controllerInstance->$methodName($queryParams);
            }

            return $controllerInstance->$methodName();
        }

        http_response_code(404);
        return View::render('erreur', ['message' => "Page introuvable!"]);
    }

    /**
     * Compare le gabarit d'une route à l'adresse demandée.
     *
     * Les parties écrites {nom} acceptent un nombre entier et sont retournées
     * dans l'ordre. La barre oblique finale est acceptée des deux côtés.
     *
     * @return array|false Les valeurs trouvées, ou false si la route ne correspond pas.
     */
    private static function match(string $pattern, string $path)
    {
        $pattern = rtrim($pattern, '/');
        $path    = rtrim($path, '/');

        if ($pattern === '') {
            $pattern = '/';
        }

        if ($path === '') {
            $path = '/';
        }

        // Sans paramètre, une simple comparaison suffit.
        if (strpos($pattern, '{') === false) {
            return $pattern === $path ? [] : false;
        }

        $patternSegments = explode('/', $pattern);
        $pathSegments    = explode('/', $path);

        if (count($patternSegments) !== count($pathSegments)) {
            return false;
        }

        $params = [];

        foreach ($patternSegments as $index => $segment) {
            $value = $pathSegments[$index];

            // Une partie écrite {nom} accepte n'importe quel nombre entier.
            if (strlen($segment) > 1 && $segment[0] === '{' && substr($segment, -1) === '}') {
                if (!ctype_digit($value)) {
                    return false;
                }

                $params[] = (int) $value;
                continue;
            }

            if ($segment !== $value) {
                return false;
            }
        }

        return $params;
    }
}
