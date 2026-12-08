<h1>Clients</h1>

<?php if ($flash): ?>
    <p role="status"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>

<p><a href="<?= $base ?>/clients/nouveau">Nouveau client</a></p>

<table>
    <thead>
        <tr><th>Nom</th><th>E-mail</th><th>Téléphone</th></tr>
    </thead>
    <tbody>
        <?php foreach ($clients as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['nom']) ?></td>
                <td><?= htmlspecialchars($c['email'] ?? '') ?></td>
                <td><?= htmlspecialchars($c['telephone'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>