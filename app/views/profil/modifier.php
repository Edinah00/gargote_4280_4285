<?php
$e = static fn($valeur) => htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
$titrePage = 'Mon profil';
$old = $old ?? [];
$errors = $errors ?? [];
$base = $base ?? '';
include __DIR__ . '/../partiels/entete.php';
$filAriane = [['Accueil', $base . '/'], ['Profil', $base . '/profil'], ['Modification', '']]; include __DIR__ . '/../partiels/fil_ariane.php';
?>
<p><a class="button button-secondary button-small" href="<?= $e($base) ?>/">&larr; Retour à l’accueil</a></p>

<div class="profile-heading">
    <p class="eyebrow">Mon compte</p>
    <h1>Modifier mon profil</h1>
    <p class="muted-copy">Mettez à jour vos coordonnées. Pour changer votre mot de passe, confirmez d’abord l’ancien.</p>
</div>

<?php if (!empty($errors['general'])): ?>
    <p class="form-error" role="alert"><?= $e($errors['general']) ?></p>
<?php endif; ?>

<form class="profile-form" method="post" action="<?= $e($base) ?>/profil" novalidate>
    <input type="hidden" name="csrf" value="<?= $e($csrf ?? '') ?>">

    <section class="profile-section" aria-labelledby="profile-details-heading">
        <h2 id="profile-details-heading">Informations personnelles</h2>
        <p class="profile-section-description">Ces informations identifient votre compte dans l’application.</p>

        <div class="profile-field">
            <label for="nom_utilisateur">Nom d’utilisateur <span aria-hidden="true">*</span></label>
            <input type="text" id="nom_utilisateur" name="nom_utilisateur"
                   value="<?= $e($old['nom_utilisateur'] ?? $old['nom'] ?? '') ?>"
                   autocomplete="username" required<?= isset($errors['nom_utilisateur']) ? ' aria-invalid="true" aria-describedby="nom-error"' : '' ?>>
            <?php if (isset($errors['nom_utilisateur'])): ?><small class="erreur-champ" id="nom-error" role="alert"><?= $e($errors['nom_utilisateur']) ?></small><?php endif; ?>
        </div>

        <div class="profile-field">
            <label for="email">Adresse e-mail <span aria-hidden="true">*</span></label>
            <input type="email" id="email" name="email"
                   value="<?= $e($old['email'] ?? '') ?>"
                   autocomplete="email" required<?= isset($errors['email']) ? ' aria-invalid="true" aria-describedby="email-error"' : '' ?>>
            <?php if (isset($errors['email'])): ?><small class="erreur-champ" id="email-error" role="alert"><?= $e($errors['email']) ?></small><?php endif; ?>
        </div>
    </section>

    <section class="profile-section" aria-labelledby="password-heading">
        <h2 id="password-heading">Changer le mot de passe</h2>
        <p class="profile-section-description">Laissez ces champs vides si vous ne souhaitez pas le modifier.</p>

        <div class="profile-field">
            <label for="ancien_mot_de_passe">Mot de passe actuel</label>
            <input type="password" id="ancien_mot_de_passe" name="ancien_mot_de_passe"
                   autocomplete="current-password"<?= isset($errors['ancien_mot_de_passe']) ? ' aria-invalid="true" aria-describedby="ancien-password-error"' : '' ?>>
            <?php if (isset($errors['ancien_mot_de_passe'])): ?><small class="erreur-champ" id="ancien-password-error" role="alert"><?= $e($errors['ancien_mot_de_passe']) ?></small><?php endif; ?>
        </div>

        <div class="profile-field">
            <label for="nouveau_mot_de_passe">Nouveau mot de passe</label>
            <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe"
                   autocomplete="new-password" aria-describedby="nouveau-password-hint<?= isset($errors['nouveau_mot_de_passe']) ? ' nouveau-password-error' : '' ?>"<?= isset($errors['nouveau_mot_de_passe']) ? ' aria-invalid="true"' : '' ?>>
            <small class="field-hint" id="nouveau-password-hint">8 caractères minimum.</small>
            <?php if (isset($errors['nouveau_mot_de_passe'])): ?><small class="erreur-champ" id="nouveau-password-error" role="alert"><?= $e($errors['nouveau_mot_de_passe']) ?></small><?php endif; ?>
        </div>

        <div class="profile-field">
            <label for="confirmation_mot_de_passe">Confirmer le nouveau mot de passe</label>
            <input type="password" id="confirmation_mot_de_passe" name="confirmation_mot_de_passe"
                   autocomplete="new-password"<?= isset($errors['confirmation_mot_de_passe']) ? ' aria-invalid="true" aria-describedby="confirmation-error"' : '' ?>>
            <?php if (isset($errors['confirmation_mot_de_passe'])): ?><small class="erreur-champ" id="confirmation-error" role="alert"><?= $e($errors['confirmation_mot_de_passe']) ?></small><?php endif; ?>
        </div>
    </section>

    <div class="form-actions">
        <button type="submit">Enregistrer les modifications</button>
        <a class="button button-secondary" href="<?= $e($base) ?>/">Annuler</a>
    </div>
</form>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
