<?php
$titrePage = 'Suppression définitive du produit';
include __DIR__ . '/../partiels/entete.php';
$filAriane = [['Accueil', $base . '/'], ['Produits', $base . '/produits'], ['Produits supprimés', $base . '/produits/supprimes'], [$produit['nom'], '']]; include __DIR__ . '/../partiels/fil_ariane.php';
$e = static fn($valeur) => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$lignesLiees = (int) $lignesLiees;
?>
<p><a class="button button-secondary" href="<?= $e($base) ?>/produits/supprimes">&larr; Retour aux produits supprimés</a></p>
<h1>Suppression définitive</h1>
<p>Produit : <strong><?= $e($produit['nom']) ?></strong>.</p>
<?php if ($lignesLiees > 0): ?>
    <p class="form-error" role="alert">Impossible : <?= $lignesLiees ?> ligne<?= $lignesLiees === 1 ? '' : 's' ?> de commande <?= $lignesLiees === 1 ? 'utilise' : 'utilisent' ?> ce produit. Les commandes doivent être conservées.</p>
<?php else: ?>
    <p>Aucune ligne de commande n’est liée. Cette suppression définitive ne pourra pas être annulée.</p>
    <form method="post" action="<?= $e($base) ?>/produits/<?= (int) $produit['id'] ?>/supprimer-definitivement">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <button class="button-danger" type="submit">Supprimer définitivement</button>
        <a class="button button-secondary" href="<?= $e($base) ?>/produits/supprimes">Annuler</a>
    </form>
<?php endif; ?>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
