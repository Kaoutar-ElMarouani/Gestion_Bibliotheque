<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Adherent;
use App\Models\Emprunt;
use App\Models\Livre;

class AccueilController extends Controller
{
    /** Tableau de bord : quelques chiffres. */
    public function index(): void
    {
        $this->render('accueil/index', [
            'nbLivres'    => count((new Livre())->all()),
            'nbAdherents' => count((new Adherent())->all()),
            'nbEmprunts'  => (new Emprunt())->nombreEnCours(),
        ]);
    }
}
