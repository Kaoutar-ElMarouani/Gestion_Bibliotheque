<?php

namespace App\Core;

use PDO;

/** Fournit une seule connexion PDO partagée par toute l'application. */
class Database
{
    private static ?PDO $pdo = null;

    public static function getConnection(): PDO
    {
        // On ne se connecte qu'à la première demande
        if (self::$pdo === null) {
            $c = require __DIR__ . '/../../config/config.php';
            $dsn = "mysql:host={$c['host']};port={$c['port']};dbname={$c['dbname']};charset=utf8mb4";
            self::$pdo = new PDO($dsn, $c['user'], $c['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$pdo;
    }
}
