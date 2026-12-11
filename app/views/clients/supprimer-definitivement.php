<?php
$titrePage = 'Suppression définitive du client';
include __DIR__ . '/../partiels/entete.php';
$filAriane = [['Accueil', $base . '/'], ['Clients', $base . '/clients'], ['Clients supprimés', $base . '/clients/supprimes'], [$client['nom'], '']]; include __DIR__ . '/../partiels/fil_ariane.php';
$e = static fn($valeur) => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$commandesLiees = (int) $commandesLiees;
?>
<p><a class="button button-secondary" href="<?= $e($base) ?>/clients/supprimes">&larr; Retour aux clients supprimés</a></p>
<h1>Suppression définitive</h1>
<p>Client : <strong><?= $e($client['nom']) ?></strong>.</p>
<?php if ($commandesLiees > 0): ?>
    <p class="form-error" role="alert">Impossible : <?= $commandesLiees ?> commande<?= $commandesLiees === 1 ? '' : 's' ?> utilisent ce client. Les commandes doivent être conservées.</p>
<?php else: ?>
    <p>Aucune commande n’est liée. Cette suppression définitive ne pourra pas être annulée.</p>
    <form method="post" action="<?= $e($base) ?>/clients/<?= (int) $client['id'] ?>/supprimer-definitivement">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <button class="button-danger" type="submit">Supprimer définitivement</button>
        <a class="button button-secondary" href="<?= $e($base) ?>/clients/supprimes">Annuler</a>
    </form>
<?php endif; ?>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
