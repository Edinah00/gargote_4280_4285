<?php $titrePage = 'Connexion'; include __DIR__ . '/../partiels/entete.php'; ?>
<h1>Connexion</h1>

<?php if ($flash): ?>
    <p role="status"><?= htmlspecialchars($flash) ?></p>
<?php endif; ?>

<?php if ($erreur): ?>
    <p role="alert"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="post" action="<?= $base ?>/connexion" novalidate>
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

    <p>
        <label for="email">Adresse e-mail</label><br>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($email) ?>"
               autocomplete="email" required>
    </p>

    <p>
        <label for="mot_de_passe">Mot de passe</label><br>
        <input type="password" id="mot_de_passe" name="mot_de_passe"
               autocomplete="current-password" required>
    </p>

    <button type="submit">Se connecter</button>
</form>

<p>Pas encore de compte ? <a href="<?= $base ?>/inscription">S'inscrire</a></p>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
