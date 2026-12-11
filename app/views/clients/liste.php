<?php $titrePage = 'Clients'; include __DIR__ . '/../partiels/entete.php'; ?>
<h1>Clients</h1>

<?php if (!empty($peutEcrire)): ?><p><a class="button" href="<?= $base ?>/clients/nouveau">Nouveau client</a></p><?php endif; ?>
<table>
    <thead>
        <tr><th>Nom</th><th>E-mail</th><th>Téléphone</th></tr>
    </thead>
    <tbody>
        <?php if (empty($clients)): ?>
            <tr>
                <td colspan="<?= !empty($peutEcrire) ? (!empty($peutSupprimer) ? 5 : 4) : 3 ?>">Aucun client pour le moment.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($clients as $c): ?>
                <tr>
                    <td><a href="<?= $base ?>/clients/<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></a></td>
                    <td><?= htmlspecialchars($c['email'] ?? '') ?></td>
                    <td><?= htmlspecialchars($c['telephone'] ?? '') ?></td>
                    <?php if (!empty($peutEcrire)): ?><td><a href="<?= $base ?>/clients/<?= (int) $c['id'] ?>/modifier">Modifier</a></td><?php endif; ?>
                    <?php if (!empty($peutSupprimer)): ?><td><a href="<?= $base ?>/clients/<?= (int) $c['id'] ?>/supprimer">Supprimer</a></td><?php endif; ?>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
<?php if ($nbPages > 1): ?>
    <nav aria-label="Pagination des clients">
        <?php if ($page > 1): ?>
            <a href="<?= $base ?>/clients?page=<?= $page - 1 ?>">Précédent</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $nbPages; $i++): ?>
            <?php if ($i === $page): ?>
                <strong aria-current="page"><?= $i ?></strong>
            <?php else: ?>
                <a href="<?= $base ?>/clients?page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($page < $nbPages): ?>
            <a href="<?= $base ?>/clients?page=<?= $page + 1 ?>">Suivant</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>

<p><?= $total ?> client(s) au total, page <?= $page ?> sur <?= $nbPages ?>.</p>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
