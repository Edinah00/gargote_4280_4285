<?php
$e = static fn($valeur) => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$titrePage = 'Détail de la commande';
include __DIR__ . '/../partiels/entete.php';
$filAriane = [['Accueil', $base . '/'], ['Commandes', $base . '/commandes'], ['Commande #' . (int) $commande['id'], '']]; include __DIR__ . '/../partiels/fil_ariane.php';
$base = $base ?? '';
$lignes = $lignes ?? ($commande['lignes'] ?? []);
$statuts = [
    'en_cours' => 'En cours',
    'servie' => 'Servie',
    'payee' => 'Payée',
    'annulee' => 'Annulée',
];
$statut = (string) ($commande['statut'] ?? '');
?>
<p><a class="button button-secondary button-small" href="<?= $e($base) ?>/commandes">&larr; Retour aux commandes</a></p>

<div class="order-detail-heading">
    <div>
        <p class="eyebrow">Détail de vente</p>
        <h1>Commande #<?= (int) ($commande['id'] ?? 0) ?></h1>
        <p class="muted-copy">Passée le <?= $e($commande['commande_le'] ?? 'Date inconnue') ?></p>
    </div>
    <span class="order-status status-<?= $e($statut) ?>"><?= $e($statuts[$statut] ?? $statut ?: 'Statut inconnu') ?></span>
</div>

<?php if (!empty($peutModifier) || !empty($peutServir) || !empty($peutPayer) || !empty($peutAnnuler)): ?>
    <div class="form-actions" aria-label="Actions sur la commande">
        <?php if (!empty($peutModifier)): ?>
            <a class="button button-secondary" href="<?= $e($base) ?>/commandes/<?= (int) $commande['id'] ?>/modifier">Modifier les quantités</a>
        <?php endif; ?>
        <?php if (!empty($peutServir)): ?>
            <form method="post" action="<?= $e($base) ?>/commandes/<?= (int) $commande['id'] ?>/statut">
                <input type="hidden" name="csrf" value="<?= $e($csrf ?? '') ?>">
                <input type="hidden" name="statut" value="servie">
                <button type="submit">Passer à servie</button>
            </form>
        <?php endif; ?>
        <?php if (!empty($peutPayer)): ?>
            <form method="post" action="<?= $e($base) ?>/commandes/<?= (int) $commande['id'] ?>/statut">
                <input type="hidden" name="csrf" value="<?= $e($csrf ?? '') ?>">
                <input type="hidden" name="statut" value="payee">
                <button type="submit">Passer à payée</button>
            </form>
        <?php endif; ?>
        <?php if (!empty($peutAnnuler)): ?>
            <form method="post" action="<?= $e($base) ?>/commandes/<?= (int) $commande['id'] ?>/statut" onsubmit="return confirm('Annuler cette commande ?')">
                <input type="hidden" name="csrf" value="<?= $e($csrf ?? '') ?>">
                <input type="hidden" name="statut" value="annulee">
                <button class="button-danger" type="submit">Annuler la commande</button>
            </form>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="order-info-grid">
    <section class="info-card" aria-labelledby="customer-info-heading">
        <h2 id="customer-info-heading">Client</h2>
        <?php if (!empty($commande['client'])): ?>
            <p class="info-primary"><?= $e($commande['client']['nom'] ?? '') ?></p>
            <?php if (!empty($commande['client']['telephone'])): ?><p><?= $e($commande['client']['telephone']) ?></p><?php endif; ?>
            <?php if (!empty($commande['client']['email'])): ?><p><?= $e($commande['client']['email']) ?></p><?php endif; ?>
            <?php if (!empty($commande['client']['id'])): ?><a href="<?= $e($base) ?>/clients/<?= (int) $commande['client']['id'] ?>">Voir la fiche client</a><?php endif; ?>
        <?php else: ?>
            <p class="muted-copy"><?= $e($commande['client_nom'] ?? 'Informations client indisponibles') ?></p>
        <?php endif; ?>
    </section>
    <section class="info-card" aria-labelledby="seller-info-heading">
        <h2 id="seller-info-heading">Enregistrée par</h2>
        <p class="info-primary"><?= $e($commande['utilisateur']['nom'] ?? $commande['utilisateur']['nom_utilisateur'] ?? $commande['utilisateur_nom'] ?? 'Utilisateur inconnu') ?></p>
    </section>
</div>

<section class="order-lines-section" aria-labelledby="lines-heading">
    <h2 id="lines-heading">Articles commandés</h2>
    <?php if (!$lignes): ?>
        <p class="empty-state">Cette commande ne contient aucune ligne.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table class="order-lines-table">
                <thead><tr><th scope="col">Produit</th><th scope="col">Prix unitaire</th><th scope="col">Quantité</th><th scope="col">Sous-total</th></tr></thead>
                <tbody>
                <?php foreach ($lignes as $ligne): ?>
                    <?php
                    $nomProduit = $ligne['produit']['nom'] ?? $ligne['produit_nom'] ?? 'Produit inconnu';
                    $prixUnitaire = (int) ($ligne['prix_unitaire'] ?? $ligne['prix'] ?? 0);
                    $quantite = (int) ($ligne['quantite'] ?? 0);
                    ?>
                    <tr>
                        <td>
                            <strong><?= $e($nomProduit) ?></strong>
                            <?php if (!empty($ligne['produit']['categorie'])): ?><small class="table-detail"><?= $e($ligne['produit']['categorie']) ?></small><?php endif; ?>
                        </td>
                        <td><?= number_format($prixUnitaire, 0, ',', ' ') ?> Ar</td>
                        <td><?= $quantite ?></td>
                        <td><?= number_format($prixUnitaire * $quantite, 0, ',', ' ') ?> Ar</td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot><tr><th colspan="3" scope="row">Total de la commande</th><td><?= number_format((int) ($commande['total'] ?? 0), 0, ',', ' ') ?> Ar</td></tr></tfoot>
            </table>
        </div>
    <?php endif; ?>
</section>
<section class="order-lines-section" aria-labelledby="history-heading">
    <h2 id="history-heading">Historique des statuts</h2>
    <?php if (empty($historique)): ?><p class="empty-state">Aucun changement de statut enregistré.</p><?php else: ?>
        <ol class="status-history">
            <?php foreach ($historique as $evenement): ?>
                <li><time datetime="<?= $e($evenement['cree_le']) ?>"><?= $e($evenement['cree_le']) ?></time> — <?= $e($evenement['ancien_statut']) ?> → <strong><?= $e($evenement['nouveau_statut']) ?></strong> <span class="muted-copy">par <?= $e($evenement['nom_utilisateur'] ?? 'Compte supprimé') ?></span></li>
            <?php endforeach; ?>
        </ol>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
