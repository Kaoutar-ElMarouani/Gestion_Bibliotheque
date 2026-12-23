<?php

namespace App\Models;

use App\Core\Model;

class Livre extends Model
{
    // Un livre est "emprunté" s'il a un emprunt sans date de retour
    private const SELECT = "SELECT l.*, EXISTS(
            SELECT 1 FROM emprunts e WHERE e.livre_id = l.id AND e.date_retour IS NULL
        ) AS emprunte FROM livres l";

    /** Tous les livres, avec recherche facultative sur le titre ou l'auteur. */
    public function all(string $recherche = ''): array
    {
        $motif = "%$recherche%";
        $sql = self::SELECT . " WHERE l.titre LIKE ? OR l.auteur LIKE ? ORDER BY l.titre";
        return $this->query($sql, [$motif, $motif])->fetchAll();
    }

    public function find(int $id): ?array
    {
        return $this->query(self::SELECT . " WHERE l.id = ?", [$id])->fetch() ?: null;
    }

    public function create(string $titre, string $auteur, int $annee): void
    {
        $this->query("INSERT INTO livres (titre, auteur, annee) VALUES (?, ?, ?)", [$titre, $auteur, $annee]);
    }

    public function update(int $id, string $titre, string $auteur, int $annee): void
    {
        $this->query("UPDATE livres SET titre = ?, auteur = ?, annee = ? WHERE id = ?", [$titre, $auteur, $annee, $id]);
    }

    /** Refuse la suppression si le livre a un historique d'emprunts. */
    public function delete(int $id): bool
    {
        if ($this->query("SELECT COUNT(*) FROM emprunts WHERE livre_id = ?", [$id])->fetchColumn() > 0) {
            return false;
        }
        $this->query("DELETE FROM livres WHERE id = ?", [$id]);
        return true;
    }
}
