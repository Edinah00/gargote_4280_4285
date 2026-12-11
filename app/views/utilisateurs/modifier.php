<?php
$e = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$titrePage = 'Modifier un utilisateur';
include __DIR__ . '/../partiels/entete.php';
?>
<p><a class="button button-secondary button-small" href="<?= $e($base) ?>/utilisateurs">&larr; Retour aux utilisateurs</a></p>
<div class="profile-heading">
    <p class="eyebrow">Administration</p>
    <h1>Modifier un compte</h1>
    <p class="muted-copy">Modifiez les coordonnées et le rôle de ce compte.</p>
</div>
<?php if (!empty($emailEnAttente)): ?><p class="message" role="status">Adresse en attente de confirmation : <?= $e($emailEnAttente) ?>. L’adresse actuelle reste active.</p><?php endif; ?>

<?php if (!empty($errors['general'])): ?><p class="form-error" role="alert"><?= $e($errors['general']) ?></p><?php endif; ?>

<form class="profile-form" method="post" action="<?= $e($base) ?>/utilisateurs/<?= (int) $id ?>" novalidate>
    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
    <div class="profile-field">
        <label for="nom_utilisateur">Nom d’utilisateur</label>
        <input type="text" id="nom_utilisateur" name="nom_utilisateur" value="<?= $e($old['nom_utilisateur'] ?? '') ?>" required>
        <?php if (isset($errors['nom_utilisateur'])): ?><small class="erreur-champ" role="alert"><?= $e($errors['nom_utilisateur']) ?></small><?php endif; ?>
    </div>
    <div class="profile-field">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= $e($old['email'] ?? '') ?>" required>
        <?php if (isset($errors['email'])): ?><small class="erreur-champ" role="alert"><?= $e($errors['email']) ?></small><?php endif; ?>
    </div>
    <div class="profile-field">
        <label for="role_id">Rôle</label>
        <select id="role_id" name="role_id" <?= !empty($estCompteConnecte) ? 'disabled' : '' ?> required>
            <?php foreach ($roles as $role): ?>
                <option value="<?= (int) $role['id'] ?>" <?= (string) $role['id'] === (string) ($old['role_id'] ?? '') ? 'selected' : '' ?>><?= $e($role['nom']) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (!empty($estCompteConnecte)): ?><input type="hidden" name="role_id" value="<?= $e($old['role_id'] ?? '') ?>"><small class="field-hint">Vous ne pouvez pas modifier votre propre rôle.</small><?php endif; ?>
        <?php if (isset($errors['role_id'])): ?><small class="erreur-champ" role="alert"><?= $e($errors['role_id']) ?></small><?php endif; ?>
    </div>
    <div class="form-actions">
        <button type="submit">Enregistrer</button>
        <a class="button button-secondary" href="<?= $e($base) ?>/utilisateurs">Annuler</a>
    </div>
</form>
<?php include __DIR__ . '/../partiels/pied.php'; ?>
