<?php

/**
 * Autoloader PSR-4 léger : App\Controllers\HomeController
 * -> app/Controllers/HomeController.php
 * (En production, préférer Composer : "psr-4": { "App\\": "app/" })
 */
spl_autoload_register(function (string $class) {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/'; // dossier /app

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return; // ne concerne pas notre namespace
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
