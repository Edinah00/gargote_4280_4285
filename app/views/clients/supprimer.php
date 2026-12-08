<?php $e = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); ?>
<h1>Supprimer le client</h1>

<p>Voulez-vous vraiment supprimer <strong><?= $e($client['nom']) ?></strong> ?</p>

<form method="post" action="<?= $e($base) ?>/clients/<?= (int) $client['id'] ?>/supprimer">
    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
    <button type="submit">Oui, supprimer</button>
    <a href="<?= $e($base) ?>/clients">Annuler</a>
</form>
