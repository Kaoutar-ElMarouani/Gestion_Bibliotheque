<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Adherent;

class AdherentController extends Controller
{
    private Adherent $adherents;

    public function __construct()
    {
        $this->adherents = new Adherent();
    }

    public function index(): void
    {
        $this->render('adherents/index', ['adherents' => $this->adherents->all()]);
    }

    public function enregistrer(): void
    {
        $nom   = $this->input('nom');
        $email = $this->input('email');

        if ($nom === '' || mb_strlen($nom) > 100 || strlen($email) > 150
            || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->redirect('adherents', 'Nom ou email invalide.', 'erreur');
        }
        if ($this->adherents->emailExiste($email)) {
            $this->redirect('adherents', 'Cet email est déjà utilisé.', 'erreur');
        }

        $this->adherents->create($nom, $email);
        $this->redirect('adherents', 'Adhérent ajouté.');
    }

    public function supprimer(): void
    {
        if ($this->adherents->delete((int) $this->input('id'))) {
            $this->redirect('adherents', 'Adhérent supprimé.');
        }
        $this->redirect('adherents', 'Impossible : cet adhérent a un historique d\'emprunts.', 'erreur');
    }
}
