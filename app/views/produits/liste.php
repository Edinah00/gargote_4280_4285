<?php
$titrePage = 'Produits';
include __DIR__ . '/../partiels/entete.php';
$urlPage = static fn(int $numero): string => liste_url_page($base, '/produits', $criteres, $numero);
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">Catalogue</p>
        <h1>Produits</h1>
    </div>
    <?php if ($peutModifier): ?>
        <a class="button" href="<?= htmlspecialchars($base) ?>/produits/nouveau">Nouveau produit</a>
    <?php endif; ?>
    <?php if (!empty($peutVoirCorbeille)): ?><a class="button button-secondary" href="<?= htmlspecialchars($base) ?>/produits/supprimes">Produits supprimés</a><?php endif; ?>
</div>

<form class="filter-form" method="get" action="<?= htmlspecialchars($base) ?>/produits">
    <div class="filter-field filter-search">
        <label for="q">Rechercher un produit</label>
        <input type="search" id="q" name="q" data-recherche-auto value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ex. : riz, boisson…">
    </div>
    <div class="filter-field">
        <label for="categorie_id">Catégorie</label>
        <select id="categorie_id" name="categorie_id">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= (int) $categorie['id'] ?>" <?= $categorieId === (int) $categorie['id'] ? 'selected' : '' ?>><?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="filter-field">
        <label for="disponible">Disponibilité</label>
        <select id="disponible" name="disponible">
            <option value="">Toutes</option>
            <option value="1" <?= $disponibilite === '1' ? 'selected' : '' ?>>Disponible</option>
            <option value="0" <?= $disponibilite === '0' ? 'selected' : '' ?>>Indisponible</option>
        </select>
    </div>
    <div class="filter-field"><label><input type="checkbox" name="stock_bas" value="1" <?= ($criteres['stock_bas'] ?? '') === '1' ? 'checked' : '' ?>> Stock sous le seuil</label></div>
    <div class="filter-field">
        <label for="tri">Trier par</label>
        <select id="tri" name="tri">
            <option value="nom" <?= $tri === 'nom' ? 'selected' : '' ?>>Nom</option>
            <option value="prix" <?= $tri === 'prix' ? 'selected' : '' ?>>Prix</option>
            <option value="stock" <?= $tri === 'stock' ? 'selected' : '' ?>>Stock</option>
            <option value="categorie" <?= $tri === 'categorie' ? 'selected' : '' ?>>Catégorie</option>
        </select>
    </div>
    <div class="filter-field">
        <label for="ordre">Ordre</label>
        <select id="ordre" name="ordre">
            <option value="asc" <?= $ordre === 'asc' ? 'selected' : '' ?>>Croissant</option>
            <option value="desc" <?= $ordre === 'desc' ? 'selected' : '' ?>>Décroissant</option>
        </select>
    </div>
    <div class="filter-actions">
        <button type="submit">Filtrer</button>
        <a class="button button-secondary button-small" href="<?= liste_url($base, '/produits') ?>">Réinitialiser</a>
    </div>
</form>

<p class="list-summary" aria-live="polite"><?= (int) $total ?> produit<?= $total > 1 ? 's' : '' ?> trouvé<?= $total > 1 ? 's' : '' ?>.</p>

<?php if (!$produits): ?>
    <div class="empty-state">
        <?php if ($filtresActifs): ?>
            <h2>Aucun résultat pour ces critères</h2>
            <p><a href="<?= liste_url($base, '/produits') ?>">Réinitialiser les critères</a></p>
        <?php else: ?>
            <h2>Aucun produit pour le moment</h2>
            <p>Ajoutez un produit pour le proposer dans les commandes.</p>
            <?php if ($peutModifier): ?><p><a class="button" href="<?= htmlspecialchars($base) ?>/produits/nouveau">Ajouter le premier produit</a></p><?php endif; ?>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr>
                <?php foreach (['nom' => 'Produit', 'categorie' => 'Catégorie', 'prix' => 'Prix', 'stock' => 'Stock'] as $colonne => $libelle): ?>
                    <th scope="col" aria-sort="<?= $tri === $colonne ? ($ordre === 'asc' ? 'ascending' : 'descending') : 'none' ?>"><a href="<?= liste_url_tri($base, '/produits', $criteres, $colonne, $tri, $ordre) ?>"><?= $libelle ?><?= $tri === $colonne ? ($ordre === 'asc' ? ' ▲' : ' ▼') : '' ?></a></th>
                <?php endforeach; ?>
                <th scope="col">Disponibilité</th><?php if ($peutModifier): ?><th scope="col">Actions</th><?php endif; ?>
            </tr></thead>
            <tbody>
            <?php foreach ($produits as $produit): ?>
                <tr>
                    <td><a href="<?= htmlspecialchars($base) ?>/produits/<?= (int) $produit['id'] ?>"><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></a></td>
                    <td><?= htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format((int) $produit['prix'], 0, ',', ' ') ?> Ar</td>
                    <td><?= (int) $produit['stock'] ?></td>
                    <td><span class="availability <?= (int) $produit['disponible'] === 1 ? 'is-available' : 'is-unavailable' ?>"><?= (int) $produit['disponible'] === 1 ? 'Disponible' : 'Indisponible' ?></span></td>
                    <?php if ($peutModifier): ?><td><a href="<?= htmlspecialchars($base) ?>/produits/<?= (int) $produit['id'] ?>/modifier">Modifier</a> · <a href="<?= htmlspecialchars($base) ?>/produits/<?= (int) $produit['id'] ?>/supprimer">Supprimer</a></td><?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($nbPages > 1): ?>
        <nav class="pagination" aria-label="Pagination des produits">
            <?php if ($page > 1): ?><a href="<?= $urlPage($page - 1) ?>">&larr; Précédent</a><?php endif; ?>
            <span>Page <?= (int) $page ?> sur <?= (int) $nbPages ?></span>
            <?php if ($page < $nbPages): ?><a href="<?= $urlPage($page + 1) ?>">Suivant &rarr;</a><?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
