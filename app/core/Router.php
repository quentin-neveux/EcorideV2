<?php
// ======================================================
// EcoRide — Router central (MVC)
// Gère la correspondance URI → contrôleur → vue
// ======================================================

class Router
{
    private array $routes = [];

    // Enregistre une route GET
    public function get(string $path, string $action): void
    {
        $this->routes['GET'][$this->normalize($path)] = $action;
    }

    // Enregistre une route POST
    public function post(string $path, string $action): void
    {
        $this->routes['POST'][$this->normalize($path)] = $action;
    }

    // Nettoie les chemins pour éviter les doublons de slash
    private function normalize(string $path): string
    {
        return rtrim($path, '/') ?: '/';
    }

    // Lancement du routeur : identifie la route et la distribue
    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = $this->normalize(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');

        foreach ($this->routes[$method] ?? [] as $path => $action) {
            $pattern = preg_replace('#:([\w]+)#', '([\w-]+)', $path);
            if (preg_match("#^$pattern$#", $uri, $matches)) {
                array_shift($matches);
                $this->dispatch($action, $matches);
                return;
            }
        }

        // Aucun match trouvé → 404
        $this->notFound();
    }

    // Dispatch d'une route (ex: HomeController@index)
    private function dispatch(string $action, array $params = []): void
    {
        [$controllerName, $method] = explode('@', $action);

        $controllerFile = dirname(__DIR__) . "/controllers/{$controllerName}.php";
        if (!file_exists($controllerFile)) {
            $this->notFound("Contrôleur introuvable : $controllerName");
            return;
        }

        require_once $controllerFile;
        if (!class_exists($controllerName)) {
            $this->notFound("Classe non trouvée dans : $controllerName");
            return;
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $method)) {
            $this->notFound("Méthode '$method' absente dans $controllerName");
            return;
        }

        call_user_func_array([$controller, $method], $params);
    }

    // Gestion de la page 404
    private function notFound(string $message = null): void
    {
        http_response_code(404);

        $view404 = dirname(__DIR__) . '/views/404.php';
        if (file_exists($view404)) {
            include $view404;
        } else {
            echo "<h1>404 - Page non trouvée</h1>";
            if ($message) {
                echo "<p style='color:gray; font-family:sans-serif;'>$message</p>";
            }
        }
    }
}
