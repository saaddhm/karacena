<?php
/**
 * Contrôleur de base.
 * Fournit le rendu des vues, la gestion des sessions et des redirections.
 */

abstract class Controller
{
    // ── Rendu des vues ────────────────────────────────────────

    /**
     * Charge une vue en lui passant des données.
     *
     * @param string $view   Chemin relatif à /views/ (ex: 'home/index')
     * @param array  $data   Variables disponibles dans la vue
     * @param bool   $layout Utiliser ou non le layout principal
     */
    protected function render(string $view, array $data = [], bool $layout = true): void
    {
        // Rend les clés du tableau disponibles comme variables dans la vue
        extract($data, EXTR_SKIP);

        $viewFile = VIEWS_PATH . '/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            die("Vue introuvable : {$viewFile}");
        }

        if ($layout) {
            require VIEWS_PATH . '/layouts/header.php';
            require $viewFile;
            require VIEWS_PATH . '/layouts/footer.php';
        } else {
            require $viewFile;
        }
    }

    /**
     * Charge une vue admin avec le layout d'administration.
     */
    protected function renderAdmin(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $viewFile = VIEWS_PATH . '/admin/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewFile)) {
            die("Vue admin introuvable : {$viewFile}");
        }

        require VIEWS_PATH . '/layouts/admin_header.php';
        require $viewFile;
        require VIEWS_PATH . '/layouts/admin_footer.php';
    }

    /**
     * Affiche une vue sans aucun layout (ex : ticket imprimable, réponse JSON).
     */
    protected function renderRaw(string $viewFile, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        if (!file_exists($viewFile)) {
            die("Vue introuvable : {$viewFile}");
        }
        require $viewFile;
    }

    // ── Redirections ──────────────────────────────────────────

    /**
     * Redirige vers une URL relative à BASE_URL.
     */
    protected function redirect(string $path = ''): never
    {
        header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
        exit;
    }

    /**
     * Redirige vers une URL absolue.
     */
    protected function redirectAbsolute(string $url): never
    {
        header('Location: ' . $url);
        exit;
    }

    // ── Sessions et messages flash ────────────────────────────

    /**
     * Définit un message flash (succès, erreur, info).
     */
    protected function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'][$type] = $message;
    }

    /**
     * Récupère et supprime un message flash.
     */
    protected function getFlash(string $type): ?string
    {
        if (isset($_SESSION['flash'][$type])) {
            $msg = $_SESSION['flash'][$type];
            unset($_SESSION['flash'][$type]);
            return $msg;
        }
        return null;
    }

    // ── Sécurité ──────────────────────────────────────────────

    /**
     * Vérifie que l'admin est connecté, sinon redirige vers la page de login.
     */
    protected function requireAdmin(): void
    {
        if (empty($_SESSION['admin_id'])) {
            $this->redirect('admin/login');
        }
    }

    /**
     * Retourne la valeur POST nettoyée ou null.
     */
    protected function post(string $key, mixed $default = null): mixed
    {
        return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
    }

    /**
     * Retourne la valeur GET nettoyée ou null.
     */
    protected function get(string $key, mixed $default = null): mixed
    {
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }

    /**
     * Répond en JSON (pour les requêtes AJAX).
     */
    protected function json(array $data, int $statusCode = 200): never
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Vérifie le token CSRF. Lance une exception si invalide.
     */
    protected function verifyCsrf(): void
    {
        $token = $_POST[CSRF_TOKEN_NAME] ?? '';
        if (!Security::verifyCsrfToken($token)) {
            http_response_code(403);
            die('Token CSRF invalide. Veuillez rafraîchir la page et réessayer.');
        }
    }
}
