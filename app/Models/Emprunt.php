<?php

namespace App\Models;

use App\Core\Model;

class Emprunt extends Model
{
    /** Historique : les emprunts en cours d'abord. */
    public function all(): array
    {
        return $this->query(
            "SELECT e.*, l.titre, a.nom
             FROM emprunts e
             JOIN livres l ON l.id = e.livre_id
             JOIN adherents a ON a.id = e.adherent_id
             ORDER BY (e.date_retour IS NULL) DESC, e.date_emprunt DESC, e.id DESC"
        )->fetchAll();
    }

    /**
     * Enregistre un emprunt si le livre est disponible.
     * La transaction et FOR UPDATE empêchent deux emprunts simultanés du même livre.
     */
    public function emprunter(int $livreId, int $adherentId): bool
    {
        $this->db->beginTransaction();

        $livre = $this->query("SELECT id FROM livres WHERE id = ? FOR UPDATE", [$livreId])->fetch();
        $adherent = $this->query("SELECT id FROM adherents WHERE id = ?", [$adherentId])->fetch();
        $dejaPris = $this->query(
            "SELECT id FROM emprunts WHERE livre_id = ? AND date_retour IS NULL FOR UPDATE",
            [$livreId]
        )->fetch();

        if (!$livre || !$adherent || $dejaPris) {
            $this->db->rollBack();
            return false;
        }

        $this->query(
            "INSERT INTO emprunts (livre_id, adherent_id, date_emprunt) VALUES (?, ?, CURDATE())",
            [$livreId, $adherentId]
        );
        $this->db->commit();
        return true;
    }

    public function rendre(int $id): bool
    {
        $stmt = $this->query("UPDATE emprunts SET date_retour = CURDATE() WHERE id = ? AND date_retour IS NULL", [$id]);
        return $stmt->rowCount() === 1;
    }

    public function nombreEnCours(): int
    {
        return (int) $this->query("SELECT COUNT(*) FROM emprunts WHERE date_retour IS NULL")->fetchColumn();
    }
}
