<?php

/**
 * Point d'entrée unique de l'application (front controller).
 * Toutes les requêtes sont réécrites vers ce fichier via .htaccess
 */

declare(strict_types=1);

require dirname(__DIR__) . '/config/config.php';
require dirname(__DIR__) . '/app/Core/autoload.php';

// ---- Session sécurisée -------------------------------------------------
session_name(SESSION_NAME);
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'domain'   => '',
    'secure'   => !APP_DEBUG, // cookie transmis uniquement en HTTPS en production
    'httponly' => true,       // inaccessible en JavaScript
    'samesite' => 'Lax',
]);
session_start();

// ---- En-têtes de sécurité HTTP -----------------------------------------
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline' https:; script-src 'self' 'unsafe-inline' https:; font-src 'self' https: data:; frame-src 'self' https://www.google.com https://maps.google.com;");
use App\Core\Router;

require dirname(__DIR__) . '/routes/web.php'; // $router y est peuplé

/** @var Router $router */
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);