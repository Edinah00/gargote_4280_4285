<?php $e = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); $titrePage = 'Supprimer le client'; include __DIR__ . '/../partiels/entete.php'; ?>
<h1>Supprimer le client</h1>

<p>Voulez-vous vraiment supprimer <strong><?= $e($client['nom']) ?></strong> ?</p>

<form method="post" action="<?= $e($base) ?>/clients/<?= (int) $client['id'] ?>/supprimer">
    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
    <button class="button-danger" type="submit">Oui, supprimer</button>
    <a class="button button-secondary" href="<?= $e($base) ?>/clients">Annuler</a>
</form>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
