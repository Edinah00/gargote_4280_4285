<?php
$titrePage = 'Clients supprimés';
include __DIR__ . '/../partiels/entete.php';
$filAriane = [['Accueil', $base . '/'], ['Clients', $base . '/clients'], ['Clients supprimés', '']]; include __DIR__ . '/../partiels/fil_ariane.php';
$e = static fn($valeur) => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
?>
<p><a class="button button-secondary" href="<?= $e($base) ?>/clients">&larr; Retour aux clients actifs</a></p>
<h1>Clients supprimés</h1>
<?php if (!$clients): ?>
    <p class="empty-state">Aucun client supprimé.</p>
<?php else: ?>
    <div class="table-wrap"><table>
        <thead><tr><th scope="col">Client</th><th scope="col">Supprimé le</th><th scope="col">Commandes liées</th><th scope="col">Action</th></tr></thead>
        <tbody><?php foreach ($clients as $client): ?>
            <tr>
                <td><?= $e($client['nom']) ?></td>
                <td><?= $e($client['supprime_le']) ?></td>
                <td><?= (int) $client['commandes_liees'] ?></td>
                <td><form method="post" action="<?= $e($base) ?>/clients/<?= (int) $client['id'] ?>/restaurer" class="inline-form"><input type="hidden" name="csrf" value="<?= $e($csrf) ?>"><button class="button button-small" type="submit">Restaurer</button></form> <a class="button button-danger button-small" href="<?= $e($base) ?>/clients/<?= (int) $client['id'] ?>/supprimer-definitivement">Supprimer définitivement</a></td>
            </tr>
        <?php endforeach; ?></tbody>
    </table></div>
<?php endif; ?>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
