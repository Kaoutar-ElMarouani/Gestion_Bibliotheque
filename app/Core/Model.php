<?php

namespace App\Core;

use PDO;
use PDOStatement;

/** Classe mère des modèles (héritage). */
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /** Requête préparée : protège contre les injections SQL. */
    protected function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }
}
