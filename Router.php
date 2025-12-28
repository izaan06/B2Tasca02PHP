<?php
class Router {
    // Array que emmagatzema totes les rutes
    private $routes = [];

    // Defineix una ruta GET
    public function get($path, $action) {
        $this->routes['GET'][$path] = $action;
    }

    // Defineix una ruta POST
    public function post($path, $action) {
        $this->routes['POST'][$path] = $action;
    }

    // Despatxa la ruta actual segons la URL i el mètode HTTP
    public function dispatch() {
        // Obté la part de la ruta sense paràmetres ni query string
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Treu la subcarpeta /mvc si existeix
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        if ($scriptName !== '/') {
            $uri = substr($uri, strlen($scriptName));
        }

        // Elimina la barra final
        $uri = rtrim($uri, '/');
        if ($uri === '') $uri = '/';

        // Obté el mètode HTTP (GET o POST)
        $method = $_SERVER['REQUEST_METHOD'];

        // Recorre totes les rutes registrades per aquest mètode
        foreach ($this->routes[$method] ?? [] as $route => $action) {
            // Substitueix {id} per un patró que detecti números
            $pattern = preg_replace('#\{id\}#', '([0-9]+)', $route);
            $pattern = "#^$pattern$#";

            // Comprova si la ruta coincideix amb l'URI
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches); // Elimina el match complet

                // Obté el controlador i el mètode
                [$controller, $methodName] = explode('@', $action);

                // Inclou el controlador
                require_once __DIR__ . "/controllers/$controller.php";

                // Crida el mètode del controlador passant els paràmetres
                call_user_func_array([new $controller, $methodName], $matches);
                return;
            }
        }

        // Si no hi ha coincidència, mostra 404
        require __DIR__ . "/views/home/404.php";
    }
}
