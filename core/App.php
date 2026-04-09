<?php
/**
 * Routeur principal de l'application.
 * Parse l'URL, trouve la route correspondante et dispatche vers le bon contrôleur.
 */

class App
{
    private array $routes = [];

    // ── Enregistrement des routes ─────────────────────────────

    public function get(string $pattern, string $handler): void
    {
        $this->addRoute('GET', $pattern, $handler);
    }

    public function post(string $pattern, string $handler): void
    {
        $this->addRoute('POST', $pattern, $handler);
    }

    private function addRoute(string $method, string $pattern, string $handler): void
    {
        $this->routes[] = [
            'method'  => $method,
            'pattern' => $pattern,
            'handler' => $handler,
        ];
    }

    // ── Dispatch ──────────────────────────────────────────────

    public function run(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = $this->getUri();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            // Convertit le pattern en regex : {id} → (\d+), {slug} → ([a-z0-9\-]+)
            $regex = $this->patternToRegex($route['pattern']);

            if (preg_match($regex, $uri, $matches)) {
                array_shift($matches); // Supprime le match complet
                $this->dispatch($route['handler'], $matches);
                return;
            }
        }

        // Aucune route trouvée → 404
        $this->notFound();
    }

    /** Convertit un pattern de route en expression régulière */
    private function patternToRegex(string $pattern): string
    {
        $pattern = preg_replace('/\{id\}/',   '(\d+)',           $pattern);
        $pattern = preg_replace('/\{slug\}/', '([a-z0-9\-]+)',   $pattern);
        $pattern = preg_replace('/\{code\}/', '([A-Z0-9\-]+)',   $pattern);
        $pattern = preg_replace('/\{any\}/',  '([^/]+)',         $pattern);
        return '#^' . $pattern . '$#i';
    }

    /** Extrait l'URI propre (sans base path et sans query string) */
    private function getUri(): string
    {
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';

        // Supprime le query string
        $uri = strtok($requestUri, '?');

        // Supprime le sous-dossier de l'application (ex: /karacena)
        $basePath = parse_url(BASE_URL, PHP_URL_PATH) ?? '';
        if ($basePath && strpos($uri, $basePath) === 0) {
            $uri = substr($uri, strlen($basePath));
        }

        // Normalise les slashes
        $uri = '/' . trim($uri, '/');
        if ($uri === '//') {
            $uri = '/';
        }

        return $uri;
    }

    /** Instancie le contrôleur et appelle la méthode */
    private function dispatch(string $handler, array $params = []): void
    {
        [$controllerName, $method] = explode('@', $handler);

        $controllerFile = BASE_PATH . '/controllers/' . $controllerName . '.php';

        // Support des sous-dossiers (ex: admin/AdminController)
        if (!file_exists($controllerFile)) {
            $controllerFile = BASE_PATH . '/controllers/' . str_replace('/', DIRECTORY_SEPARATOR, $controllerName) . '.php';
        }

        if (!file_exists($controllerFile)) {
            die("Contrôleur introuvable : {$controllerName}");
        }

        require_once $controllerFile;

        // Extrait le nom de classe (dernier segment)
        $className = basename(str_replace('/', '\\', $controllerName));

        if (!class_exists($className)) {
            die("Classe introuvable : {$className}");
        }

        $controller = new $className();

        if (!method_exists($controller, $method)) {
            die("Méthode introuvable : {$className}::{$method}");
        }

        call_user_func_array([$controller, $method], $params);
    }

    /** Page 404 */
    private function notFound(): void
    {
        http_response_code(404);

        // Affiche une vue 404 si elle existe
        $view404 = VIEWS_PATH . '/errors/404.php';
        if (file_exists($view404)) {
            require VIEWS_PATH . '/layouts/header.php';
            require $view404;
            require VIEWS_PATH . '/layouts/footer.php';
        } else {
            echo '<h1>404 – Page non trouvée</h1>';
        }
    }
}
