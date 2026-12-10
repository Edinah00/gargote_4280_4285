<?php $e = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); $titrePage = 'Modifier le client'; include __DIR__ . '/../partiels/entete.php'; ?>
<h1>Modifier le client</h1>

<form method="post" action="<?= $e($base) ?>/clients/<?= (int) $id ?>" novalidate>
    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">

    <p>
        <label>Nom *<br>
        <input type="text" name="nom" value="<?= $e($old['nom']) ?>"></label>
        <?php if (isset($errors['nom'])): ?><br><small class="erreur-champ" role="alert"><?= $e($errors['nom']) ?></small><?php endif; ?>
    </p>

    <p>
        <label>E-mail<br>
        <input type="email" name="email" value="<?= $e($old['email']) ?>"></label>
        <?php if (isset($errors['email'])): ?><br><small class="erreur-champ" role="alert"><?= $e($errors['email']) ?></small><?php endif; ?>
    </p>

    <p>
        <label>Téléphone<br>
        <input type="text" name="telephone" value="<?= $e($old['telephone']) ?>"></label>
        <?php if (isset($errors['telephone'])): ?><br><small class="erreur-champ" role="alert"><?= $e($errors['telephone']) ?></small><?php endif; ?>
    </p>

    <button type="submit">Enregistrer</button>
    <a href="<?= $e($base) ?>/clients">Annuler</a>
</form>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
