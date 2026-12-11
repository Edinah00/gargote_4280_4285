<?php
$e = static fn($valeur) => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$titrePage = 'Commandes';
include __DIR__ . '/../partiels/entete.php';
$statuts = ['en_cours' => 'En cours', 'servie' => 'Servie', 'payee' => 'Payée', 'annulee' => 'Annulée'];
$urlPage = static fn(int $numero): string => liste_url_page($base, '/commandes', $criteres, $numero);
?>
<div class="page-heading">
    <div><p class="eyebrow">Ventes</p><h1>Commandes</h1></div>
    <?php if (!empty($peutCreer)): ?><a class="button" href="<?= $e($base) ?>/commandes/nouveau">Nouvelle commande</a><?php endif; ?>
</div>

<form class="filter-form" method="get" action="<?= $e($base) ?>/commandes">
    <div class="filter-field filter-search"><label for="q">Rechercher un numéro ou un client</label><input type="search" id="q" name="q" data-recherche-auto value="<?= $e($recherche) ?>"></div>
    <div class="filter-field"><label for="statut">Statut</label><select id="statut" name="statut"><option value="">Tous</option>
        <?php foreach ($statuts as $valeur => $libelle): ?><option value="<?= $e($valeur) ?>" <?= $criteres['statut'] === $valeur ? 'selected' : '' ?>><?= $e($libelle) ?></option><?php endforeach; ?>
    </select></div>
    <div class="filter-field"><label for="date_debut">Date de début</label><input type="date" id="date_debut" name="date_debut" value="<?= $e($criteres['date_debut']) ?>"></div>
    <div class="filter-field"><label for="date_fin">Date de fin</label><input type="date" id="date_fin" name="date_fin" value="<?= $e($criteres['date_fin']) ?>"></div>
    <div class="filter-field"><label><input type="checkbox" name="en_retard" value="1" <?= ($criteres['en_retard'] ?? '') === '1' ? 'checked' : '' ?>> En cours depuis plus de 30 min</label></div>
    <div class="filter-field"><label for="tri">Trier par</label><select id="tri" name="tri">
        <?php foreach (['numero' => 'Numéro', 'date' => 'Date', 'client' => 'Client', 'statut' => 'Statut', 'total' => 'Total'] as $valeur => $libelle): ?><option value="<?= $e($valeur) ?>" <?= $criteres['tri'] === $valeur ? 'selected' : '' ?>><?= $e($libelle) ?></option><?php endforeach; ?>
    </select></div>
    <div class="filter-field"><label for="ordre">Ordre</label><select id="ordre" name="ordre"><option value="asc" <?= $criteres['ordre'] === 'asc' ? 'selected' : '' ?>>Croissant</option><option value="desc" <?= $criteres['ordre'] === 'desc' ? 'selected' : '' ?>>Décroissant</option></select></div>
    <div class="filter-actions"><button type="submit">Filtrer</button><a class="button button-secondary button-small" href="<?= liste_url($base, '/commandes') ?>">Réinitialiser</a></div>
</form>

<p class="list-summary"><?= (int) $total ?> commande<?= $total === 1 ? '' : 's' ?>.</p>
<?php if (!$commandes): ?>
    <?php if ($filtresActifs): ?><div class="empty-state"><h2>Aucun résultat pour ces critères</h2><p><a href="<?= liste_url($base, '/commandes') ?>">Réinitialiser les critères</a></p></div>
    <?php else: ?><div class="empty-state"><h2>Aucune commande pour le moment</h2><p>Créez une commande pour enregistrer une vente.</p><?php if (!empty($peutCreer)): ?><p><a class="button" href="<?= $e($base) ?>/commandes/nouveau">Créer la première commande</a></p><?php endif; ?></div><?php endif; ?>
<?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr>
            <?php foreach (['numero' => 'N°', 'date' => 'Date', 'client' => 'Client'] as $colonne => $libelle): ?>
                <th scope="col" aria-sort="<?= $criteres['tri'] === $colonne ? ($criteres['ordre'] === 'asc' ? 'ascending' : 'descending') : 'none' ?>"><a href="<?= liste_url_tri($base, '/commandes', $criteres, $colonne, $criteres['tri'], $criteres['ordre']) ?>"><?= $e($libelle) ?><?= $criteres['tri'] === $colonne ? ($criteres['ordre'] === 'asc' ? ' ▲' : ' ▼') : '' ?></a></th>
            <?php endforeach; ?>
            <th scope="col">Saisie par</th>
            <?php foreach (['statut' => 'Statut', 'total' => 'Total'] as $colonne => $libelle): ?>
                <th scope="col" aria-sort="<?= $criteres['tri'] === $colonne ? ($criteres['ordre'] === 'asc' ? 'ascending' : 'descending') : 'none' ?>"><a href="<?= liste_url_tri($base, '/commandes', $criteres, $colonne, $criteres['tri'], $criteres['ordre']) ?>"><?= $e($libelle) ?><?= $criteres['tri'] === $colonne ? ($criteres['ordre'] === 'asc' ? ' ▲' : ' ▼') : '' ?></a></th>
            <?php endforeach; ?>
        </tr></thead>
        <tbody><?php foreach ($commandes as $commande): ?><tr>
            <td><a href="<?= $e($base) ?>/commandes/<?= (int) $commande['id'] ?>">#<?= (int) $commande['id'] ?></a></td>
            <td><?= $e($commande['commande_le']) ?></td><td><?= $e($commande['client_nom']) ?></td><td><?= $e($commande['utilisateur_nom']) ?></td>
            <td><?= $e($statuts[$commande['statut']] ?? $commande['statut']) ?></td><td><?= number_format((int) $commande['total'], 0, ',', ' ') ?> Ar</td>
        </tr><?php endforeach; ?></tbody>
    </table></div>
<?php endif; ?>

<?php if ($nbPages > 1): ?><nav class="pagination" aria-label="Pagination des commandes">
    <?php if ($page > 1): ?><a href="<?= $urlPage($page - 1) ?>">&larr; Précédent</a><?php endif; ?>
    <span>Page <?= (int) $page ?> sur <?= (int) $nbPages ?></span>
    <?php if ($page < $nbPages): ?><a href="<?= $urlPage($page + 1) ?>">Suivant &rarr;</a><?php endif; ?>
</nav><?php endif; ?>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
