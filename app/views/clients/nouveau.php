<?php $e = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); $titrePage = 'Nouveau client'; include __DIR__ . '/../partiels/entete.php'; ?>
<?php $filAriane = [['Accueil', $base . '/'], ['Clients', $base . '/clients'], ['Nouveau client', '']]; include __DIR__ . '/../partiels/fil_ariane.php'; ?>
<h1>Nouveau client</h1>

<form method="post" action="<?= $e($base) ?>/clients" novalidate>
    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
    <input type="hidden" name="idempotence" value="<?= $e($idempotence) ?>">

    <p>
        <label for="nom">Nom *<br></label>
        <input type="text" id="nom" name="nom" required maxlength="100" value="<?= $e($old['nom']) ?>"<?= isset($errors['nom']) ? ' aria-invalid="true" aria-describedby="nom-error"' : '' ?>>
        <?php if (isset($errors['nom'])): ?><br><small class="erreur-champ" id="nom-error" role="alert"><?= $e($errors['nom']) ?></small><?php endif; ?>
    </p>

    <p>
        <label for="email">E-mail<br></label>
        <input type="email" id="email" name="email" maxlength="150" value="<?= $e($old['email']) ?>"<?= isset($errors['email']) ? ' aria-invalid="true" aria-describedby="email-error"' : '' ?>>
        <?php if (isset($errors['email'])): ?><br><small class="erreur-champ" id="email-error" role="alert"><?= $e($errors['email']) ?></small><?php endif; ?>
    </p>

    <p>
        <label for="telephone">Téléphone<br></label>
        <input type="tel" id="telephone" name="telephone" maxlength="16" value="<?= $e($old['telephone']) ?>"<?= isset($errors['telephone']) ? ' aria-invalid="true" aria-describedby="telephone-error"' : '' ?>>
        <?php if (isset($errors['telephone'])): ?><br><small class="erreur-champ" id="telephone-error" role="alert"><?= $e($errors['telephone']) ?></small><?php endif; ?>
    </p>

    <button type="submit">Enregistrer</button>
    <a href="<?= $e($base) ?>/clients">Annuler</a>
</form>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
