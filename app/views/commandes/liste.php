<?php
$e = static fn($valeur) => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$titrePage = 'Commandes';
include __DIR__ . '/../partiels/entete.php';
$statuts = ['en_cours' => 'En cours', 'servie' => 'Servie', 'payee' => 'Payée', 'annulee' => 'Annulée'];
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">Ventes</p>
        <h1>Commandes</h1>
    </div>
    <?php if (!empty($peutCreer)): ?><a class="button" href="<?= $e($base) ?>/commandes/nouveau">Nouvelle commande</a><?php endif; ?>
</div>

<p class="list-summary"><?= (int) $total ?> commande<?= $total === 1 ? '' : 's' ?>.</p>
<?php if (!$commandes): ?>
    <p class="empty-state">Aucune commande pour le moment.</p>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th scope="col">N°</th><th scope="col">Date</th><th scope="col">Client</th><th scope="col">Saisie par</th><th scope="col">Statut</th><th scope="col">Total</th></tr>
            </thead>
            <tbody>
                <?php foreach ($commandes as $commande): ?>
                    <tr>
                        <td><a href="<?= $e($base) ?>/commandes/<?= (int) $commande['id'] ?>">#<?= (int) $commande['id'] ?></a></td>
                        <td><?= $e($commande['commande_le']) ?></td>
                        <td><?= $e($commande['client_nom']) ?></td>
                        <td><?= $e($commande['utilisateur_nom']) ?></td>
                        <td><?= $e($statuts[$commande['statut']] ?? $commande['statut']) ?></td>
                        <td><?= number_format((int) $commande['total'], 0, ',', ' ') ?> Ar</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php if ($nbPages > 1): ?>
    <nav class="pagination" aria-label="Pagination des commandes">
        <?php if ($page > 1): ?><a href="<?= $e($base) ?>/commandes?page=<?= (int) $page - 1 ?>">&larr; Précédent</a><?php endif; ?>
        <span>Page <?= (int) $page ?> sur <?= (int) $nbPages ?></span>
        <?php if ($page < $nbPages): ?><a href="<?= $e($base) ?>/commandes?page=<?= (int) $page + 1 ?>">Suivant &rarr;</a><?php endif; ?>
    </nav>
<?php endif; ?>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
