<?php
$e = static fn($valeur) => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$titrePage = 'Modifier la commande';
include __DIR__ . '/../partiels/entete.php';
$filAriane = [['Accueil', $base . '/'], ['Commandes', $base . '/commandes'], ['Commande #' . (int) $commande['id'], $base . '/commandes/' . (int) $commande['id']], ['Modification', '']]; include __DIR__ . '/../partiels/fil_ariane.php';
$old = $old ?? ['quantites' => []];
$errors = $errors ?? [];
$quantitesErreurs = $errors['quantites'] ?? null;
$produitIdsAffiches = array_map(static fn($p) => (string) $p['id'], $lignes);
$erreurQuantitesSansChamp = is_array($quantitesErreurs) && (bool) array_diff(array_keys($quantitesErreurs), $produitIdsAffiches);
?>
<p><a class="button button-secondary button-small" href="<?= $e($base) ?>/commandes/<?= (int) $commande['id'] ?>">&larr; Retour à la commande</a></p>
<div class="order-heading">
    <p class="eyebrow">Ventes</p>
    <h1>Modifier la commande #<?= (int) $commande['id'] ?></h1>
    <p class="muted-copy">Les prix des articles déjà présents restent ceux de la commande initiale.</p>
</div>

<?php if (!empty($errors['general']) && (!isset($errors['quantites']) || !$lignes)): ?><p class="form-error" role="alert"><?= $e($errors['general']) ?></p><?php endif; ?>

<form class="order-form" method="post" action="<?= $e($base) ?>/commandes/<?= (int) $commande['id'] ?>">
    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
    <section class="order-section" aria-labelledby="items-heading">
        <div class="section-title">
            <span class="step-number" aria-hidden="true">1</span>
            <div><h2 id="items-heading">Produits</h2><p>Indiquez 0 pour retirer un produit de la commande.</p></div>
        </div>
        <?php if (!$lignes): ?>
            <p class="empty-state">Aucun produit disponible pour cette commande.</p>
        <?php else: ?>
            <?php $erreurQuantitesGenerale = isset($errors['quantites']) && (!is_array($errors['quantites']) || !$errors['quantites'] || $erreurQuantitesSansChamp); $texteErreurQuantites = is_string($errors['quantites'] ?? null) ? $errors['quantites'] : ($erreurQuantitesGenerale ? ($errors['general'] ?? '') : ''); $erreurQuantitesGenerale = $erreurQuantitesGenerale && $texteErreurQuantites !== ''; ?>
            <div class="order-product-list" role="group" aria-labelledby="items-heading"<?= $erreurQuantitesGenerale ? ' aria-describedby="quantites-general-error"' : '' ?>>
                <?php foreach ($lignes as $produit): ?>
                    <?php $produitId = (string) $produit['id']; $quantite = $old['quantites'][$produitId] ?? ''; ?>
                    <div class="order-product-row">
                        <div class="product-description">
                            <strong><?= $e($produit['nom']) ?></strong>
                            <?php if (!empty($produit['categorie'])): ?><span><?= $e($produit['categorie']) ?></span><?php endif; ?>
                            <?php if ((int) $produit['disponible'] !== 1 || $produit['supprime_le'] !== null): ?><span>Produit indisponible</span><?php endif; ?>
                        </div>
                        <div class="product-price"><?= number_format((int) $produit['prix'], 0, ',', ' ') ?> Ar</div>
                        <div class="quantity-field">
                            <label for="quantite-<?= (int) $produit['id'] ?>">Quantité (stock : <?= (int) $produit['stock'] ?>)</label>
                            <?php $erreurQuantite = is_array($errors['quantites'] ?? null) ? ($errors['quantites'][$produitId] ?? null) : null; ?>
                            <input id="quantite-<?= (int) $produit['id'] ?>" type="number" name="quantites[<?= (int) $produit['id'] ?>]" min="0" max="99" step="1" value="<?= $e($quantite) ?>"<?= $erreurQuantite !== null ? ' aria-invalid="true" aria-describedby="quantite-error-' . (int) $produit['id'] . '"' : ($erreurQuantitesGenerale ? ' aria-invalid="true" aria-describedby="quantites-general-error"' : '') ?>>
                            <?php if ($erreurQuantite !== null): ?><small class="erreur-champ" id="quantite-error-<?= (int) $produit['id'] ?>" role="alert"><?= $e($erreurQuantite) ?></small><?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if ($erreurQuantitesGenerale && $texteErreurQuantites !== ''): ?><small class="erreur-champ" id="quantites-general-error" role="alert"><?= $e($texteErreurQuantites) ?></small><?php endif; ?>
        <?php endif; ?>
    </section>
    <div class="form-actions">
        <button type="submit">Enregistrer les quantités</button>
        <a class="button button-secondary" href="<?= $e($base) ?>/commandes/<?= (int) $commande['id'] ?>">Annuler</a>
    </div>
</form>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
