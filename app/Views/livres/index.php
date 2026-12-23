<h1>Livres</h1>

<section class="carte">
    <h2><?= $edition ? 'Modifier le livre' : 'Ajouter un livre' ?></h2>
    <form method="post" action="index.php?page=livres&action=enregistrer" class="ligne">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= e($edition['id'] ?? 0) ?>">
        <input name="titre" placeholder="Titre" maxlength="150" required value="<?= e($edition['titre'] ?? '') ?>">
        <input name="auteur" placeholder="Auteur" maxlength="100" required value="<?= e($edition['auteur'] ?? '') ?>">
        <input name="annee" type="number" placeholder="Année" min="1000" max="<?= date('Y') ?>" required value="<?= e($edition['annee'] ?? '') ?>">
        <button><?= $edition ? 'Enregistrer' : 'Ajouter' ?></button>
        <?php if ($edition): ?><a href="index.php?page=livres">Annuler</a><?php endif; ?>
    </form>
</section>

<form method="get" action="index.php" class="ligne recherche">
    <input type="hidden" name="page" value="livres">
    <input name="q" placeholder="Rechercher un titre ou un auteur" value="<?= e($recherche) ?>">
    <button>Rechercher</button>
</form>

<div class="tableau">
<table>
    <tr><th>Titre</th><th>Auteur</th><th>Année</th><th>État</th><th>Actions</th></tr>
    <?php foreach ($livres as $livre): ?>
    <tr>
        <td><?= e($livre['titre']) ?></td>
        <td><?= e($livre['auteur']) ?></td>
        <td><?= e($livre['annee']) ?></td>
        <td><span class="badge <?= $livre['emprunte'] ? 'pris' : 'libre' ?>"><?= $livre['emprunte'] ? 'Emprunté' : 'Disponible' ?></span></td>
        <td class="actions">
            <a href="index.php?page=livres&modifier=<?= e($livre['id']) ?>">Modifier</a>
            <form method="post" action="index.php?page=livres&action=supprimer" onsubmit="return confirm('Supprimer ce livre ?')">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e($livre['id']) ?>">
                <button class="danger">Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$livres): ?><tr><td colspan="5">Aucun livre trouvé.</td></tr><?php endif; ?>
</table>
</div>
