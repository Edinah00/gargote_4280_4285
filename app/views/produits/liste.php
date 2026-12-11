<?php
$titrePage = 'Produits';
include __DIR__ . '/../partiels/entete.php';
$criteres = [
    'q' => $recherche,
    'categorie' => $categorieId ?? '',
    'disponibilite' => $disponibilite,
    'tri' => $tri,
    'ordre' => $ordre,
];
$urlPage = static function (int $numero) use ($base, $criteres): string {
    return $base . '/produits?' . http_build_query($criteres + ['page' => $numero]);
};
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">Catalogue</p>
        <h1>Produits</h1>
    </div>
    <?php if ($peutModifier): ?>
        <a class="button" href="<?= htmlspecialchars($base) ?>/produits/nouveau">Nouveau produit</a>
    <?php endif; ?>
</div>

<form class="filter-form" method="get" action="<?= htmlspecialchars($base) ?>/produits">
    <div class="filter-field filter-search">
        <label for="q">Rechercher un produit</label>
        <input type="search" id="q" name="q" value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>" placeholder="Ex. : riz, boisson…">
    </div>
    <div class="filter-field">
        <label for="categorie">Catégorie</label>
        <select id="categorie" name="categorie">
            <option value="">Toutes les catégories</option>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= (int) $categorie['id'] ?>" <?= $categorieId === (int) $categorie['id'] ? 'selected' : '' ?>><?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="filter-field">
        <label for="disponibilite">Disponibilité</label>
        <select id="disponibilite" name="disponibilite">
            <option value="">Toutes</option>
            <option value="disponible" <?= $disponibilite === 'disponible' ? 'selected' : '' ?>>Disponible</option>
            <option value="indisponible" <?= $disponibilite === 'indisponible' ? 'selected' : '' ?>>Indisponible</option>
        </select>
    </div>
    <div class="filter-field">
        <label for="tri">Trier par</label>
        <select id="tri" name="tri">
            <option value="nom" <?= $tri === 'nom' ? 'selected' : '' ?>>Nom</option>
            <option value="prix" <?= $tri === 'prix' ? 'selected' : '' ?>>Prix</option>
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
        <button type="submit">Appliquer</button>
        <a class="button button-secondary button-small" href="<?= htmlspecialchars($base) ?>/produits">Effacer</a>
    </div>
</form>

<p class="list-summary" aria-live="polite"><?= (int) $total ?> produit<?= $total > 1 ? 's' : '' ?> trouvé<?= $total > 1 ? 's' : '' ?>.</p>

<?php if (!$produits): ?>
    <div class="empty-state">
        <h2>Aucun produit trouvé</h2>
        <p>Essayez d'autres termes ou modifiez les filtres.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Produit</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Disponibilité</th><?php if ($peutModifier): ?><th>Actions</th><?php endif; ?></tr></thead>
            <tbody>
            <?php foreach ($produits as $produit): ?>
                <tr>
                    <td><a href="<?= htmlspecialchars($base) ?>/produits/<?= (int) $produit['id'] ?>"><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></a></td>
                    <td><?= htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format((int) $produit['prix'], 0, ',', ' ') ?> Ar</td>
                    <td><?= (int) $produit['stock'] ?></td>
                    <td><span class="availability <?= (int) $produit['disponible'] === 1 ? 'is-available' : 'is-unavailable' ?>"><?= (int) $produit['disponible'] === 1 ? 'Disponible' : 'Indisponible' ?></span></td>
                    <?php if ($peutModifier): ?><td><a href="<?= htmlspecialchars($base) ?>/produits/<?= (int) $produit['id'] ?>/modifier">Modifier</a></td><?php endif; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($nbPages > 1): ?>
        <nav class="pagination" aria-label="Pagination des produits">
            <?php if ($page > 1): ?><a href="<?= htmlspecialchars($urlPage($page - 1), ENT_QUOTES, 'UTF-8') ?>">&larr; Précédent</a><?php endif; ?>
            <span>Page <?= (int) $page ?> sur <?= (int) $nbPages ?></span>
            <?php if ($page < $nbPages): ?><a href="<?= htmlspecialchars($urlPage($page + 1), ENT_QUOTES, 'UTF-8') ?>">Suivant &rarr;</a><?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
