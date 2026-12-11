<?php $e = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); $titrePage = 'Journal des actions'; include __DIR__ . '/../partiels/entete.php'; ?>
<div class="dashboard-heading"><div><p class="eyebrow">Sécurité</p><h1>Journal des actions</h1><p class="muted-copy">Événements sensibles, sans mots de passe ni jetons.</p></div></div>
<form class="filter-form" method="get" action="<?= $e($base . $cheminRoute) ?>">
    <label>Action <select name="action"><option value="">Toutes</option><?php foreach ($actions as $option): ?><option value="<?= $e($option) ?>" <?= $filtres['action'] === $option ? 'selected' : '' ?>><?= $e($option) ?></option><?php endforeach; ?></select></label>
    <label>Utilisateur <select name="utilisateur_id"><option value="">Tous</option><?php foreach ($utilisateurs as $u): ?><option value="<?= (int) $u['id'] ?>" <?= $filtres['utilisateurId'] === (int) $u['id'] ? 'selected' : '' ?>><?= $e($u['nom_utilisateur']) ?></option><?php endforeach; ?></select></label>
    <label>Du <input type="date" name="date_debut" value="<?= $e($filtres['debut']) ?>"></label><label>Au <input type="date" name="date_fin" value="<?= $e($filtres['fin']) ?>"></label>
    <button type="submit">Filtrer</button>
</form>
<?php if (!$entrees): ?><p class="empty-state">Aucune action enregistrée pour ces critères.</p><?php else: ?>
<div class="table-wrap"><table class="dashboard-table"><thead><tr><th>Date</th><th>Action</th><th>Compte</th><th>Cible</th><th>Détails sans secret</th></tr></thead><tbody>
<?php foreach ($entrees as $ligne): ?><tr><td><?= $e($ligne['cree_le']) ?></td><td><?= $e($ligne['action']) ?></td><td><?= $e($ligne['nom_utilisateur'] ?? 'Compte supprimé') ?></td><td><?= $e($ligne['cible_type'] ? $ligne['cible_type'] . ' #' . $ligne['cible_id'] : '—') ?></td><td><?= $e($ligne['details'] ?? '—') ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<p class="muted-copy"><?= (int) $total ?> événement(s) — page <?= (int) $page ?> / <?= (int) $nbPages ?></p>
<nav class="pagination" aria-label="Pages du journal"><?php if ($page > 1): ?><a href="<?= liste_url($base, $cheminRoute, $criteresUrl + ['page' => $page - 1]) ?>">Précédent</a><?php endif; ?><?php if ($page < $nbPages): ?><a href="<?= liste_url($base, $cheminRoute, $criteresUrl + ['page' => $page + 1]) ?>">Suivant</a><?php endif; ?></nav>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
