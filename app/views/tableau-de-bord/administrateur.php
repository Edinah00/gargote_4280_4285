<?php
$e = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$titrePage = 'Tableau de bord — Administration';
$i = $indicateurs;
include __DIR__ . '/../partiels/entete.php';
$pointsVentes = $i['ventes_periode'];
$maxVentes = max(1, ...array_column($pointsVentes, 'ventes'));
$libellePeriode = ['7j' => 'les 7 derniers jours', '30j' => 'les 30 derniers jours', '12m' => 'les 12 derniers mois'][$periode] ?? 'les 7 derniers jours';
$maxRole = max(1, ...array_column($i['repartition_roles'], 'total'));
?>
<div class="dashboard-heading">
    <div><p class="eyebrow">Administration générale</p><h1>Vue d’ensemble</h1><p class="muted-copy">Comptes, ressources et activité de la plateforme.</p></div>
    <a class="button" href="<?= $e($base) ?>/utilisateurs">Gérer les utilisateurs</a>
</div>

<section class="dashboard-kpis admin-kpis" aria-label="Indicateurs de l’administrateur">
    <article class="dashboard-kpi kpi-violet"><span>Comptes utilisateurs</span><strong><?= (int) $i['utilisateurs_total'] ?></strong><small><?= (int) $i['inscriptions_30_jours'] ?> créés ces 30 derniers jours</small></article>
    <article class="dashboard-kpi kpi-blue"><span>Clients actifs</span><strong><?= (int) $i['clients_total'] ?></strong><small>Clients non supprimés</small></article>
    <article class="dashboard-kpi kpi-warm"><span>Produits au catalogue</span><strong><?= (int) $i['produits_total'] ?></strong><small>Produits non supprimés</small></article>
    <article class="dashboard-kpi kpi-green"><span>Ventes encaissées</span><strong><?= number_format((int) $i['ventes_total'], 0, ',', ' ') ?> Ar</strong><small><?= (int) $i['commandes_total'] ?> commandes au total</small></article>
    <article class="dashboard-kpi kpi-blue"><span>Commandes aujourd’hui</span><strong><?= (int) $i['commandes_jour'] ?></strong><small>Tous statuts confondus</small></article>
</section>

<section class="dashboard-grid">
    <article class="dashboard-panel dashboard-chart-panel">
        <div class="dashboard-panel-heading"><div><h2>Activité commerciale</h2><p>Ventes payées sur <?= $e($libellePeriode) ?></p></div><span class="chart-legend"><i></i> Ariary</span></div>
        <form class="dashboard-period-form" method="get" action="<?= $e($base) ?>/tableau-de-bord">
            <label for="dashboard-period">Période du graphique</label>
            <select id="dashboard-period" name="periode" onchange="this.form.submit()">
                <option value="7j" <?= $periode === '7j' ? 'selected' : '' ?>>7 derniers jours</option>
                <option value="30j" <?= $periode === '30j' ? 'selected' : '' ?>>30 derniers jours</option>
                <option value="12m" <?= $periode === '12m' ? 'selected' : '' ?>>12 derniers mois</option>
            </select>
        </form>
        <div class="bar-chart <?= count($pointsVentes) > 7 ? 'bar-chart-many' : '' ?>" style="grid-template-columns: repeat(<?= count($pointsVentes) ?>, minmax(0, 1fr))" role="img" aria-label="Graphique des ventes payées sur <?= $e($libellePeriode) ?>">
            <?php foreach ($pointsVentes as $jour): $hauteur = $jour['ventes'] > 0 ? max(5, (int) round($jour['ventes'] / $maxVentes * 100)) : 2; ?>
                <div class="bar-chart-column" aria-label="<?= $e($jour['date']) ?> : <?= number_format($jour['ventes'], 0, ',', ' ') ?> ariary">
                    <span class="bar-chart-value"><?= $jour['ventes'] > 0 ? number_format($jour['ventes'] / 1000, 0, ',', ' ') . 'k' : '—' ?></span>
                    <div class="bar-chart-track"><i style="height: <?= $hauteur ?>%"></i></div>
                    <span class="bar-chart-label"><?= $e($jour['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </article>
    <article class="dashboard-panel">
        <div class="dashboard-panel-heading"><div><h2>Répartition des rôles</h2><p>Comptes par niveau d’accès</p></div></div>
        <div class="role-chart" role="img" aria-label="Répartition des comptes utilisateurs par rôle">
            <?php foreach ($i['repartition_roles'] as $role): $part = (int) round((int) $role['total'] / $maxRole * 100); ?>
                <div class="role-chart-row"><div><span><?= $e($role['nom']) ?></span><strong><?= (int) $role['total'] ?></strong></div><div class="role-chart-track"><i style="width: <?= $part ?>%"></i></div></div>
            <?php endforeach; ?>
        </div>
    </article>
    <article class="dashboard-panel dashboard-wide">
        <div class="dashboard-panel-heading"><div><h2>Comptes récemment créés</h2><p>Derniers comptes enregistrés sur la plateforme</p></div><a class="panel-link" href="<?= $e($base) ?>/utilisateurs">Tous les utilisateurs →</a></div>
        <?php if (!$i['derniers_comptes']): ?><p class="dashboard-empty">Aucun compte enregistré.</p><?php else: ?>
            <div class="table-wrap"><table class="dashboard-table"><thead><tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Créé le</th></tr></thead><tbody>
            <?php foreach ($i['derniers_comptes'] as $compte): ?><tr><td><?= $e($compte['nom_utilisateur']) ?></td><td><?= $e($compte['email']) ?></td><td><span class="role-badge"><?= $e($compte['role']) ?></span></td><td><?= $e($compte['cree_le']) ?></td></tr><?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </article>
</section>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
