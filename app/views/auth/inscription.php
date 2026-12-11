<?php $titrePage = 'Inscription'; include __DIR__ . '/../partiels/entete.php'; ?>
<h1>Inscription</h1>

<form method="post" action="<?= $base ?>/inscription" novalidate>
    <input type="hidden" name="csrf" value="<?= htmlspecialchars($csrf) ?>">

    <p>
        <label for="nom_utilisateur">Nom d'utilisateur</label><br>
        <input type="text" id="nom_utilisateur" name="nom_utilisateur"
               value="<?= htmlspecialchars($old['nom_utilisateur']) ?>"
               autocomplete="username" required>
        <?php if (isset($errors['nom_utilisateur'])): ?>
            <br><small class="erreur-champ" role="alert"><?= htmlspecialchars($errors['nom_utilisateur']) ?></small>
        <?php endif; ?>
    </p>

    <p>
        <label for="email">Adresse e-mail</label><br>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($old['email']) ?>"
               autocomplete="email" required>
        <?php if (isset($errors['email'])): ?>
            <br><small class="erreur-champ" role="alert"><?= htmlspecialchars($errors['email']) ?></small>
        <?php endif; ?>
    </p>

    <p>
        <label for="mot_de_passe">Mot de passe (8 caractères minimum)</label><br>
        <input type="password" id="mot_de_passe" name="mot_de_passe"
               autocomplete="new-password" required>
        <?php if (isset($errors['mot_de_passe'])): ?>
            <br><small class="erreur-champ" role="alert"><?= htmlspecialchars($errors['mot_de_passe']) ?></small>
        <?php endif; ?>
    </p>

    <p>
        <label for="confirmation">Confirmer le mot de passe</label><br>
        <input type="password" id="confirmation" name="confirmation"
               autocomplete="new-password" required>
        <?php if (isset($errors['confirmation'])): ?>
            <br><small class="erreur-champ" role="alert"><?= htmlspecialchars($errors['confirmation']) ?></small>
        <?php endif; ?>
    </p>

    <button type="submit">Créer mon compte</button>
</form>

<p>Déjà inscrit ? <a href="<?= $base ?>/connexion">Se connecter</a></p>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
