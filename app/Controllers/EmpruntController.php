<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Adherent;
use App\Models\Emprunt;
use App\Models\Livre;

class EmpruntController extends Controller
{
    private Emprunt $emprunts;

    public function __construct()
    {
        $this->emprunts = new Emprunt();
    }

    public function index(): void
    {
        // Seuls les livres disponibles sont proposés dans le formulaire
        $disponibles = array_filter((new Livre())->all(), fn(array $l) => !$l['emprunte']);

        $this->render('emprunts/index', [
            'emprunts'    => $this->emprunts->all(),
            'disponibles' => $disponibles,
            'adherents'   => (new Adherent())->all(),
        ]);
    }

    public function enregistrer(): void
    {
        if ($this->emprunts->emprunter((int) $this->input('livre_id'), (int) $this->input('adherent_id'))) {
            $this->redirect('emprunts', 'Emprunt enregistré.');
        }
        $this->redirect('emprunts', 'Emprunt impossible : livre indisponible.', 'erreur');
    }

    public function rendre(): void
    {
        if ($this->emprunts->rendre((int) $this->input('id'))) {
            $this->redirect('emprunts', 'Livre rendu.');
        }
        $this->redirect('emprunts', 'Ce livre est déjà rendu.', 'erreur');
    }
}
