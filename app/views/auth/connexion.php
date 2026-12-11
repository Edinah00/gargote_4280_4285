<?php $titrePage = 'Connexion'; include __DIR__ . '/../partiels/entete.php'; ?>
<h1>Connexion</h1>

<form method="post" action="<?= $base ?>/connexion" novalidate>
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

    <p>
        <label for="email">Adresse e-mail</label><br>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($email) ?>"
               autocomplete="email" maxlength="150" required<?= isset($errors['email']) ? ' aria-invalid="true" aria-describedby="email-error"' : '' ?>>
        <?php if (isset($errors['email'])): ?><br><small class="erreur-champ" id="email-error" role="alert"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
    </p>

    <p>
        <label for="mot_de_passe">Mot de passe</label><br>
        <input type="password" id="mot_de_passe" name="mot_de_passe"
               autocomplete="current-password" required<?= isset($errors['mot_de_passe']) ? ' aria-invalid="true" aria-describedby="mot_de_passe-error"' : '' ?>>
        <?php if (isset($errors['mot_de_passe'])): ?><br><small class="erreur-champ" id="mot_de_passe-error" role="alert"><?= htmlspecialchars($errors['mot_de_passe'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
    </p>

    <button type="submit">Se connecter</button>
</form>

<p>Pas encore de compte ? <a href="<?= $base ?>/inscription">S'inscrire</a></p>
<p><a href="<?= $base ?>/mot-de-passe-oublie">Mot de passe oublié ?</a></p>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
