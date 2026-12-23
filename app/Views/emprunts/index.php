<h1>Emprunts</h1>

<section class="carte">
    <h2>Nouvel emprunt</h2>
    <form method="post" action="index.php?page=emprunts&action=enregistrer" class="ligne">
        <?= csrf_field() ?>
        <select name="livre_id" required>
            <option value="">Choisir un livre disponible</option>
            <?php foreach ($disponibles as $livre): ?>
                <option value="<?= e($livre['id']) ?>"><?= e($livre['titre']) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="adherent_id" required>
            <option value="">Choisir un adhérent</option>
            <?php foreach ($adherents as $adherent): ?>
                <option value="<?= e($adherent['id']) ?>"><?= e($adherent['nom']) ?></option>
            <?php endforeach; ?>
        </select>
        <button>Emprunter</button>
    </form>
</section>

<div class="tableau">
<table>
    <tr><th>Livre</th><th>Adhérent</th><th>Emprunté le</th><th>Retour</th></tr>
    <?php foreach ($emprunts as $emprunt): ?>
    <tr>
        <td><?= e($emprunt['titre']) ?></td>
        <td><?= e($emprunt['nom']) ?></td>
        <td><?= date('d/m/Y', strtotime($emprunt['date_emprunt'])) ?></td>
        <td class="actions">
            <?php if ($emprunt['date_retour']): ?>
                <?= date('d/m/Y', strtotime($emprunt['date_retour'])) ?>
            <?php else: ?>
                <form method="post" action="index.php?page=emprunts&action=rendre">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= e($emprunt['id']) ?>">
                    <button>Rendre</button>
                </form>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
    <?php if (!$emprunts): ?><tr><td colspan="4">Aucun emprunt.</td></tr><?php endif; ?>
</table>
</div>
