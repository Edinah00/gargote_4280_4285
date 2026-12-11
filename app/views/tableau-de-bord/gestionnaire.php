<?php
$e = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$titrePage = 'Tableau de bord — Gestionnaire';
$i = $indicateurs;
include __DIR__ . '/../partiels/entete.php';
$pointsVentes = $i['ventes_periode'];
$maxVentes = max(1, ...array_column($pointsVentes, 'ventes'));
$libellePeriode = ['7j' => 'les 7 derniers jours', '30j' => 'les 30 derniers jours', '12m' => 'les 12 derniers mois'][$periode] ?? 'les 7 derniers jours';
?>
<div class="dashboard-heading">
    <div><p class="eyebrow">Pilotage de la gargote</p><h1>Tableau de bord</h1><p class="muted-copy">Activité commerciale et suivi opérationnel.</p></div>
    <a class="button" href="<?= $e($base) ?>/commandes/nouveau">Nouvelle commande</a>
</div>

<section class="dashboard-kpis manager-kpis" aria-label="Indicateurs du gestionnaire">
    <article class="dashboard-kpi kpi-blue"><span>Commandes aujourd’hui</span><strong><?= (int) $i['commandes_jour'] ?></strong><small>Tous statuts confondus</small></article>
    <article class="dashboard-kpi kpi-warm"><span>Ventes du jour</span><strong><?= number_format((int) $i['ventes_jour'], 0, ',', ' ') ?> Ar</strong><small>Commandes payées aujourd’hui</small></article>
    <article class="dashboard-kpi kpi-green"><span>Ventes du mois</span><strong><?= number_format((int) $i['ventes_mois'], 0, ',', ' ') ?> Ar</strong><small>Depuis le début du mois</small></article>
    <article class="dashboard-kpi kpi-blue"><span>Commandes en cours</span><strong><?= (int) $i['commandes_en_cours'] ?></strong><small><?= (int) $i['commandes_servies'] ?> servie<?= (int) $i['commandes_servies'] === 1 ? '' : 's' ?> en attente de paiement</small></article>
    <article class="dashboard-kpi kpi-violet"><span>Clients actifs</span><strong><?= (int) $i['clients_actifs'] ?></strong><small><?= (int) $i['produits_disponibles'] ?> produits disponibles</small></article>
</section>

<section class="dashboard-grid">
    <article class="dashboard-panel dashboard-chart-panel">
        <div class="dashboard-panel-heading"><div><h2>Ventes payées</h2><p>Évolution sur <?= $e($libellePeriode) ?></p></div><span class="chart-legend"><i></i> Ariary</span></div>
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
        <div class="dashboard-panel-heading"><div><h2>À réapprovisionner</h2><p>Produits disponibles avec un stock de 5 ou moins</p></div></div>
        <?php if (!$i['stock_faible']): ?><p class="dashboard-empty">Aucun stock faible à signaler.</p><?php else: ?>
            <ul class="dashboard-list">
                <?php foreach ($i['stock_faible'] as $produit): ?><li><a href="<?= $e($base) ?>/produits/<?= (int) $produit['id'] ?>"><?= $e($produit['nom']) ?></a><span class="stock-pill <?= (int) $produit['stock'] === 0 ? 'stock-empty' : '' ?>"><?= (int) $produit['stock'] ?> en stock</span></li><?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <a class="panel-link" href="<?= $e($base) ?>/produits">Voir le catalogue →</a>
    </article>
    <article class="dashboard-panel dashboard-wide">
        <div class="dashboard-panel-heading"><div><h2>Meilleures ventes du mois</h2><p>Quantités figurant dans les commandes payées</p></div><a class="panel-link" href="<?= $e($base) ?>/commandes">Toutes les commandes →</a></div>
        <?php if (!$i['meilleures_ventes']): ?><p class="dashboard-empty">Aucune commande payée ce mois-ci.</p><?php else: ?>
            <ol class="top-products-list"><?php foreach ($i['meilleures_ventes'] as $rang => $produit): ?><li><span class="rank-number"><?= $rang + 1 ?></span><span class="top-product-name"><?= $e($produit['nom']) ?></span><strong><?= (int) $produit['quantite'] ?> vendu<?= (int) $produit['quantite'] === 1 ? '' : 's' ?></strong></li><?php endforeach; ?></ol>
        <?php endif; ?>
    </article>
</section>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
