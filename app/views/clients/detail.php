<?php
$titrePage = 'Fiche client';
include __DIR__ . '/../partiels/entete.php';
$filAriane = [['Accueil', $base . '/'], ['Clients', $base . '/clients'], [$client['nom'], '']]; include __DIR__ . '/../partiels/fil_ariane.php';
$libelles = [
    'en_cours' => 'En cours',
    'servie'   => 'Servie',
    'payee'    => 'Payée',
    'annulee'  => 'Annulée',
];
?>
<p><a class="button button-secondary" href="<?= $base ?>/clients">&larr; Retour à la liste</a></p>

<h1><?= htmlspecialchars($client['nom']) ?></h1>
<?php if (!empty($peutSupprimer)): ?><p><a class="button button-danger" href="<?= htmlspecialchars($base) ?>/clients/<?= (int) $client['id'] ?>/supprimer">Supprimer le client</a></p><?php endif; ?>

<dl>
    <dt>E-mail</dt>
    <dd><?= htmlspecialchars($client['email'] ?? 'Non renseigné') ?></dd>

    <dt>Téléphone</dt>
    <dd><?= htmlspecialchars($client['telephone'] ?? 'Non renseigné') ?></dd>

    <dt>Client depuis le</dt>
    <dd><?= htmlspecialchars($client['cree_le']) ?></dd>
</dl>

<h2>Commandes</h2>

<?php if (!$commandes): ?>
    <p>Ce client n'a pas encore passé de commande.</p>
<?php else: ?>
    <table>
        <thead>
            <tr><th>N°</th><th>Date</th><th>Statut</th><th>Total (Ar)</th></tr>
        </thead>
        <tbody>
            <?php foreach ($commandes as $c): ?>
                <tr>
                    <td><?= (int) $c['id'] ?></td>
                    <td><?= htmlspecialchars($c['commande_le']) ?></td>
                    <td><?= htmlspecialchars($libelles[$c['statut']] ?? $c['statut']) ?></td>
                    <td><?= number_format((int) $c['total'], 0, ',', ' ') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
