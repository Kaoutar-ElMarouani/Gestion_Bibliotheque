<h1>Adhérents</h1>

<section class="carte">
    <h2>Ajouter un adhérent</h2>
    <form method="post" action="index.php?page=adherents&action=enregistrer" class="ligne">
        <?= csrf_field() ?>
        <input name="nom" placeholder="Nom complet" maxlength="100" required>
        <input name="email" type="email" placeholder="Email" maxlength="150" required>
        <button>Ajouter</button>
    </form>
</section>

<div class="tableau">
<table>
    <tr><th>Nom</th><th>Email</th><th>Actions</th></tr>
    <?php foreach ($adherents as $adherent): ?>
    <tr>
        <td><?= e($adherent['nom']) ?></td>
        <td><?= e($adherent['email']) ?></td>
        <td class="actions">
            <form method="post" action="index.php?page=adherents&action=supprimer" onsubmit="return confirm('Supprimer cet adhérent ?')">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= e($adherent['id']) ?>">
                <button class="danger">Supprimer</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$adherents): ?><tr><td colspan="3">Aucun adhérent.</td></tr><?php endif; ?>
</table>
</div>
