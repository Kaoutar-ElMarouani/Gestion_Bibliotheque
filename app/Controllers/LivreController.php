<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Livre;

class LivreController extends Controller
{
    private Livre $livres;

    public function __construct()
    {
        $this->livres = new Livre();
    }

    /** Liste + recherche + formulaire d'ajout ou de modification. */
    public function index(): void
    {
        $recherche = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $id = (int) ($_GET['modifier'] ?? 0);

        $this->render('livres/index', [
            'livres'    => $this->livres->all($recherche),
            'recherche' => $recherche,
            'edition'   => $id ? $this->livres->find($id) : null,
        ]);
    }

    /** Ajoute un livre, ou le modifie si un id est envoyé. */
    public function enregistrer(): void
    {
        $id     = (int) $this->input('id');
        $titre  = $this->input('titre');
        $auteur = $this->input('auteur');
        $annee  = (int) $this->input('annee');

        // Validation côté serveur
        if ($titre === '' || $auteur === '' || mb_strlen($titre) > 150 || mb_strlen($auteur) > 100
            || $annee < 1000 || $annee > (int) date('Y')) {
            $this->redirect('livres', 'Vérifiez le titre, l\'auteur et l\'année.', 'erreur');
        }

        if ($id > 0) {
            $this->livres->update($id, $titre, $auteur, $annee);
            $this->redirect('livres', 'Livre modifié.');
        }
        $this->livres->create($titre, $auteur, $annee);
        $this->redirect('livres', 'Livre ajouté.');
    }

    public function supprimer(): void
    {
        if ($this->livres->delete((int) $this->input('id'))) {
            $this->redirect('livres', 'Livre supprimé.');
        }
        $this->redirect('livres', 'Impossible : ce livre a un historique d\'emprunts.', 'erreur');
    }
}
