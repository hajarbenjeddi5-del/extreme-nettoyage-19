<?php

namespace App\Core;

/**
 * Contrôleur de base : rendu des vues, protection CSRF, redirections,
 * messages flash et accès pratique à la session.
 */
abstract class Controller
{
    /**
     * Affiche une vue en l'enveloppant dans le layout principal du site.
     *
     * @param string $view   Chemin de la vue relatif à app/Views (ex: "home/index")
     * @param array  $data   Données transmises à la vue (extraites en variables)
     * @param string $layout Layout à utiliser ("layouts/main" ou "admin/layouts/main")
     */
    protected function render(string $view, array $data = [], string $layout = 'layouts/main'): void
    {
        extract($data);

        $viewFile = dirname(__DIR__) . "/Views/{$view}.php";
        if (!file_exists($viewFile)) {
            http_response_code(500);
            die("Vue introuvable : {$view}");
        }

        // La vue capture son propre contenu, injecté ensuite dans le layout.
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        $layoutFile = dirname(__DIR__) . "/Views/{$layout}.php";
        require $layoutFile;
    }

    /**
     * Réponse JSON (utilisée pour les endpoints AJAX / API légère).
     */
    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}
    protected function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        header('Location: ' . $referer);
        exit;
    }

    // ---- Messages flash (persistés un seul affichage via la session) ----
    protected function flash(string $key, string $message): void
    {
        $_SESSION['flash'][$key] = $message;
    }

    protected function getFlash(string $key): ?string
    {
        if (!empty($_SESSION['flash'][$key])) {
            $message = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $message;
        }
        return null;
    }

    // ---- Protection CSRF -------------------------------------------------
    protected function csrfToken(): string
    {
        if (empty($_SESSION[CSRF_TOKEN_NAME])) {
            $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }

    protected function verifyCsrf(): bool
    {
        $submitted = $_POST[CSRF_TOKEN_NAME] ?? '';
        $expected = $_SESSION[CSRF_TOKEN_NAME] ?? '';
        return $submitted !== '' && $expected !== '' && hash_equals($expected, $submitted);
    }

    protected function requireCsrf(): void
    {
        if (!$this->verifyCsrf()) {
            http_response_code(419);
            die('Session expirée ou requête invalide. Merci de recharger la page et de réessayer.');
        }
    }

    // ---- Entrées utilisateur --------------------------------------------
    protected function input(string $key, $default = null)
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        return is_string($value) ? trim($value) : $value;
    }
}
