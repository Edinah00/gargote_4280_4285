<?php
$titrePage = 'Clients';
include __DIR__ . '/../partiels/entete.php';
$e = static fn($valeur) => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$urlPage = static fn(int $numero): string => liste_url_page($base, '/clients', $criteres, $numero);
?>
<h1>Clients</h1>
<?php if (!empty($peutVoirCorbeille)): ?><p><a class="button button-secondary" href="<?= $e($base) ?>/clients/supprimes">Clients supprimés</a></p><?php endif; ?>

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
<form class="filter-form" method="get" action="<?= $e($base) ?>/clients">
    <div class="filter-field filter-search"><label for="q">Rechercher un client</label><input type="search" id="q" name="q" data-recherche-auto value="<?= $e($recherche) ?>" placeholder="Nom, e-mail ou téléphone"></div>
    <div class="filter-field"><label for="tri">Trier par</label><select id="tri" name="tri"><option value="nom" <?= $criteres['tri'] === 'nom' ? 'selected' : '' ?>>Nom</option><option value="date" <?= $criteres['tri'] === 'date' ? 'selected' : '' ?>>Date de création</option></select></div>
    <div class="filter-field"><label for="ordre">Ordre</label><select id="ordre" name="ordre"><option value="asc" <?= $criteres['ordre'] === 'asc' ? 'selected' : '' ?>>Croissant</option><option value="desc" <?= $criteres['ordre'] === 'desc' ? 'selected' : '' ?>>Décroissant</option></select></div>
    <div class="filter-actions"><button type="submit">Filtrer</button><a class="button button-secondary button-small" href="<?= liste_url($base, '/clients') ?>">Réinitialiser</a></div>
</form>

<?php if (!empty($peutModifier)): ?><p><a class="button" href="<?= $e($base) ?>/clients/nouveau">Nouveau client</a></p><?php endif; ?>
<p class="list-summary"><?= (int) $total ?> client(s) au total, page <?= (int) $page ?> sur <?= (int) $nbPages ?>.</p>
<?php if (empty($clients)): ?>
    <?php if ($filtresActifs): ?><div class="empty-state"><h2>Aucun résultat pour ces critères</h2><p><a href="<?= liste_url($base, '/clients') ?>">Réinitialiser les critères</a></p></div>
    <?php else: ?><p class="empty-state">Aucun client pour le moment.</p><?php endif; ?>
<?php else: ?>
<div class="table-wrap"><table>
    <thead><tr>
        <?php foreach (['nom' => 'Nom', 'date' => 'Date de création'] as $colonne => $libelle): ?>
            <th scope="col" aria-sort="<?= $criteres['tri'] === $colonne ? ($criteres['ordre'] === 'asc' ? 'ascending' : 'descending') : 'none' ?>"><a href="<?= liste_url_tri($base, '/clients', $criteres, $colonne, $criteres['tri'], $criteres['ordre']) ?>"><?= $e($libelle) ?><?= $criteres['tri'] === $colonne ? ($criteres['ordre'] === 'asc' ? ' ▲' : ' ▼') : '' ?></a></th>
        <?php endforeach; ?>
        <th scope="col">E-mail</th><th scope="col">Téléphone</th><th scope="col">Actions</th>
    </tr></thead>
    <tbody><?php foreach ($clients as $c): ?><tr>
        <td><a href="<?= $e($base) ?>/clients/<?= (int) $c['id'] ?>"><?= $e($c['nom']) ?></a></td>
        <td><?= $e($c['cree_le'] ?? '') ?></td><td><?= $e($c['email'] ?? '') ?></td><td><?= $e($c['telephone'] ?? '') ?></td>
        <td><?php if (!empty($peutModifier)): ?><a href="<?= $e($base) ?>/clients/<?= (int) $c['id'] ?>/modifier">Modifier</a><?php endif; ?><?php if (!empty($peutModifier) && !empty($peutSupprimer)): ?> · <?php endif; ?><?php if (!empty($peutSupprimer)): ?><a href="<?= $e($base) ?>/clients/<?= (int) $c['id'] ?>/supprimer">Supprimer</a><?php endif; ?></td>
    </tr><?php endforeach; ?></tbody>
</table></div>
<?php endif; ?>

<?php if ($nbPages > 1): ?><nav class="pagination" aria-label="Pagination des clients">
    <?php if ($page > 1): ?><a href="<?= $urlPage($page - 1) ?>">Précédent</a><?php endif; ?>
    <?php for ($i = 1; $i <= $nbPages; $i++): ?><?php if ($i === $page): ?><strong aria-current="page"><?= (int) $i ?></strong><?php else: ?><a href="<?= $urlPage($i) ?>"><?= (int) $i ?></a><?php endif; ?><?php endfor; ?>
    <?php if ($page < $nbPages): ?><a href="<?= $urlPage($page + 1) ?>">Suivant</a><?php endif; ?>
</nav><?php endif; ?>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
