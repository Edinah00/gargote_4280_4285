<?php $e = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); ?>
<h1>Modifier le client</h1>

<form method="post" action="<?= $e($base) ?>/clients/<?= (int) $id ?>" novalidate>
    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">

    <p>
        <label>Nom *<br>
        <input type="text" name="nom" value="<?= $e($old['nom']) ?>"></label>
        <?php if (isset($errors['nom'])): ?><br><span style="color:red"><?= $e($errors['nom']) ?></span><?php endif; ?>
    </p>

    <p>
        <label>E-mail<br>
        <input type="email" name="email" value="<?= $e($old['email']) ?>"></label>
        <?php if (isset($errors['email'])): ?><br><span style="color:red"><?= $e($errors['email']) ?></span><?php endif; ?>
    </p>

    <p>
        <label>Téléphone<br>
        <input type="text" name="telephone" value="<?= $e($old['telephone']) ?>"></label>
        <?php if (isset($errors['telephone'])): ?><br><span style="color:red"><?= $e($errors['telephone']) ?></span><?php endif; ?>
    </p>

    <button type="submit">Enregistrer</button>
    <a href="<?= $e($base) ?>/clients">Annuler</a>
</form>
