<?php $e = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); $titrePage = 'Supprimer le client'; include __DIR__ . '/../partiels/entete.php'; ?>
<?php $filAriane = [['Accueil', $base . '/'], ['Clients', $base . '/clients'], [$client['nom'], $base . '/clients/' . (int) $client['id']], ['Suppression', '']]; include __DIR__ . '/../partiels/fil_ariane.php'; ?>
<?php $commandesLiees = (int) $commandesLiees; ?>
<h1>Supprimer le client</h1>

<p>Voulez-vous vraiment supprimer <strong><?= $e($client['nom']) ?></strong> ?</p>
<?php if ($commandesLiees > 0): ?>
    <p>Ce client a <?= (int) $commandesLiees ?> commande<?= $commandesLiees === 1 ? '' : 's' ?> liée<?= $commandesLiees === 1 ? '' : 's' ?>; elles seront conservées.</p>
<?php else: ?>
    <p>Aucune commande n’est liée à ce client.</p>
<?php endif; ?>

<form method="post" action="<?= $e($base) ?>/clients/<?= (int) $client['id'] ?>/supprimer">
    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
    <button class="button-danger" type="submit">Oui, supprimer</button>
    <a class="button button-secondary" href="<?= $e($base) ?>/clients">Annuler</a>
</form>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
