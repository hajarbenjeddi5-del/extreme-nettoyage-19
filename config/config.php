<?php
/**
 * Configuration générale du site — Extrême Nettoyage 19
 * Toutes les valeurs sensibles sont lues depuis les variables d'environnement
 * quand elles existent, avec une valeur de repli pour le développement local.
 */

// ---- Environnement -------------------------------------------------
define('APP_ENV', getenv('APP_ENV') ?: 'production'); // 'local' | 'production'
define('APP_DEBUG', APP_ENV === 'local');
/*define('APP_URL', getenv('APP_URL') ?: 'https://www.extreme-nettoyage19.ma');*/
define('APP_URL', 'https://www.extreme-nettoyage19.ma');

// ---- Base de données -------------------------------------------------
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'extreme_nettoyage_19');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// ---- Sécurité ----------------------------------------------------
// Générer une clé forte en production : bin2hex(random_bytes(32))
define('APP_SECRET_KEY', getenv('APP_SECRET_KEY') ?: 'CHANGE_ME_IN_PRODUCTION_ENV_VARIABLE');
define('SESSION_NAME', 'en19_session');
define('CSRF_TOKEN_NAME', 'csrf_token');
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_MINUTES', 15);

// ---- Upload de fichiers -----------------------------------------
define('UPLOAD_DIR', dirname(__DIR__) . '/public/uploads/');
define('UPLOAD_QUOTES_DIR', UPLOAD_DIR . 'quotes/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5 Mo
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);

// ---- Email (SMTP) -------------------------------------------------
define('MAIL_HOST', getenv('MAIL_HOST') ?: 'smtp.example.com');
define('MAIL_PORT', getenv('MAIL_PORT') ?: 587);
define('MAIL_USERNAME', getenv('MAIL_USERNAME') ?: 'contact@extreme-nettoyage19.ma');
define('MAIL_PASSWORD', getenv('MAIL_PASSWORD') ?: '');
define('MAIL_FROM_NAME', 'Extrême Nettoyage 19');
define('ADMIN_NOTIFICATION_EMAIL', getenv('ADMIN_NOTIFICATION_EMAIL') ?: 'admin@extreme-nettoyage19.ma');

// ---- Pagination -----------------------------------------------------
define('ADMIN_ITEMS_PER_PAGE', 15);
define('GALLERY_ITEMS_PER_PAGE', 12);

// ---- Rapport d'erreurs ------------------------------------------------
if (APP_DEBUG) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', dirname(__DIR__) . '/logs/php_errors.log');
    error_reporting(E_ALL & ~E_DEPRECATED);
}
