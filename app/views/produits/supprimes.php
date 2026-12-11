<?php
$titrePage = 'Produits supprimés';
include __DIR__ . '/../partiels/entete.php';
$filAriane = [['Accueil', $base . '/'], ['Produits', $base . '/produits'], ['Produits supprimés', '']]; include __DIR__ . '/../partiels/fil_ariane.php';
$e = static fn($valeur) => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
?>
<p><a class="button button-secondary" href="<?= $e($base) ?>/produits">&larr; Retour aux produits actifs</a></p>
<h1>Produits supprimés</h1>
<?php if (!$produits): ?>
    <p class="empty-state">Aucun produit supprimé.</p>
<?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th scope="col">Produit</th><th scope="col">Catégorie</th><th scope="col">Supprimé le</th><th scope="col">Lignes de commande liées</th><th scope="col">Action</th></tr></thead>
        <tbody><?php foreach ($produits as $produit): ?>
            <tr>
                <td><?= $e($produit['nom']) ?></td>
                <td><?= $e($produit['categorie']) ?></td>
                <td><?= $e($produit['supprime_le']) ?></td>
                <td><?= (int) $produit['lignes_liees'] ?></td>
                <td><form method="post" action="<?= $e($base) ?>/produits/<?= (int) $produit['id'] ?>/restaurer" class="inline-form"><input type="hidden" name="csrf" value="<?= $e($csrf) ?>"><button class="button button-small" type="submit">Restaurer</button></form> <a class="button button-danger button-small" href="<?= $e($base) ?>/produits/<?= (int) $produit['id'] ?>/supprimer-definitivement">Supprimer définitivement</a></td>
            </tr>
        <?php endforeach; ?></tbody>
    </table></div>
<?php endif; ?>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
