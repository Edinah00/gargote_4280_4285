<?php
$e = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$titrePage = 'Gestion des utilisateurs';
include __DIR__ . '/../partiels/entete.php';
?>
<div class="page-heading">
    <div><p class="eyebrow">Administration</p><h1>Utilisateurs</h1></div>
    <span class="list-summary"><?= (int) $total ?> compte<?= (int) $total === 1 ? '' : 's' ?></span>
</div>

<?php if (!$utilisateurs): ?>
    <p class="empty-state">Aucun compte utilisateur.</p>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th scope="col">Nom</th><th scope="col">E-mail</th><th scope="col">Vérification</th><th scope="col">Rôle</th><th scope="col">Créé le</th><th scope="col">Action</th></tr></thead>
            <tbody>
            <?php foreach ($utilisateurs as $utilisateur): ?>
                <tr>
                    <td><?= $e($utilisateur['nom_utilisateur']) ?></td>
                    <td><?= $e($utilisateur['email']) ?></td>
                    <td><?= empty($utilisateur['email_verifie_le']) ? 'À vérifier' : 'Vérifiée' ?><?php if (!empty($utilisateur['email_en_attente'])): ?><small class="table-detail">Nouvelle : <?= $e($utilisateur['email_en_attente']) ?></small><?php endif; ?></td>
                    <td><span class="role-badge"><?= $e($utilisateur['role']) ?></span></td>
                    <td><?= $e($utilisateur['cree_le']) ?></td>
                    <td><a href="<?= $e($base) ?>/utilisateurs/<?= (int) $utilisateur['id'] ?>/modifier">Modifier</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php if ($nbPages > 1): ?>
    <nav class="pagination" aria-label="Pagination des utilisateurs">
        <?php if ($page > 1): ?><a href="<?= $e($base) ?>/utilisateurs?page=<?= (int) $page - 1 ?>">&larr; Précédent</a><?php else: ?><span></span><?php endif; ?>
        <span>Page <?= (int) $page ?> sur <?= (int) $nbPages ?></span>
        <?php if ($page < $nbPages): ?><a href="<?= $e($base) ?>/utilisateurs?page=<?= (int) $page + 1 ?>">Suivant &rarr;</a><?php else: ?><span></span><?php endif; ?>
    </nav>
<?php endif; ?>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
