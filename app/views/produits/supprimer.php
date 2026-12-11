<?php
$titrePage = 'Supprimer le produit';
include __DIR__ . '/../partiels/entete.php';
$filAriane = [['Accueil', $base . '/'], ['Produits', $base . '/produits'], [$produit['nom'], $base . '/produits/' . (int) $produit['id']], ['Suppression', '']]; include __DIR__ . '/../partiels/fil_ariane.php';
$e = static fn($valeur) => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$lignesLiees = (int) $lignesLiees;
?>
<p><a class="button button-secondary" href="<?= $e($base) ?>/produits">&larr; Retour aux produits</a></p>
<h1>Supprimer le produit</h1>
<p>Voulez-vous vraiment supprimer <strong><?= $e($produit['nom']) ?></strong> ?</p>
<?php if ($lignesLiees > 0): ?>
    <p>Ce produit apparaît dans <?= $lignesLiees ?> ligne<?= $lignesLiees === 1 ? '' : 's' ?> de commande; elles seront conservées.</p>
<?php else: ?>
    <p>Aucune ligne de commande n’est liée à ce produit.</p>
<?php endif; ?>
<form method="post" action="<?= $e($base) ?>/produits/<?= (int) $produit['id'] ?>/supprimer">
    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
    <button class="button-danger" type="submit">Oui, supprimer</button>
    <a class="button button-secondary" href="<?= $e($base) ?>/produits">Annuler</a>
</form>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
