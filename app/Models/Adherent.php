<?php

namespace App\Models;

use App\Core\Model;

class Adherent extends Model
{
    public function all(): array
    {
        return $this->query("SELECT * FROM adherents ORDER BY nom")->fetchAll();
    }

    public function emailExiste(string $email): bool
    {
        return (bool) $this->query("SELECT COUNT(*) FROM adherents WHERE email = ?", [$email])->fetchColumn();
    }

    public function create(string $nom, string $email): void
    {
        $this->query("INSERT INTO adherents (nom, email) VALUES (?, ?)", [$nom, $email]);
    }

    /** Refuse la suppression si l'adhérent a un historique d'emprunts. */
    public function delete(int $id): bool
    {
        if ($this->query("SELECT COUNT(*) FROM emprunts WHERE adherent_id = ?", [$id])->fetchColumn() > 0) {
            return false;
        }
        $this->query("DELETE FROM adherents WHERE id = ?", [$id]);
        return true;
    }
}
