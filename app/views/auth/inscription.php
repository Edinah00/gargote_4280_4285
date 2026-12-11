<?php $titrePage = 'Inscription'; include __DIR__ . '/../partiels/entete.php'; ?>
<h1>Inscription</h1>

<form method="post" action="<?= $base ?>/inscription" novalidate>
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

    <p>
        <label for="nom_utilisateur">Nom d'utilisateur</label><br>
        <input type="text" id="nom_utilisateur" name="nom_utilisateur"
               value="<?= htmlspecialchars($old['nom_utilisateur']) ?>"
               autocomplete="username" minlength="2" maxlength="50" required<?= isset($errors['nom_utilisateur']) ? ' aria-invalid="true" aria-describedby="nom_utilisateur-error"' : '' ?>>
        <?php if (isset($errors['nom_utilisateur'])): ?>
            <br><small class="erreur-champ" id="nom_utilisateur-error" role="alert"><?= htmlspecialchars($errors['nom_utilisateur'], ENT_QUOTES, 'UTF-8') ?></small>
        <?php endif; ?>
    </p>

    <p>
        <label for="email">Adresse e-mail</label><br>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($old['email']) ?>"
               autocomplete="email" maxlength="150" required<?= isset($errors['email']) ? ' aria-invalid="true" aria-describedby="inscription-email-error"' : '' ?>>
        <?php if (isset($errors['email'])): ?>
            <br><small class="erreur-champ" id="inscription-email-error" role="alert"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></small>
        <?php endif; ?>
    </p>

    <p>
        <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label><br>
        <input type="password" id="mot_de_passe" name="mot_de_passe"
               autocomplete="new-password" minlength="8" required<?= isset($errors['mot_de_passe']) ? ' aria-invalid="true" aria-describedby="mot_de_passe-error"' : '' ?>>
        <?php if (isset($errors['mot_de_passe'])): ?>
            <br><small class="erreur-champ" id="mot_de_passe-error" role="alert"><?= htmlspecialchars($errors['mot_de_passe'], ENT_QUOTES, 'UTF-8') ?></small>
        <?php endif; ?>
    </p>

    <p>
        <label for="confirmation">Confirmer le mot de passe</label><br>
        <input type="password" id="confirmation" name="confirmation"
               autocomplete="new-password" required<?= isset($errors['confirmation']) ? ' aria-invalid="true" aria-describedby="confirmation-error"' : '' ?>>
        <?php if (isset($errors['confirmation'])): ?>
            <br><small class="erreur-champ" id="confirmation-error" role="alert"><?= htmlspecialchars($errors['confirmation'], ENT_QUOTES, 'UTF-8') ?></small>
        <?php endif; ?>
    </p>

    <button type="submit">Créer mon compte</button>
</form>

<p>Déjà inscrit ? <a href="<?= $base ?>/connexion">Se connecter</a></p>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
