<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bibliothèque</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="barre">
    <a class="logo" href="index.php">📚 Bibliothèque</a>
    <nav>
        <?php foreach (['accueil' => 'Accueil', 'livres' => 'Livres', 'adherents' => 'Adhérents', 'emprunts' => 'Emprunts'] as $cle => $nom): ?>
            <a href="index.php?page=<?= $cle ?>" class="<?= ($_GET['page'] ?? 'accueil') === $cle ? 'actif' : '' ?>"><?= $nom ?></a>
        <?php endforeach; ?>
    </nav>
</header>
<main>
<?php if (isset($_SESSION['flash'])): ?>
    <p class="message <?= e($_SESSION['flash']['type']) ?>"><?= e($_SESSION['flash']['message']) ?></p>
    <?php unset($_SESSION['flash']); ?>
<?php endif; ?>
