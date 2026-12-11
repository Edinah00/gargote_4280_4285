<?php $titrePage = 'Détail du produit'; include __DIR__ . '/../partiels/entete.php'; ?>
<?php $filAriane = [['Accueil', $base . '/'], ['Produits', $base . '/produits'], [$produit['nom'], '']]; include __DIR__ . '/../partiels/fil_ariane.php'; ?>
<p><a class="button button-secondary" href="<?= htmlspecialchars($base) ?>/produits">&larr; Retour aux produits</a></p>

<div class="page-heading">
    <div>
        <p class="eyebrow"><?= htmlspecialchars($produit['categorie'], ENT_QUOTES, 'UTF-8') ?></p>
        <h1><?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?></h1>
    </div>
    <?php if ($peutModifier): ?>
        <a class="button" href="<?= htmlspecialchars($base) ?>/produits/<?= (int) $produit['id'] ?>/modifier">Modifier</a>
        <a class="button button-danger" href="<?= htmlspecialchars($base) ?>/produits/<?= (int) $produit['id'] ?>/supprimer">Supprimer</a>
    <?php endif; ?>
</div>

<dl>
    <dt>Prix</dt>
    <dd><?= number_format((int) $produit['prix'], 0, ',', ' ') ?> Ar</dd>
    <dt>Stock</dt>
    <dd><?= (int) $produit['stock'] ?></dd>
    <dt>Disponibilité</dt>
    <dd><?= (int) $produit['disponible'] === 1 ? 'Disponible' : 'Indisponible' ?></dd>
</dl>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
