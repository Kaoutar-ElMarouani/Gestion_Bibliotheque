<?php

namespace App\Core;

/** Classe mère des contrôleurs. */
abstract class Controller
{
    /** Affiche une vue à l'intérieur du gabarit commun. */
    protected function render(string $vue, array $donnees = []): void
    {
        extract($donnees); // ['livres' => ...] devient la variable $livres
        $views = __DIR__ . '/../Views';
        require "$views/layout/header.php";
        require "$views/$vue.php";
        require "$views/layout/footer.php";
    }

    /** Enregistre un message puis redirige vers une autre page. */
    protected function redirect(string $page, string $message = '', string $type = 'succes'): never
    {
        if ($message !== '') {
            $_SESSION['flash'] = ['message' => $message, 'type' => $type];
        }
        header("Location: index.php?page=$page");
        exit;
    }

    /** Lit un champ de formulaire sans espaces inutiles. */
    protected function input(string $nom): string
    {
        $valeur = $_POST[$nom] ?? '';
        return is_string($valeur) ? trim($valeur) : '';
    }
}
