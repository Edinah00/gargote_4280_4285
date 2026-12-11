<?php
$e = static fn($valeur) => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$titrePage = 'Nouvelle commande';
include __DIR__ . '/../partiels/entete.php';
$filAriane = [['Accueil', $base . '/'], ['Commandes', $base . '/commandes'], ['Nouvelle commande', '']]; include __DIR__ . '/../partiels/fil_ariane.php';
$old = $old ?? [];
$errors = $errors ?? [];
$clients = $clients ?? [];
$produits = $produits ?? [];
$base = $base ?? '';
$quantitesErreurs = $errors['quantites'] ?? null;
$produitIdsAffiches = array_map(static fn($p) => (string) $p['id'], $produits);
$erreurQuantitesSansChamp = is_array($quantitesErreurs) && (bool) array_diff(array_keys($quantitesErreurs), $produitIdsAffiches);
?>
<p><a class="button button-secondary button-small" href="<?= $e($base) ?>/commandes">&larr; Retour aux commandes</a></p>

<div class="order-heading">
    <p class="eyebrow">Ventes</p>
    <h1>Nouvelle commande</h1>
    <p class="muted-copy">Choisissez un client, puis indiquez les produits et quantités.</p>
</div>

<?php if (!empty($errors['general']) && (!isset($errors['quantites']) || !$produits)): ?>
    <p class="form-error" role="alert"><?= $e($errors['general']) ?></p>
<?php endif; ?>

<form class="order-form" method="post" action="<?= $e($base) ?>/commandes">
    <?php if (isset($csrf)): ?><input type="hidden" name="csrf" value="<?= $e($csrf) ?>"><?php endif; ?>
    <input type="hidden" name="jeton_commande" value="<?= $e($jetonCommande) ?>">

    <section class="order-section" aria-labelledby="client-heading">
        <div class="section-title">
            <span class="step-number" aria-hidden="true">1</span>
            <div><h2 id="client-heading">Client</h2><p>Sélectionnez le client associé à cette commande.</p></div>
        </div>
        <label for="client_id">Client <span aria-hidden="true">*</span></label>
        <select id="client_id" name="client_id" required<?= isset($errors['client_id']) ? ' aria-invalid="true" aria-describedby="client-error"' : '' ?>>
            <option value="">Choisir un client</option>
            <?php foreach ($clients as $client): ?>
                <option value="<?= (int) $client['id'] ?>" <?= (string) ($old['client_id'] ?? '') === (string) $client['id'] ? 'selected' : '' ?>>
                    <?= $e($client['nom']) ?><?= !empty($client['telephone']) ? ' · ' . $e($client['telephone']) : '' ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['client_id'])): ?><small class="erreur-champ" id="client-error" role="alert"><?= $e($errors['client_id']) ?></small><?php endif; ?>
    </section>

    <section class="order-section" aria-labelledby="items-heading">
        <div class="section-title">
            <span class="step-number" aria-hidden="true">2</span>
            <div><h2 id="items-heading">Produits</h2><p>Les prix affichés sont indicatifs ; le total est calculé côté serveur.</p></div>
        </div>
        <?php if (!$produits): ?>
            <p class="empty-state">Aucun produit disponible pour le moment.</p>
        <?php else: ?>
            <?php $erreurQuantitesGenerale = isset($errors['quantites']) && (!is_array($errors['quantites']) || !$errors['quantites'] || $erreurQuantitesSansChamp); $texteErreurQuantites = is_string($errors['quantites'] ?? null) ? $errors['quantites'] : ($erreurQuantitesGenerale ? ($errors['general'] ?? '') : ''); $erreurQuantitesGenerale = $erreurQuantitesGenerale && $texteErreurQuantites !== ''; ?>
            <div class="order-product-list" role="group" aria-labelledby="items-heading"<?= $erreurQuantitesGenerale ? ' aria-describedby="quantites-general-error"' : '' ?>>
                <?php foreach ($produits as $produit): ?>
                    <?php $produitId = (string) $produit['id']; $quantite = $old['quantites'][$produitId] ?? ''; ?>
                    <div class="order-product-row">
                        <div class="product-description">
                            <strong><?= $e($produit['nom']) ?></strong>
                            <?php if (!empty($produit['categorie'])): ?><span><?= $e($produit['categorie']) ?></span><?php endif; ?>
                        </div>
                        <div class="product-price"><?= number_format((int) $produit['prix'], 0, ',', ' ') ?> Ar</div>
                        <div class="quantity-field">
                            <label for="quantite-<?= (int) $produit['id'] ?>">Quantité</label>
                            <?php $erreurQuantite = is_array($errors['quantites'] ?? null) ? ($errors['quantites'][$produitId] ?? null) : null; ?>
                            <input id="quantite-<?= (int) $produit['id'] ?>" type="number" name="quantites[<?= (int) $produit['id'] ?>]" min="0" max="99" step="1" value="<?= $e($quantite) ?>" inputmode="numeric"<?= $erreurQuantite !== null ? ' aria-invalid="true" aria-describedby="quantite-error-' . (int) $produit['id'] . '"' : ($erreurQuantitesGenerale ? ' aria-invalid="true" aria-describedby="quantites-general-error"' : '') ?>>
                            <?php if ($erreurQuantite !== null): ?><small class="erreur-champ" id="quantite-error-<?= (int) $produit['id'] ?>" role="alert"><?= $e($erreurQuantite) ?></small><?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if ($erreurQuantitesGenerale && $texteErreurQuantites !== ''): ?><small class="erreur-champ" id="quantites-general-error" role="alert"><?= $e($texteErreurQuantites) ?></small><?php endif; ?>
        <?php endif; ?>
    </section>

    <?php if (isset($errors['produits'])): ?><p class="form-error" role="alert"><?= $e($errors['produits']) ?></p><?php endif; ?>

    <div class="form-actions">
        <button type="submit" <?= !$produits ? 'disabled' : '' ?>>Créer la commande</button>
        <a class="button button-secondary" href="<?= $e($base) ?>/commandes">Annuler</a>
    </div>
</form>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
