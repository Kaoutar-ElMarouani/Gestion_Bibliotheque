<?php
// Point d'entrée unique : toutes les pages passent par ici (front controller).

require __DIR__ . '/../vendor/autoload.php'; // autoload généré par Composer
require __DIR__ . '/../app/Core/helpers.php';

use App\Controllers\AccueilController;
use App\Controllers\AdherentController;
use App\Controllers\EmpruntController;
use App\Controllers\LivreController;

session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

// Routes : page => [contrôleur, actions GET, actions POST]
$routes = [
    'accueil'   => [AccueilController::class, ['index'], []],
    'livres'    => [LivreController::class, ['index'], ['enregistrer', 'supprimer']],
    'adherents' => [AdherentController::class, ['index'], ['enregistrer', 'supprimer']],
    'emprunts'  => [EmpruntController::class, ['index'], ['enregistrer', 'rendre']],
];

$page    = $_GET['page'] ?? 'accueil';
$action  = $_GET['action'] ?? 'index';
$enPost  = $_SERVER['REQUEST_METHOD'] === 'POST';
$route   = is_string($page) ? ($routes[$page] ?? null) : null;
$permises = $route ? $route[$enPost ? 2 : 1] : [];

if (!in_array($action, $permises, true)) {
    http_response_code(404);
    exit('Page introuvable.');
}

// Vérification du jeton CSRF pour tous les formulaires
if ($enPost && !hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
    http_response_code(403);
    exit('Formulaire expiré, rechargez la page.');
}

try {
    $controleur = new $route[0]();
    $controleur->$action();
} catch (PDOException $ex) {
    error_log($ex->getMessage()); // le détail reste dans le journal du serveur
    http_response_code(500);
    exit('Erreur de base de données. Vérifiez que MySQL est démarré et que schema.sql est importé.');
}
