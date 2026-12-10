<?php $titrePage = 'Clients'; include __DIR__ . '/../partiels/entete.php'; ?>
<h1>Clients</h1>

<?php if ($flash): ?>
    <p role="status"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>
<?php if ($erreur): ?>
    <p role="alert"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<p><a class="button" href="<?= $base ?>/clients/nouveau">Nouveau client</a></p>
<table>
    <thead>
        <tr><th>Nom</th><th>E-mail</th><th>Téléphone</th></tr>
    </thead>
    <tbody>
        <?php if (empty($clients)): ?>
            <tr>
                <td colspan="5">Aucun client pour le moment.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($clients as $c): ?>
                <tr>
                    <td><a href="<?= $base ?>/clients/<?= (int) $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></a></td>
                    <td><?= htmlspecialchars($c['email'] ?? '') ?></td>
                    <td><?= htmlspecialchars($c['telephone'] ?? '') ?></td>
                    <td><a href="<?= $base ?>/clients/<?= (int) $c['id'] ?>/modifier">Modifier</a></td>
                    <td><a href="<?= $base ?>/clients/<?= (int) $c['id'] ?>/supprimer">Supprimer</a></td>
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
