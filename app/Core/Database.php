<?php

namespace App\Core;

use PDO;
use PDOException;

/**
 * Connexion PDO unique (Singleton) à la base de données MySQL.
 * Utilise systématiquement des requêtes préparées (protection injection SQL).
 */
class Database
{
    private static ?PDO $instance = null;

    private function __construct()
    {
        // Constructeur privé : impossible d'instancier directement cette classe.
    }

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false, // vraies requêtes préparées côté MySQL
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // On ne log jamais les identifiants de connexion.
                error_log('Erreur de connexion BDD : ' . $e->getMessage());
                http_response_code(500);
                if (APP_DEBUG) {
                    die('Erreur de connexion à la base de données : ' . $e->getMessage());
                }
                die('Une erreur technique est survenue. Merci de réessayer plus tard.');
            }
        }

        return self::$instance;
    }

    // Empêche le clonage et la désérialisation du singleton.
    private function __clone() {}
    public function __wakeup()
    {
        throw new \Exception('Impossible de désérialiser un singleton.');
    }
}
